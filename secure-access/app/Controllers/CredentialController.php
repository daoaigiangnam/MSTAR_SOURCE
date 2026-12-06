<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Csrf;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AccessControl;
use MTechcare\SecureAccess\Services\AuditLogger;
use MTechcare\SecureAccess\Services\VaultCrypto;
use PDO;
use Throwable;

final class CredentialController
{
    private function requireTenantGrant(int $userId,int $credentialId,bool $manage=false): array
    {
        $pdo=Database::connection();
        $s=$pdo->prepare('SELECT id,customer_id,asset_id,label,credential_type,secret_version,status,expires_at,created_by,created_at,updated_at FROM credentials WHERE id=:id');
        $s->execute(['id'=>$credentialId]);$row=$s->fetch(PDO::FETCH_ASSOC);
        if(!$row)Response::notFound();
        AccessControl::requireCustomerAccess($userId,(int)$row['customer_id']);
        if(AccessControl::isPlatformAdmin($userId))return $row;
        $g=$pdo->prepare('SELECT can_view_metadata,can_manage FROM credential_user_grants WHERE credential_id=:cid AND user_id=:uid');
        $g->execute(['cid'=>$credentialId,'uid'=>$userId]);$grant=$g->fetch(PDO::FETCH_ASSOC);
        if(!$grant||($manage?!(bool)$grant['can_manage']:!(bool)$grant['can_view_metadata']))Response::notFound();
        return $row;
    }

    public function index(Request $request): never
    {
        $uid=AccessControl::requirePermission('credentials.read');$customerId=filter_var($_GET['customer_id']??null,FILTER_VALIDATE_INT);
        $assetId=filter_var($_GET['asset_id']??null,FILTER_VALIDATE_INT);$pdo=Database::connection();
        $where=["c.status='active'","cr.status='active'"]; $params=[];
        if($customerId){AccessControl::requireCustomerAccess($uid,(int)$customerId);$where[]='cr.customer_id=:customer_id';$params['customer_id']=$customerId;}
        if($assetId){$where[]='cr.asset_id=:asset_id';$params['asset_id']=$assetId;}
        $sql="SELECT cr.id,cr.customer_id,cr.asset_id,a.name asset_name,cr.label,cr.credential_type,cr.secret_version,cr.status,cr.expires_at,cr.created_at
              FROM credentials cr INNER JOIN customers c ON c.id=cr.customer_id
              INNER JOIN assets a ON a.id=cr.asset_id AND a.customer_id=cr.customer_id";
        if(!AccessControl::isPlatformAdmin($uid)){
            $sql.=" INNER JOIN customer_members cm ON cm.customer_id=cr.customer_id
                    INNER JOIN credential_user_grants cg ON cg.credential_id=cr.id AND cg.user_id=:grant_user AND cg.can_view_metadata=1";
            $params['grant_user']=$uid;$where[]='cm.user_id=:member_user';$params['member_user']=$uid;
        }
        $sql.=' WHERE '.implode(' AND ',$where).' ORDER BY cr.updated_at DESC LIMIT 500';
        $s=$pdo->prepare($sql);$s->execute($params);
        Response::json(['success'=>true,'data'=>['items'=>$s->fetchAll(PDO::FETCH_ASSOC)]]);
    }

