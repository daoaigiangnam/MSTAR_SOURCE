<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Csrf;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AccessControl;
use MTechcare\SecureAccess\Services\AuditLogger;
use MTechcare\SecureAccess\Services\ApiRateLimiter;
use PDO;
use Throwable;

final class AccessSessionController
{
    public function index(Request $request): never
    {
        $uid=AccessControl::requirePermission('access.read');
        $customerId=filter_var($_GET['customer_id']??null,FILTER_VALIDATE_INT);
        $status=trim((string)($_GET['status']??''));
        $allowed=['requested','authorized','launching','active','terminating','terminated','expired','failed','revoked','denied'];
        if($status!==''&&!in_array($status,$allowed,true))Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid access request status.']],422);
        $where=[];$params=[];
        $sql="SELECT s.id,s.user_id,u.username,u.full_name,s.customer_id,c.code customer_code,c.name customer_name,
                     s.asset_id,a.name asset_name,s.protocol,s.credential_id,cr.label credential_label,
                     s.status,s.requested_reason,s.approved_by,ap.full_name approver_name,s.approved_at,
                     s.denial_reason,s.termination_reason,s.expires_at,s.created_at,s.started_at,s.last_activity_at,s.ended_at
              FROM access_sessions s
              INNER JOIN users u ON u.id=s.user_id
              INNER JOIN customers c ON c.id=s.customer_id
              INNER JOIN assets a ON a.id=s.asset_id AND a.customer_id=s.customer_id
              LEFT JOIN credentials cr ON cr.id=s.credential_id AND cr.customer_id=s.customer_id
              LEFT JOIN users ap ON ap.id=s.approved_by";
        if(!AccessControl::isPlatformAdmin($uid)){
            $pdo=Database::connection();
            $approval=$pdo->prepare("SELECT 1 FROM user_roles ur INNER JOIN role_permissions rp ON rp.role_id=ur.role_id INNER JOIN permissions p ON p.id=rp.permission_id WHERE ur.user_id=:viewer AND p.code='access.approve' LIMIT 1");
            $approval->execute(['viewer'=>$uid]);
            if($approval->fetchColumn()){
                $sql.=" LEFT JOIN customer_members viewer_cm ON viewer_cm.customer_id=s.customer_id AND viewer_cm.user_id=:viewer_member";
                $params['viewer_member']=$uid;
                $where[]='(s.user_id=:requester OR viewer_cm.user_id IS NOT NULL)';
                $params['requester']=$uid;
            }else{
                $where[]='s.user_id=:requester';$params['requester']=$uid;
            }
        }
        if($customerId){AccessControl::requireCustomerAccess($uid,(int)$customerId);$where[]='s.customer_id=:customer';$params['customer']=$customerId;}
        if($status!==''){$where[]='s.status=:status';$params['status']=$status;}
        $sql.=($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY s.created_at DESC LIMIT 500';
        $stmt=Database::connection()->prepare($sql);$stmt->execute($params);
        $items=$stmt->fetchAll(PDO::FETCH_ASSOC);
        $terminatePermission=Database::connection()->prepare("SELECT 1 FROM users u LEFT JOIN user_roles ur ON ur.user_id=u.id LEFT JOIN role_permissions rp ON rp.role_id=ur.role_id LEFT JOIN permissions p ON p.id=rp.permission_id AND p.code='access.terminate' WHERE u.id=:user AND u.status='active' AND (u.is_admin=TRUE OR p.id IS NOT NULL) LIMIT 1");
        $terminatePermission->execute(['user'=>$uid]);$canTerminate=(bool)$terminatePermission->fetchColumn();
        foreach($items as &$item)$item['can_terminate']=$canTerminate;
        unset($item);
        Response::json(['success'=>true,'data'=>['items'=>$items]]);
    }

    public function request(Request $request): never
    {
        Csrf::enforce($request);
        $uid=AccessControl::requirePermission('access.request');
        ApiRateLimiter::enforce('ssh.request',$uid,$request->ip(),10,60);
        AccessControl::requirePermission('credentials.use');
        $in=$request->input();
        $assetId=filter_var($in['asset_id']??null,FILTER_VALIDATE_INT);
        $credentialId=filter_var($in['credential_id']??null,FILTER_VALIDATE_INT);
        $reason=trim((string)($in['reason']??''));
        if(!$assetId||!$credentialId||$reason===''||self::length($reason)>1000)
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Asset, credential and a reason (maximum 1000 characters) are required.']],422);

        $pdo=Database::connection();
        $asset=$pdo->prepare("SELECT a.id,a.customer_id,a.name,c.status customer_status,a.status asset_status
            FROM assets a INNER JOIN customers c ON c.id=a.customer_id WHERE a.id=:asset LIMIT 1");
        $asset->execute(['asset'=>$assetId]);$row=$asset->fetch(PDO::FETCH_ASSOC);
        if(!$row||$row['customer_status']!=='active'||$row['asset_status']!=='active')Response::notFound();
        $customerId=(int)$row['customer_id'];
        AccessControl::requireCustomerAccess($uid,$customerId);

        $endpoint=$pdo->prepare("SELECT id,host,port FROM asset_endpoints WHERE customer_id=:customer AND asset_id=:asset AND protocol='ssh' ORDER BY is_primary DESC,id ASC LIMIT 1");
        $endpoint->execute(['customer'=>$customerId,'asset'=>$assetId]);
        if(!$endpoint->fetch(PDO::FETCH_ASSOC))Response::json(['success'=>false,'error'=>['code'=>'SSH_ENDPOINT_MISSING','message'=>'The asset has no registered SSH endpoint.']],409);

        $credential=$pdo->prepare("SELECT id,credential_type,status,expires_at FROM credentials WHERE id=:credential AND customer_id=:customer AND asset_id=:asset");
        $credential->execute(['credential'=>$credentialId,'customer'=>$customerId,'asset'=>$assetId]);
        $cred=$credential->fetch(PDO::FETCH_ASSOC);
        if(!$cred||$cred['status']!=='active'||!in_array($cred['credential_type'],['password','ssh_key'],true)||
            ($cred['expires_at']!==null&&strtotime((string)$cred['expires_at'])<=time()))Response::notFound();

        if(!AccessControl::isPlatformAdmin($uid)){
            $grant=$pdo->prepare("SELECT can_use FROM credential_user_grants WHERE credential_id=:credential AND customer_id=:customer AND user_id=:user");
            $grant->execute(['credential'=>$credentialId,'customer'=>$customerId,'user'=>$uid]);
            if(!(bool)$grant->fetchColumn())Response::notFound();
        }

        $policy=$pdo->prepare("SELECT is_allowed,valid_from,valid_until FROM access_policies
            WHERE customer_id=:customer AND user_id=:user AND asset_id=:asset AND protocol='ssh'");
        $policy->execute(['customer'=>$customerId,'user'=>$uid,'asset'=>$assetId]);$policyRow=$policy->fetch(PDO::FETCH_ASSOC);
        if($policyRow){
            $now=time();
            if(!(bool)$policyRow['is_allowed']||
                ($policyRow['valid_from']!==null&&strtotime((string)$policyRow['valid_from'])>$now)||
                ($policyRow['valid_until']!==null&&strtotime((string)$policyRow['valid_until'])<=$now))
                Response::json(['success'=>false,'error'=>['code'=>'ACCESS_POLICY_DENIED','message'=>'An access policy does not permit this SSH request.']],403);
        }

        $id=self::uuid();
        $insert=$pdo->prepare("INSERT INTO access_sessions(id,user_id,customer_id,asset_id,protocol,credential_id,status,requested_reason,expires_at)
            VALUES(:id,:user,:customer,:asset,'ssh',:credential,'requested',:reason,DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 15 MINUTE))");
        $insert->execute(['id'=>$id,'user'=>$uid,'customer'=>$customerId,'asset'=>$assetId,'credential'=>$credentialId,'reason'=>$reason]);
        (new AuditLogger())->recordResource($uid,$customerId,'access.ssh.requested','access_session','success',$request->ip(),$id);
        Response::json(['success'=>true,'data'=>['id'=>$id,'status'=>'requested','approval_required'=>true,'expires_in_seconds'=>900]],201);
    }

    public function approve(Request $request,array $params): never
    {
        Csrf::enforce($request);
        $approver=AccessControl::requirePermission('access.approve');
        ApiRateLimiter::enforce('ssh.approve',$approver,$request->ip(),20,60);
        $id=(string)($params['id']??'');
        if(!self::validUuid($id))Response::notFound();
        $in=$request->input();$reason=trim((string)($in['reason']??''));
        if(self::length($reason)>1000)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Approval note is too long.']],422);
        $pdo=Database::connection();$pdo->beginTransaction();
        try{
            $s=$pdo->prepare("SELECT * FROM access_sessions WHERE id=:id FOR UPDATE");$s->execute(['id'=>$id]);$row=$s->fetch(PDO::FETCH_ASSOC);
            if(!$row)Response::notFound();
            AccessControl::requireCustomerAccess($approver,(int)$row['customer_id']);
            if((int)$row['user_id']===$approver)Response::json(['success'=>false,'error'=>['code'=>'SELF_APPROVAL_FORBIDDEN','message'=>'A requester cannot approve their own SSH access request.']],403);
            if($row['status']!=='requested'||strtotime((string)$row['expires_at'])<=time())
                Response::json(['success'=>false,'error'=>['code'=>'REQUEST_NOT_PENDING','message'=>'The request is no longer pending or has expired.']],409);
            $active=$pdo->prepare("SELECT 1 FROM users WHERE id=:user AND status='active'");$active->execute(['user'=>$row['user_id']]);
            if(!$active->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'REQUESTER_UNAVAILABLE','message'=>'The requester account is unavailable.']],409);
            if(!$this->userHasPermission($pdo,(int)$row['user_id'],'access.request')||!$this->userHasPermission($pdo,(int)$row['user_id'],'credentials.use'))
                Response::json(['success'=>false,'error'=>['code'=>'REQUESTER_PERMISSION_REVOKED','message'=>'The requester no longer has the required access permissions.']],409);
            $member=$pdo->prepare("SELECT 1 FROM customer_members WHERE customer_id=:customer AND user_id=:user");
            if(!AccessControl::isPlatformAdmin((int)$row['user_id'])){$member->execute(['customer'=>$row['customer_id'],'user'=>$row['user_id']]);if(!$member->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'REQUESTER_TENANT_REVOKED','message'=>'The requester is no longer assigned to this customer.']],409);}
            $assetState=$pdo->prepare("SELECT a.status asset_status,c.status customer_status FROM assets a INNER JOIN customers c ON c.id=a.customer_id WHERE a.id=:asset AND a.customer_id=:customer");
            $assetState->execute(['asset'=>$row['asset_id'],'customer'=>$row['customer_id']]);$assetRow=$assetState->fetch(PDO::FETCH_ASSOC);
            if(!$assetRow||$assetRow['asset_status']!=='active'||$assetRow['customer_status']!=='active')
                Response::json(['success'=>false,'error'=>['code'=>'ASSET_UNAVAILABLE','message'=>'The customer or asset is no longer active.']],409);
            $cred=$pdo->prepare("SELECT status,expires_at FROM credentials WHERE id=:credential AND customer_id=:customer AND asset_id=:asset");
            $cred->execute(['credential'=>$row['credential_id'],'customer'=>$row['customer_id'],'asset'=>$row['asset_id']]);$cr=$cred->fetch(PDO::FETCH_ASSOC);
            if(!$cr||$cr['status']!=='active'||($cr['expires_at']!==null&&strtotime((string)$cr['expires_at'])<=time()))
                Response::json(['success'=>false,'error'=>['code'=>'CREDENTIAL_UNAVAILABLE','message'=>'The credential is no longer active.']],409);
            if(!AccessControl::isPlatformAdmin((int)$row['user_id'])){
                $grant=$pdo->prepare("SELECT can_use FROM credential_user_grants WHERE credential_id=:credential AND customer_id=:customer AND user_id=:user");
                $grant->execute(['credential'=>$row['credential_id'],'customer'=>$row['customer_id'],'user'=>$row['user_id']]);
                if(!(bool)$grant->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'CREDENTIAL_GRANT_REVOKED','message'=>'The requester no longer has permission to use this credential.']],409);
            }
            $endpoint=$pdo->prepare("SELECT 1 FROM asset_endpoints WHERE customer_id=:customer AND asset_id=:asset AND protocol='ssh' LIMIT 1");
            $endpoint->execute(['customer'=>$row['customer_id'],'asset'=>$row['asset_id']]);if(!$endpoint->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'SSH_ENDPOINT_MISSING','message'=>'The SSH endpoint is no longer registered.']],409);
            $policy=$pdo->prepare("SELECT is_allowed,valid_from,valid_until FROM access_policies WHERE customer_id=:customer AND user_id=:user AND asset_id=:asset AND protocol='ssh'");
            $policy->execute(['customer'=>$row['customer_id'],'user'=>$row['user_id'],'asset'=>$row['asset_id']]);$p=$policy->fetch(PDO::FETCH_ASSOC);
            if($p&&(!(bool)$p['is_allowed']||($p['valid_from']!==null&&strtotime((string)$p['valid_from'])>time())||($p['valid_until']!==null&&strtotime((string)$p['valid_until'])<=time())))
                Response::json(['success'=>false,'error'=>['code'=>'ACCESS_POLICY_DENIED','message'=>'The current access policy denies this request.']],403);
            $u=$pdo->prepare("UPDATE access_sessions SET status='authorized',approved_by=:approver,approved_at=UTC_TIMESTAMP(6),expires_at=DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 30 MINUTE),denial_reason=NULL WHERE id=:id AND status='requested'");
            $u->execute(['approver'=>$approver,'id'=>$id]);if($u->rowCount()!==1)Response::json(['success'=>false,'error'=>['code'=>'REQUEST_CONFLICT','message'=>'The request changed while being approved.']],409);
            $pdo->commit();
            (new AuditLogger())->recordResource($approver,(int)$row['customer_id'],'access.ssh.approved','access_session','success',$request->ip(),$id);
            Response::json(['success'=>true,'data'=>['id'=>$id,'status'=>'authorized','expires_in_seconds'=>1800]]);
        }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($e instanceof \RuntimeException)throw $e;error_log('Access approval failed: '.$e->getMessage());Response::json(['success'=>false,'error'=>['code'=>'ACCESS_CONTROL_ERROR','message'=>'Unable to approve access request.']],503);}
    }

    /**
     * Issues a 30-second, single-use bearer ticket for the trusted Gateway.
     * The ticket contains no credential material; only its SHA-256 hash is persisted.
     */
    public function launchTicket(Request $request,array $params): never
    {
        Csrf::enforce($request);
        $uid=AccessControl::requirePermission('access.request');
        ApiRateLimiter::enforce('ssh.launch_ticket',$uid,$request->ip(),5,60);
        AccessControl::requirePermission('credentials.use');
        $id=(string)($params['id']??'');
        if(!self::validUuid($id))Response::notFound();

        $pdo=Database::connection();
        $pdo->beginTransaction();
        try{
            $s=$pdo->prepare("SELECT * FROM access_sessions WHERE id=:id FOR UPDATE");
            $s->execute(['id'=>$id]);$row=$s->fetch(PDO::FETCH_ASSOC);
            if(!$row||(int)$row['user_id']!==$uid)Response::notFound();
            AccessControl::requireCustomerAccess($uid,(int)$row['customer_id']);
            if($row['protocol']!=='ssh'||$row['status']!=='authorized'||strtotime((string)$row['expires_at'])<=time())
                Response::json(['success'=>false,'error'=>['code'=>'SESSION_NOT_LAUNCHABLE','message'=>'The SSH request is not authorized or its launch window has expired.']],409);

            $account=$pdo->prepare("SELECT 1 FROM users WHERE id=:user AND status='active'");
            $account->execute(['user'=>$uid]);if(!$account->fetchColumn())Response::notFound();
            $asset=$pdo->prepare("SELECT 1 FROM assets a INNER JOIN customers c ON c.id=a.customer_id WHERE a.id=:asset AND a.customer_id=:customer AND a.status='active' AND c.status='active'");
            $asset->execute(['asset'=>$row['asset_id'],'customer'=>$row['customer_id']]);if(!$asset->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'ASSET_UNAVAILABLE','message'=>'The asset is no longer active.']],409);
            $endpoint=$pdo->prepare("SELECT 1 FROM asset_endpoints WHERE customer_id=:customer AND asset_id=:asset AND protocol='ssh' LIMIT 1");
            $endpoint->execute(['customer'=>$row['customer_id'],'asset'=>$row['asset_id']]);if(!$endpoint->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'SSH_ENDPOINT_MISSING','message'=>'The SSH endpoint is no longer registered.']],409);
            $credential=$pdo->prepare("SELECT status,expires_at,credential_type FROM credentials WHERE id=:credential AND customer_id=:customer AND asset_id=:asset");
            $credential->execute(['credential'=>$row['credential_id'],'customer'=>$row['customer_id'],'asset'=>$row['asset_id']]);$cr=$credential->fetch(PDO::FETCH_ASSOC);
            if(!$cr||$cr['status']!=='active'||!in_array($cr['credential_type'],['password','ssh_key'],true)||($cr['expires_at']!==null&&strtotime((string)$cr['expires_at'])<=time()))
                Response::json(['success'=>false,'error'=>['code'=>'CREDENTIAL_UNAVAILABLE','message'=>'The credential is no longer active.']],409);
            if(!AccessControl::isPlatformAdmin($uid)){
                $grant=$pdo->prepare("SELECT can_use FROM credential_user_grants WHERE credential_id=:credential AND customer_id=:customer AND user_id=:user");
                $grant->execute(['credential'=>$row['credential_id'],'customer'=>$row['customer_id'],'user'=>$uid]);
                if(!(bool)$grant->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'CREDENTIAL_GRANT_REVOKED','message'=>'You no longer have permission to use this credential.']],403);
            }
            $policy=$pdo->prepare("SELECT is_allowed,valid_from,valid_until FROM access_policies WHERE customer_id=:customer AND user_id=:user AND asset_id=:asset AND protocol='ssh'");
            $policy->execute(['customer'=>$row['customer_id'],'user'=>$uid,'asset'=>$row['asset_id']]);$p=$policy->fetch(PDO::FETCH_ASSOC);
            if($p&&(!(bool)$p['is_allowed']||($p['valid_from']!==null&&strtotime((string)$p['valid_from'])>time())||($p['valid_until']!==null&&strtotime((string)$p['valid_until'])<=time())))
                Response::json(['success'=>false,'error'=>['code'=>'ACCESS_POLICY_DENIED','message'=>'The current access policy denies this launch.']],403);

            $pdo->prepare("UPDATE gateway_launch_tickets SET revoked_at=UTC_TIMESTAMP(6) WHERE access_session_id=:session AND consumed_at IS NULL AND revoked_at IS NULL")->execute(['session'=>$id]);
            $token=rtrim(strtr(base64_encode(random_bytes(32)),'+/','-_'),'=');
            $ticket=$pdo->prepare("INSERT INTO gateway_launch_tickets(access_session_id,ticket_hash,expires_at) VALUES(:session,:hash,DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 30 SECOND))");
            $ticket->execute(['session'=>$id,'hash'=>hash('sha256',$token,true)]);
            $pdo->commit();

            (new AuditLogger())->recordResource($uid,(int)$row['customer_id'],'gateway.launch_ticket.issued','access_session','success',$request->ip(),$id);
            Response::json(['success'=>true,'data'=>['ticket'=>$token,'expires_in_seconds'=>30,'access_session_id'=>$id]]);
        }catch(Throwable $e){
            if($pdo->inTransaction())$pdo->rollBack();
            error_log('Gateway launch ticket issuance failed: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_TICKET_ERROR','message'=>'Unable to issue a Gateway launch ticket.']],503);
        }
    }

    public function deny(Request $request,array $params): never
    {
        Csrf::enforce($request);$approver=AccessControl::requirePermission('access.approve');
        ApiRateLimiter::enforce('ssh.deny',$approver,$request->ip(),20,60);
        $id=(string)($params['id']??'');if(!self::validUuid($id))Response::notFound();
        $reason=trim((string)($request->input()['reason']??''));
        if($reason===''||self::length($reason)>1000)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'A denial reason is required (maximum 1000 characters).']],422);
        $pdo=Database::connection();$find=$pdo->prepare('SELECT customer_id,status FROM access_sessions WHERE id=:id');$find->execute(['id'=>$id]);$row=$find->fetch(PDO::FETCH_ASSOC);
        if(!$row)Response::notFound();AccessControl::requireCustomerAccess($approver,(int)$row['customer_id']);
        $requester=$pdo->prepare('SELECT user_id FROM access_sessions WHERE id=:id');$requester->execute(['id'=>$id]);
        if((int)$requester->fetchColumn()===$approver)Response::json(['success'=>false,'error'=>['code'=>'SELF_APPROVAL_FORBIDDEN','message'=>'A requester cannot deny their own SSH access request.']],403);
        $u=$pdo->prepare("UPDATE access_sessions SET status='denied',approved_by=:approver,approved_at=UTC_TIMESTAMP(6),denial_reason=:reason WHERE id=:id AND status='requested' AND expires_at>UTC_TIMESTAMP(6)");
        $u->execute(['approver'=>$approver,'reason'=>$reason,'id'=>$id]);if($u->rowCount()!==1)Response::json(['success'=>false,'error'=>['code'=>'REQUEST_NOT_PENDING','message'=>'The request is no longer pending or has expired.']],409);
        (new AuditLogger())->recordResource($approver,(int)$row['customer_id'],'access.ssh.denied','access_session','success',$request->ip(),$id);
        Response::json(['success'=>true,'data'=>['id'=>$id,'status'=>'denied']]);
    }

    public function cancel(Request $request,array $params): never
    {
        Csrf::enforce($request);$uid=AccessControl::requirePermission('access.request');
        ApiRateLimiter::enforce('ssh.cancel',$uid,$request->ip(),20,60);
        $id=(string)($params['id']??'');if(!self::validUuid($id))Response::notFound();
        $pdo=Database::connection();$find=$pdo->prepare('SELECT user_id,customer_id,status FROM access_sessions WHERE id=:id');$find->execute(['id'=>$id]);$row=$find->fetch(PDO::FETCH_ASSOC);
        if(!$row)Response::notFound();
        if((int)$row['user_id']!==$uid&&!AccessControl::isPlatformAdmin($uid))Response::notFound();
        $u=$pdo->prepare("UPDATE access_sessions SET status='revoked',terminated_by=:actor,termination_reason='Cancelled before gateway launch',ended_at=UTC_TIMESTAMP(6) WHERE id=:id AND status IN ('requested','authorized')");
        $u->execute(['actor'=>$uid,'id'=>$id]);
        (new AuditLogger())->recordResource($uid,(int)$row['customer_id'],'access.ssh.cancelled','access_session','success',$request->ip(),$id);
        Response::json(['success'=>true,'data'=>['id'=>$id,'cancelled'=>$u->rowCount()===1]]);
    }


    private function userHasPermission(PDO $pdo,int $userId,string $permission): bool
    {
        $stmt=$pdo->prepare("SELECT 1 FROM users u
            LEFT JOIN user_roles ur ON ur.user_id=u.id
            LEFT JOIN role_permissions rp ON rp.role_id=ur.role_id
            LEFT JOIN permissions p ON p.id=rp.permission_id AND p.code=:permission
            WHERE u.id=:user AND u.status='active'
              AND (u.is_admin=TRUE OR p.id IS NOT NULL)
            LIMIT 1");
        $stmt->execute(['permission'=>$permission,'user'=>$userId]);
        return (bool)$stmt->fetchColumn();
    }

    private static function uuid(): string
    {
        $b=random_bytes(16);$b[6]=chr((ord($b[6])&0x0f)|0x40);$b[8]=chr((ord($b[8])&0x3f)|0x80);
        $h=bin2hex($b);return substr($h,0,8).'-'.substr($h,8,4).'-'.substr($h,12,4).'-'.substr($h,16,4).'-'.substr($h,20);
    }
    private static function validUuid(string $value): bool{return (bool)preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',$value);}
    private static function length(string $value): int{return preg_match_all('/./us',$value,$matches)?:0;}
}
