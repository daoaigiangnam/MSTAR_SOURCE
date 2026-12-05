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

final class CustomerController
{
    public function index(): never
    {
        $userId=AccessControl::requirePermission('customers.read'); $pdo=Database::connection();
        $columns="c.id,c.code,c.name,c.contact_name,c.contact_email,c.contact_phone,c.status,c.created_at,(SELECT COUNT(*) FROM customer_branches b WHERE b.customer_id=c.id) branch_count,(SELECT COUNT(*) FROM customer_members m WHERE m.customer_id=c.id) member_count";
        if(AccessControl::isPlatformAdmin($userId)) $stmt=$pdo->query("SELECT $columns FROM customers c ORDER BY c.name LIMIT 500");
        else { $stmt=$pdo->prepare("SELECT $columns FROM customers c INNER JOIN customer_members cm ON cm.customer_id=c.id WHERE cm.user_id=:uid AND c.status='active' ORDER BY c.name LIMIT 500");$stmt->execute(['uid'=>$userId]); }
        Response::json(['success'=>true,'data'=>['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC)]]);
    }

    public function create(Request $request): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('customers.manage');$in=$request->input();
        $code=strtoupper(trim((string)($in['code']??'')));$name=trim((string)($in['name']??''));$cn=trim((string)($in['contact_name']??''));$email=trim((string)($in['contact_email']??''));$phone=trim((string)($in['contact_phone']??''));
        if(!preg_match('/^[A-Z0-9_-]{2,50}$/',$code)||$name===''||self::length($name)>190||self::length($cn)>190||self::length($phone)>50||($email!==''&&(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190))) Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Customer code, name or contact information is invalid.']],422);
        try{$pdo=Database::connection();$s=$pdo->prepare("INSERT INTO customers(code,name,contact_name,contact_email,contact_phone,status) VALUES(:code,:name,:cn,:email,:phone,'active')");$s->execute(['code'=>$code,'name'=>$name,'cn'=>$cn?:null,'email'=>$email?:null,'phone'=>$phone?:null]);$id=(int)$pdo->lastInsertId();(new AuditLogger())->record($actor,'customers.created','success',$request->ip(),(string)$id);Response::json(['success'=>true,'data'=>['id'=>$id]],201);}
        catch(Throwable $e){if($e instanceof \PDOException&&$e->getCode()==='23000')Response::json(['success'=>false,'error'=>['code'=>'CUSTOMER_CONFLICT','message'=>'Customer code already exists.']],409);error_log('Customer create failed: '.$e->getMessage());Response::json(['success'=>false,'error'=>['code'=>'SERVICE_UNAVAILABLE','message'=>'Unable to create customer.']],503);}
    }

    public function update(Request $request,array $params): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('customers.manage');$id=filter_var($params['id']??null,FILTER_VALIDATE_INT);$in=$request->input();
        $name=trim((string)($in['name']??''));$status=(string)($in['status']??'active');$cn=trim((string)($in['contact_name']??''));$email=trim((string)($in['contact_email']??''));$phone=trim((string)($in['contact_phone']??''));
        if(!$id||$name===''||self::length($name)>190||!in_array($status,['active','inactive','suspended'],true)||self::length($cn)>190||self::length($phone)>50||($email!==''&&(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190)))Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Customer details are invalid.']],422);
        $pdo=Database::connection();$s=$pdo->prepare('UPDATE customers SET name=:name,contact_name=:cn,contact_email=:email,contact_phone=:phone,status=:status WHERE id=:id');$s->execute(['name'=>$name,'cn'=>$cn?:null,'email'=>$email?:null,'phone'=>$phone?:null,'status'=>$status,'id'=>$id]);
        if($s->rowCount()===0){$c=$pdo->prepare('SELECT id FROM customers WHERE id=:id');$c->execute(['id'=>$id]);if(!$c->fetchColumn())Response::notFound();}
        (new AuditLogger())->record($actor,'customers.updated.'.$status,'success',$request->ip(),(string)$id);Response::json(['success'=>true,'data'=>['id'=>(int)$id,'status'=>$status]]);
    }

    public function branches(Request $request,array $params): never
    {
        $uid=AccessControl::requirePermission('customers.read');$cid=filter_var($params['id']??null,FILTER_VALIDATE_INT);if(!$cid)Response::notFound();AccessControl::requireCustomerAccess($uid,(int)$cid);
        $s=Database::connection()->prepare('SELECT id,customer_id,name,address,status,created_at FROM customer_branches WHERE customer_id=:cid ORDER BY name LIMIT 500');$s->execute(['cid'=>$cid]);Response::json(['success'=>true,'data'=>['items'=>$s->fetchAll(PDO::FETCH_ASSOC)]]);
    }

    public function createBranch(Request $request,array $params): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('customers.manage');$cid=filter_var($params['id']??null,FILTER_VALIDATE_INT);$in=$request->input();$name=trim((string)($in['name']??''));$address=trim((string)($in['address']??''));
        if(!$cid||$name===''||self::length($name)>190||self::length($address)>500)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Branch name or address is invalid.']],422);
        try{$pdo=Database::connection();$c=$pdo->prepare("SELECT id FROM customers WHERE id=:id AND status='active'");$c->execute(['id'=>$cid]);if(!$c->fetchColumn())Response::notFound();$s=$pdo->prepare("INSERT INTO customer_branches(customer_id,name,address,status) VALUES(:cid,:name,:address,'active')");$s->execute(['cid'=>$cid,'name'=>$name,'address'=>$address?:null]);$id=(int)$pdo->lastInsertId();(new AuditLogger())->record($actor,'customer_branches.created','success',$request->ip(),(string)$id);Response::json(['success'=>true,'data'=>['id'=>$id,'customer_id'=>(int)$cid]],201);}
        catch(Throwable $e){if($e instanceof \PDOException&&$e->getCode()==='23000')Response::json(['success'=>false,'error'=>['code'=>'BRANCH_CONFLICT','message'=>'Branch name already exists for this customer.']],409);error_log('Branch create failed: '.$e->getMessage());Response::json(['success'=>false,'error'=>['code'=>'SERVICE_UNAVAILABLE','message'=>'Unable to create branch.']],503);}
    }