    public function show(Request $request,array $params): never
    {
        $uid=AccessControl::requirePermission('credentials.read');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);if(!$id)Response::notFound();
        $row=$this->requireTenantGrant($uid,(int)$id);
        // Deliberately metadata-only: there is no browser API that reveals decrypted secret values.
        Response::json(['success'=>true,'data'=>['item'=>$row]]);
    }

    public function create(Request $request): never
    {
        Csrf::enforce($request);$uid=AccessControl::requirePermission('credentials.manage');$in=$request->input();
        $customerId=filter_var($in['customer_id']??null,FILTER_VALIDATE_INT);$assetId=filter_var($in['asset_id']??null,FILTER_VALIDATE_INT);
        $label=trim((string)($in['label']??''));$type=(string)($in['credential_type']??'');$secret=$in['secret']??null;
        if(!$customerId||!$assetId||$label===''||self::length($label)>190||!in_array($type,['password','ssh_key','api_token','other'],true)||!is_array($secret)||$secret===[])
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Credential metadata or secret payload is invalid.']],422);
        AccessControl::requireCustomerAccess($uid,(int)$customerId);
        $pdo=Database::connection();$asset=$pdo->prepare("SELECT id FROM assets WHERE id=:asset AND customer_id=:customer AND status='active'");
        $asset->execute(['asset'=>$assetId,'customer'=>$customerId]);if(!$asset->fetchColumn())Response::notFound();
        self::validateSecret($secret,$type);
        try{
            $encrypted=(new VaultCrypto())->encrypt($secret,self::aad((int)$customerId,(int)$assetId,$type,1));
            $s=$pdo->prepare("INSERT INTO credentials(customer_id,asset_id,label,credential_type,secret_ciphertext,secret_nonce,secret_tag,wrapped_dek,wrapped_dek_nonce,wrapped_dek_tag,kek_version,secret_version,status,created_by)
                VALUES(:customer,:asset,:label,:type,:cipher,:nonce,:tag,:dek,:dek_nonce,:dek_tag,:kek,1,'active',:actor)");
            $s->execute(['customer'=>$customerId,'asset'=>$assetId,'label'=>$label,'type'=>$type,'cipher'=>$encrypted['secret_ciphertext'],'nonce'=>$encrypted['secret_nonce'],'tag'=>$encrypted['secret_tag'],'dek'=>$encrypted['wrapped_dek'],'dek_nonce'=>$encrypted['wrapped_dek_nonce'],'dek_tag'=>$encrypted['wrapped_dek_tag'],'kek'=>$encrypted['kek_version'],'actor'=>$uid]);
            $id=(int)$pdo->lastInsertId();
            (new AuditLogger())->recordResource($uid,(int)$customerId,'credentials.created','credential','success',$request->ip(),(string)$id);
            Response::json(['success'=>true,'data'=>['id'=>$id,'secret_version'=>1]],201);
        }catch(Throwable $e){error_log('Credential create failed: '.$e->getMessage());Response::json(['success'=>false,'error'=>['code'=>'VAULT_UNAVAILABLE','message'=>'Credential could not be stored.']],503);}
    }

    public function rotate(Request $request,array $params): never
    {
        Csrf::enforce($request);$uid=AccessControl::requirePermission('credentials.manage');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);if(!$id)Response::notFound();
        $row=$this->requireTenantGrant($uid,(int)$id,true);if($row['status']!=='active')Response::json(['success'=>false,'error'=>['code'=>'CREDENTIAL_REVOKED','message'=>'Revoked credentials cannot be rotated.']],409);
        $secret=$request->input()['secret']??null;if(!is_array($secret)||$secret===[])Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Secret payload is required.']],422);
        self::validateSecret($secret,(string)$row['credential_type']);$version=(int)$row['secret_version']+1;
        try{
            $encrypted=(new VaultCrypto())->encrypt($secret,self::aad((int)$row['customer_id'],(int)$row['asset_id'],(string)$row['credential_type'],$version));
            $pdo=Database::connection();$s=$pdo->prepare("UPDATE credentials SET secret_ciphertext=:cipher,secret_nonce=:nonce,secret_tag=:tag,wrapped_dek=:dek,wrapped_dek_nonce=:dek_nonce,wrapped_dek_tag=:dek_tag,kek_version=:kek,secret_version=:version,updated_by=:actor WHERE id=:id AND status='active' AND secret_version=:old_version");
            $s->execute(['cipher'=>$encrypted['secret_ciphertext'],'nonce'=>$encrypted['secret_nonce'],'tag'=>$encrypted['secret_tag'],'dek'=>$encrypted['wrapped_dek'],'dek_nonce'=>$encrypted['wrapped_dek_nonce'],'dek_tag'=>$encrypted['wrapped_dek_tag'],'kek'=>$encrypted['kek_version'],'version'=>$version,'actor'=>$uid,'id'=>$id,'old_version'=>$row['secret_version']]);
            if($s->rowCount()!==1)Response::json(['success'=>false,'error'=>['code'=>'ROTATION_CONFLICT','message'=>'Credential changed concurrently. Reload and retry.']],409);
            (new AuditLogger())->recordResource($uid,(int)$row['customer_id'],'credentials.rotated','credential','success',$request->ip(),(string)$id);
            Response::json(['success'=>true,'data'=>['id'=>(int)$id,'secret_version'=>$version]]);
        }catch(Throwable $e){error_log('Credential rotation failed: '.$e->getMessage());Response::json(['success'=>false,'error'=>['code'=>'VAULT_UNAVAILABLE','message'=>'Credential rotation failed.']],503);}
    }

    public function revoke(Request $request,array $params): never
    {
        Csrf::enforce($request);$uid=AccessControl::requirePermission('credentials.manage');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);if(!$id)Response::notFound();
        $row=$this->requireTenantGrant($uid,(int)$id,true);$pdo=Database::connection();
        $s=$pdo->prepare("UPDATE credentials SET status='revoked',revoked_at=UTC_TIMESTAMP(6),updated_by=:actor WHERE id=:id AND status='active'");
        $s->execute(['actor'=>$uid,'id'=>$id]);
        $pdo->prepare('DELETE FROM credential_user_grants WHERE credential_id=:id')->execute(['id'=>$id]);
        (new AuditLogger())->recordResource($uid,(int)$row['customer_id'],'credentials.revoked','credential','success',$request->ip(),(string)$id);
        Response::json(['success'=>true,'data'=>['id'=>(int)$id,'revoked'=>true]]);
    }

    public function grant(Request $request,array $params): never
    {
        Csrf::enforce($request);$uid=AccessControl::requirePermission('credentials.manage');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);$in=$request->input();$target=filter_var($in['user_id']??null,FILTER_VALIDATE_INT);
        if(!$id||!$target)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Credential ID and user ID are required.']],422);
        $row=$this->requireTenantGrant($uid,(int)$id,true);$pdo=Database::connection();
        $member=$pdo->prepare("SELECT 1 FROM customer_members WHERE customer_id=:customer AND user_id=:user");
        $member->execute(['customer'=>$row['customer_id'],'user'=>$target]);if(!$member->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'INVALID_TENANT_MEMBER','message'=>'Target user is not assigned to this customer.']],422);
        $user=$pdo->prepare("SELECT id FROM users WHERE id=:id AND status='active'");$user->execute(['id'=>$target]);if(!$user->fetchColumn())Response::notFound();
        $canUse=!empty($in['can_use'])?1:0;$canManage=!empty($in['can_manage'])?1:0;
        $s=$pdo->prepare('INSERT INTO credential_user_grants(credential_id,customer_id,user_id,can_view_metadata,can_use,can_manage,granted_by) VALUES(:credential,:customer,:user,1,:use,:manage,:actor) ON DUPLICATE KEY UPDATE can_view_metadata=1,can_use=VALUES(can_use),can_manage=VALUES(can_manage),granted_by=VALUES(granted_by)');
        $s->execute(['credential'=>$id,'customer'=>$row['customer_id'],'user'=>$target,'use'=>$canUse,'manage'=>$canManage,'actor'=>$uid]);
        (new AuditLogger())->recordResource($uid,(int)$row['customer_id'],'credentials.granted','credential_grant','success',$request->ip(),$id.':'.$target);
        Response::json(['success'=>true,'data'=>['credential_id'=>(int)$id,'user_id'=>(int)$target,'can_use'=>(bool)$canUse,'can_manage'=>(bool)$canManage]]);
    }

    private static function validateSecret(array $secret,string $type): void
    {
        $allowed=['username','password','private_key','passphrase','token','notes'];$total=0;
        foreach($secret as $key=>$value){if(!in_array($key,$allowed,true)||!is_string($value))Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Secret payload contains unsupported fields.']],422);$total+=strlen($value);}
        if($total<1||$total>65536)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Secret payload is empty or exceeds 64 KB.']],422);
        $required=match($type){'password'=>['password'],'ssh_key'=>['private_key'],'api_token'=>['token'],default=>[]};
        foreach($required as $field){if(!isset($secret[$field])||trim($secret[$field])==='')Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Required secret field is missing for this credential type.']],422);}
    }
    private static function aad(int $customerId,int $assetId,string $type,int $version): string
    {
        return 'mtechcare-credential:v1:'.$customerId.':'.$assetId.':'.$type.':'.$version;
    }
    private static function length(string $value): int{return preg_match_all('/./us',$value,$matches)?:0;}
}
