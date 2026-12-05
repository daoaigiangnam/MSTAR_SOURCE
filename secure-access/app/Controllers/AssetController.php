<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Csrf;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AccessControl;
use MTechcare\SecureAccess\Services\AuditLogger;
use PDO;
use Throwable;

final class AssetController
{
    public function index(Request $request): never
    {
        $uid=AccessControl::requirePermission('assets.read');
        $pdo=Database::connection();
        $where=[];$params=[];
        $customerId=filter_var($_GET['customer_id']??null,FILTER_VALIDATE_INT);
        $typeId=filter_var($_GET['type_id']??null,FILTER_VALIDATE_INT);
        $status=trim((string)($_GET['status']??''));
        if($customerId){AccessControl::requireCustomerAccess($uid,(int)$customerId);$where[]='a.customer_id=:customer_id';$params['customer_id']=$customerId;}
        if($typeId){$where[]='a.type_id=:type_id';$params['type_id']=$typeId;}
        if($status!==''){if(!in_array($status,['active','inactive','maintenance'],true))Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid asset status.']],422);$where[]='a.status=:status';$params['status']=$status;}
        $sql="SELECT a.id,a.customer_id,c.code customer_code,c.name customer_name,a.branch_id,b.name branch_name,
                     a.type_id,t.code type_code,t.name type_name,a.name,a.hostname,a.management_ip,a.manufacturer,
                     a.model,a.serial_number,a.operating_system,a.environment,a.criticality,a.status,a.created_at,a.updated_at
              FROM assets a INNER JOIN customers c ON c.id=a.customer_id
              INNER JOIN asset_types t ON t.id=a.type_id
              LEFT JOIN customer_branches b ON b.id=a.branch_id AND b.customer_id=a.customer_id";
        if(!AccessControl::isPlatformAdmin($uid)){
            $sql.=" INNER JOIN customer_members cm ON cm.customer_id=a.customer_id";
            $where[]="cm.user_id=:member_user_id";$params['member_user_id']=$uid;
            $where[]="c.status='active'";
        }
        if($where)$sql.=' WHERE '.implode(' AND ',$where);
        $sql.=' ORDER BY c.name,a.name LIMIT 1000';
        $stmt=$pdo->prepare($sql);$stmt->execute($params);
        Response::json(['success'=>true,'data'=>['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC)]]);
    }

    public function types(): never
    {
        AccessControl::requirePermission('assets.read');
        $stmt=Database::connection()->query('SELECT id,code,name FROM asset_types ORDER BY name');
        Response::json(['success'=>true,'data'=>['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC)]]);
    }

    public function show(Request $request,array $params): never
    {
        $uid=AccessControl::requirePermission('assets.read');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);
        if(!$id)Response::notFound();
        $pdo=Database::connection();
        $stmt=$pdo->prepare("SELECT a.*,c.code customer_code,c.name customer_name,b.name branch_name,t.code type_code,t.name type_name
            FROM assets a INNER JOIN customers c ON c.id=a.customer_id
            INNER JOIN asset_types t ON t.id=a.type_id
            LEFT JOIN customer_branches b ON b.id=a.branch_id AND b.customer_id=a.customer_id
            WHERE a.id=:id LIMIT 1");
        $stmt->execute(['id'=>$id]);$asset=$stmt->fetch(PDO::FETCH_ASSOC);
        if(!$asset)Response::notFound();
        AccessControl::requireCustomerAccess($uid,(int)$asset['customer_id']);
        $ep=$pdo->prepare('SELECT id,protocol,label,host,port,path,is_primary,created_at FROM asset_endpoints WHERE customer_id=:customer_id AND asset_id=:asset_id ORDER BY is_primary DESC,protocol,label');
        $ep->execute(['customer_id'=>$asset['customer_id'],'asset_id'=>$id]);
        $asset['endpoints']=$ep->fetchAll(PDO::FETCH_ASSOC);
        Response::json(['success'=>true,'data'=>['item'=>$asset]]);
    }

    public function create(Request $request): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('assets.manage');$in=$request->input();
        $customerId=filter_var($in['customer_id']??null,FILTER_VALIDATE_INT);
        $branchId=isset($in['branch_id'])&&$in['branch_id']!==''?filter_var($in['branch_id'],FILTER_VALIDATE_INT):null;
        $typeId=filter_var($in['type_id']??null,FILTER_VALIDATE_INT);
        $name=trim((string)($in['name']??''));$hostname=trim((string)($in['hostname']??''));$ip=trim((string)($in['management_ip']??''));
        $status=(string)($in['status']??'active');$environment=$in['environment']??null;$criticality=(string)($in['criticality']??'medium');
        if(!$customerId||!$typeId||$branchId===false||$name===''||self::length($name)>190||self::length($hostname)>190||
           ($ip!==''&&filter_var($ip,FILTER_VALIDATE_IP)===false)||
           !in_array($status,['active','inactive','maintenance'],true)||
           ($environment!==null&&!in_array($environment,['production','staging','development','dr'],true))||
           !in_array($criticality,['low','medium','high','critical'],true)){
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid customer, type, asset name, IP address or asset attributes.']],422);
        }
        AccessControl::requireCustomerAccess($actor,(int)$customerId);
        $manufacturer=trim((string)($in['manufacturer']??''));$model=trim((string)($in['model']??''));$serial=trim((string)($in['serial_number']??''));$os=trim((string)($in['operating_system']??''));$description=trim((string)($in['description']??''));
        if(self::length($manufacturer)>120||self::length($model)>120||self::length($serial)>120||self::length($os)>190||self::length($description)>10000)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Asset metadata exceeds allowed length.']],422);
        $pdo=Database::connection();
        $customer=$pdo->prepare("SELECT id FROM customers WHERE id=:id AND status='active'");$customer->execute(['id'=>$customerId]);if(!$customer->fetchColumn())Response::notFound();
        $type=$pdo->prepare('SELECT id FROM asset_types WHERE id=:id');$type->execute(['id'=>$typeId]);if(!$type->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'INVALID_ASSET_TYPE','message'=>'Asset type does not exist.']],422);
        if($branchId){$branch=$pdo->prepare("SELECT id FROM customer_branches WHERE id=:branch_id AND customer_id=:customer_id AND status='active'");$branch->execute(['branch_id'=>$branchId,'customer_id'=>$customerId]);if(!$branch->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'INVALID_BRANCH','message'=>'Branch does not belong to this customer or is inactive.']],422);}
        $pdo->beginTransaction();
        try{
            $stmt=$pdo->prepare("INSERT INTO assets(customer_id,branch_id,type_id,name,hostname,management_ip,manufacturer,model,serial_number,operating_system,environment,criticality,description,status)
                VALUES(:customer_id,:branch_id,:type_id,:name,:hostname,:ip,:manufacturer,:model,:serial,:os,:environment,:criticality,:description,:status)");
            $stmt->execute(['customer_id'=>$customerId,'branch_id'=>$branchId?:null,'type_id'=>$typeId,'name'=>$name,'hostname'=>$hostname?:null,'ip'=>$ip?:null,'manufacturer'=>$manufacturer?:null,'model'=>$model?:null,'serial'=>$serial?:null,'os'=>$os?:null,'environment'=>$environment,'criticality'=>$criticality,'description'=>$description?:null,'status'=>$status]);
            $id=(int)$pdo->lastInsertId();
            if(isset($in['endpoint'])&&is_array($in['endpoint'])&&$in['endpoint']!==[])self::insertEndpoint($pdo,(int)$customerId,$id,$in['endpoint']);
            $pdo->commit();
            (new AuditLogger())->record($actor,'assets.created','success',$request->ip(),(string)$id);
            Response::json(['success'=>true,'data'=>['id'=>$id]],201);
        }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($e instanceof \InvalidArgumentException)Response::json(['success'=>false,'error'=>['code'=>'INVALID_ENDPOINT','message'=>$e->getMessage()]],422);error_log('Asset create failed: '.$e->getMessage());Response::json(['success'=>false,'error'=>['code'=>'SERVICE_UNAVAILABLE','message'=>'Unable to create asset.']],503);}
    }

    public function update(Request $request,array $params): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('assets.manage');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);if(!$id)Response::notFound();
        $in=$request->input();$pdo=Database::connection();
        $find=$pdo->prepare('SELECT id,customer_id FROM assets WHERE id=:id');$find->execute(['id'=>$id]);$current=$find->fetch(PDO::FETCH_ASSOC);if(!$current)Response::notFound();
        AccessControl::requireCustomerAccess($actor,(int)$current['customer_id']);
        $name=trim((string)($in['name']??''));$branchId=isset($in['branch_id'])&&$in['branch_id']!==''?filter_var($in['branch_id'],FILTER_VALIDATE_INT):null;
        $typeId=filter_var($in['type_id']??null,FILTER_VALIDATE_INT);$status=(string)($in['status']??'active');
        $ip=trim((string)($in['management_ip']??''));$environment=$in['environment']??null;$criticality=(string)($in['criticality']??'medium');
        if($name===''||self::length($name)>190||!$typeId||$branchId===false||($ip!==''&&filter_var($ip,FILTER_VALIDATE_IP)===false)||
           !in_array($status,['active','inactive','maintenance'],true)||
           ($environment!==null&&!in_array($environment,['production','staging','development','dr'],true))||
           !in_array($criticality,['low','medium','high','critical'],true))Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid asset attributes.']],422);
        if(self::length(trim((string)($in['hostname']??'')))>190||self::length(trim((string)($in['manufacturer']??'')))>120||self::length(trim((string)($in['model']??'')))>120||self::length(trim((string)($in['serial_number']??'')))>120||self::length(trim((string)($in['operating_system']??'')))>190||self::length(trim((string)($in['description']??'')))>10000)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Asset metadata exceeds allowed length.']],422);
        if($branchId){$b=$pdo->prepare("SELECT id FROM customer_branches WHERE id=:branch_id AND customer_id=:customer_id AND status='active'");$b->execute(['branch_id'=>$branchId,'customer_id'=>$current['customer_id']]);if(!$b->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'INVALID_BRANCH','message'=>'Branch does not belong to this customer or is inactive.']],422);}
        $t=$pdo->prepare('SELECT id FROM asset_types WHERE id=:id');$t->execute(['id'=>$typeId]);if(!$t->fetchColumn())Response::json(['success'=>false,'error'=>['code'=>'INVALID_ASSET_TYPE','message'=>'Asset type does not exist.']],422);
        $stmt=$pdo->prepare('UPDATE assets SET branch_id=:branch_id,type_id=:type_id,name=:name,hostname=:hostname,management_ip=:ip,manufacturer=:manufacturer,model=:model,serial_number=:serial,operating_system=:os,environment=:environment,criticality=:criticality,description=:description,status=:status WHERE id=:id');
        $stmt->execute(['branch_id'=>$branchId?:null,'type_id'=>$typeId,'name'=>$name,'hostname'=>trim((string)($in['hostname']??''))?:null,'ip'=>$ip?:null,'manufacturer'=>trim((string)($in['manufacturer']??''))?:null,'model'=>trim((string)($in['model']??''))?:null,'serial'=>trim((string)($in['serial_number']??''))?:null,'os'=>trim((string)($in['operating_system']??''))?:null,'environment'=>$environment,'criticality'=>$criticality,'description'=>trim((string)($in['description']??''))?:null,'status'=>$status,'id'=>$id]);
        (new AuditLogger())->record($actor,'assets.updated.'.$status,'success',$request->ip(),(string)$id);
        Response::json(['success'=>true,'data'=>['id'=>(int)$id,'status'=>$status]]);
    }

    public function addEndpoint(Request $request,array $params): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('assets.manage');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);if(!$id)Response::notFound();
        $pdo=Database::connection();$find=$pdo->prepare('SELECT customer_id FROM assets WHERE id=:id');$find->execute(['id'=>$id]);$customerId=$find->fetchColumn();if(!$customerId)Response::notFound();AccessControl::requireCustomerAccess($actor,(int)$customerId);
        try{$endpointId=self::insertEndpoint($pdo,(int)$customerId,(int)$id,$request->input());(new AuditLogger())->record($actor,'asset_endpoints.created','success',$request->ip(),(string)$endpointId);Response::json(['success'=>true,'data'=>['id'=>$endpointId]],201);}
        catch(\InvalidArgumentException $e){Response::json(['success'=>false,'error'=>['code'=>'INVALID_ENDPOINT','message'=>$e->getMessage()]],422);}
    }

    public function removeEndpoint(Request $request,array $params): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('assets.manage');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);$endpointId=filter_var($params['endpoint_id']??null,FILTER_VALIDATE_INT);if(!$id||!$endpointId)Response::notFound();
        $pdo=Database::connection();$find=$pdo->prepare('SELECT customer_id FROM assets WHERE id=:id');$find->execute(['id'=>$id]);$customerId=$find->fetchColumn();if(!$customerId)Response::notFound();AccessControl::requireCustomerAccess($actor,(int)$customerId);
        $stmt=$pdo->prepare('DELETE FROM asset_endpoints WHERE id=:endpoint_id AND asset_id=:asset_id AND customer_id=:customer_id');$stmt->execute(['endpoint_id'=>$endpointId,'asset_id'=>$id,'customer_id'=>$customerId]);
        (new AuditLogger())->record($actor,'asset_endpoints.removed','success',$request->ip(),(string)$endpointId);
        Response::json(['success'=>true,'data'=>['removed'=>$stmt->rowCount()===1]]);
    }

    private static function insertEndpoint(PDO $pdo,int $customerId,int $assetId,array $in): int
    {
        $protocol=strtolower(trim((string)($in['protocol']??'')));$host=trim((string)($in['host']??''));$port=filter_var($in['port']??null,FILTER_VALIDATE_INT);
        $label=trim((string)($in['label']??''));$path=trim((string)($in['path']??''));$primary=!empty($in['is_primary']);
        if(!in_array($protocol,['http','https','ssh','rdp'],true)||$host===''||self::length($host)>255||!$port||$port<1||$port>65535||self::length($label)>120||self::length($path)>500)
            throw new \InvalidArgumentException('Endpoint protocol, host, port, label or path is invalid.');
        if(filter_var($host,FILTER_VALIDATE_IP)===false&&!preg_match('/^(?=.{1,253}$)(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)(?:\.(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?))*$/',$host))
            throw new \InvalidArgumentException('Endpoint host must be a valid IP address or hostname.');
        if($primary)$pdo->prepare('UPDATE asset_endpoints SET is_primary=0 WHERE customer_id=:customer_id AND asset_id=:asset_id')->execute(['customer_id'=>$customerId,'asset_id'=>$assetId]);
        $stmt=$pdo->prepare('INSERT INTO asset_endpoints(customer_id,asset_id,protocol,label,host,port,path,is_primary) VALUES(:customer_id,:asset_id,:protocol,:label,:host,:port,:path,:primary)');
        $stmt->execute(['customer_id'=>$customerId,'asset_id'=>$assetId,'protocol'=>$protocol,'label'=>$label?:null,'host'=>$host,'port'=>$port,'path'=>$path?:null,'primary'=>$primary?1:0]);
        return (int)$pdo->lastInsertId();
    }

    private static function length(string $value): int
    {
        return preg_match_all('/./us',$value,$matches)?:0;
    }
}