    public function members(Request $request,array $params): never
    {
        $uid=AccessControl::requirePermission('users.read');$cid=filter_var($params['id']??null,FILTER_VALIDATE_INT);if(!$cid)Response::notFound();AccessControl::requireCustomerAccess($uid,(int)$cid);
        $s=Database::connection()->prepare('SELECT u.id,u.username,u.email,u.full_name,u.status,cm.created_at FROM customer_members cm INNER JOIN users u ON u.id=cm.user_id WHERE cm.customer_id=:cid ORDER BY u.full_name LIMIT 500');$s->execute(['cid'=>$cid]);Response::json(['success'=>true,'data'=>['items'=>$s->fetchAll(PDO::FETCH_ASSOC)]]);
    }

    public function assignMember(Request $request,array $params): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('users.manage');$cid=filter_var($params['id']??null,FILTER_VALIDATE_INT);$uid=filter_var($request->input()['user_id']??null,FILTER_VALIDATE_INT);if(!$cid||!$uid)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Customer ID and user ID are required.']],422);
        $pdo=Database::connection();$c=$pdo->prepare("SELECT id FROM customers WHERE id=:id AND status='active'");$c->execute(['id'=>$cid]);if(!$c->fetchColumn())Response::notFound();$u=$pdo->prepare("SELECT id FROM users WHERE id=:id AND status='active'");$u->execute(['id'=>$uid]);if(!$u->fetchColumn())Response::notFound();
        $s=$pdo->prepare('INSERT IGNORE INTO customer_members(customer_id,user_id) VALUES(:cid,:uid)');$s->execute(['cid'=>$cid,'uid'=>$uid]);(new AuditLogger())->record($actor,'customer_members.assigned','success',$request->ip(),$cid.':'.$uid);Response::json(['success'=>true,'data'=>['customer_id'=>(int)$cid,'user_id'=>(int)$uid]]);
    }

    public function removeMember(Request $request,array $params): never
    {
        Csrf::enforce($request);$actor=AccessControl::requirePermission('users.manage');$cid=filter_var($params['id']??null,FILTER_VALIDATE_INT);$uid=filter_var($params['user_id']??null,FILTER_VALIDATE_INT);if(!$cid||!$uid)Response::notFound();
        $s=Database::connection()->prepare('DELETE FROM customer_members WHERE customer_id=:cid AND user_id=:uid');$s->execute(['cid'=>$cid,'uid'=>$uid]);(new AuditLogger())->record($actor,'customer_members.removed','success',$request->ip(),$cid.':'.$uid);Response::json(['success'=>true,'data'=>['removed'=>$s->rowCount()===1]]);
    }
    private static function length(string $value): int
    {
        return preg_match_all('/./us', $value, $matches) ?: 0;
    }
}
