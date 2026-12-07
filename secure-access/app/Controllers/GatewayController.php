<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Csrf;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AccessControl;
use MTechcare\SecureAccess\Services\AuditLogger;
use MTechcare\SecureAccess\Services\GatewayRequestAuthenticator;
use PDO;
use PDOException;
use Throwable;

final class GatewayController
{
    public function redeem(Request $request): never
    {
        $input=$request->input();
        $ticket=$input['ticket']??null;
        if(!is_string($ticket)||!preg_match('/^[A-Za-z0-9_-]{43}$/',$ticket)||count($input)!==1){
            Response::json(['success'=>false,'error'=>['code'=>'INVALID_GATEWAY_REQUEST','message'=>'A single valid launch ticket is required.']],422);
        }
        $path='/api/v1/internal/gateway/redeem';
        $canonicalBody=json_encode(['ticket'=>$ticket],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        $auth=GatewayRequestAuthenticator::verify($request,$path,$canonicalBody);
        if($auth===null) Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_AUTH_FAILED','message'=>'Gateway service authentication failed.']],401);

        $pdo=Database::connection();
        try{
            $pdo->beginTransaction();
            $this->storeNonce($pdo,$auth['nonce']);
            $find=$pdo->prepare("SELECT t.id ticket_id,t.access_session_id,t.expires_at ticket_expires,t.consumed_at,t.revoked_at,
                    s.user_id,s.customer_id,s.asset_id,s.credential_id,s.protocol,s.status session_status,s.expires_at session_expires,
                    a.name asset_name,c.code customer_code,c.name customer_name,e.host,e.port,
                    cr.credential_type,cr.secret_ciphertext,cr.secret_nonce,cr.secret_tag,cr.wrapped_dek,
                    cr.wrapped_dek_nonce,cr.wrapped_dek_tag,cr.kek_version,cr.secret_version
                FROM gateway_launch_tickets t
                INNER JOIN access_sessions s ON s.id=t.access_session_id
                INNER JOIN assets a ON a.id=s.asset_id AND a.customer_id=s.customer_id
                INNER JOIN customers c ON c.id=s.customer_id
                INNER JOIN credentials cr ON cr.id=s.credential_id AND cr.customer_id=s.customer_id AND cr.asset_id=s.asset_id
                INNER JOIN asset_endpoints e ON e.customer_id=s.customer_id AND e.asset_id=s.asset_id AND e.protocol='ssh'
                WHERE t.ticket_hash=:hash ORDER BY e.is_primary DESC,e.id ASC LIMIT 1 FOR UPDATE");
            $find->execute(['hash'=>hash('sha256',$ticket,true)]);
            $row=$find->fetch(PDO::FETCH_ASSOC);
            if(!$row||$row['consumed_at']!==null||$row['revoked_at']!==null||
                strtotime((string)$row['ticket_expires'])<=time()||$row['session_status']!=='authorized'||
                strtotime((string)$row['session_expires'])<=time()) {
                $pdo->rollBack();
                Response::json(['success'=>false,'error'=>['code'=>'TICKET_INVALID_OR_EXPIRED','message'=>'The launch ticket is invalid, expired, or already used.']],401);
            }
            $state=$pdo->prepare("SELECT u.status user_status,a.status asset_status,c.status customer_status,cr.status credential_status,cr.expires_at credential_expires
                FROM users u JOIN assets a ON a.id=:asset AND a.customer_id=:customer
                JOIN customers c ON c.id=:customer JOIN credentials cr ON cr.id=:credential AND cr.customer_id=:customer AND cr.asset_id=:asset
                WHERE u.id=:user");
            $state->execute(['asset'=>$row['asset_id'],'customer'=>$row['customer_id'],'credential'=>$row['credential_id'],'user'=>$row['user_id']]);
            $live=$state->fetch(PDO::FETCH_ASSOC);
            if(!$live||$live['user_status']!=='active'||$live['asset_status']!=='active'||$live['customer_status']!=='active'||
                $live['credential_status']!=='active'||($live['credential_expires']!==null&&strtotime((string)$live['credential_expires'])<=time())){
                $pdo->rollBack();
                Response::json(['success'=>false,'error'=>['code'=>'ACCESS_REVOKED','message'=>'The account, customer, asset, or credential is no longer active.']],403);
            }
            $membership=$pdo->prepare('SELECT 1 FROM customer_members WHERE customer_id=:customer AND user_id=:user');
            $membership->execute(['customer'=>$row['customer_id'],'user'=>$row['user_id']]);
            $legacy=$pdo->prepare("SELECT is_admin FROM users WHERE id=:user AND status='active'");
            $legacy->execute(['user'=>$row['user_id']]);
            $isLegacy=(bool)$legacy->fetchColumn();
            $role=$pdo->prepare("SELECT 1 FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=:user AND r.code IN ('SUPER_ADMIN','IT_ADMIN') LIMIT 1");
            $role->execute(['user'=>$row['user_id']]);
            if(!$isLegacy&&!$role->fetchColumn()&&!$membership->fetchColumn()){
                $pdo->rollBack();
                Response::json(['success'=>false,'error'=>['code'=>'TENANT_ACCESS_REVOKED','message'=>'The requester is no longer assigned to this customer.']],403);
            }
            if(!$isLegacy){
                $grant=$pdo->prepare('SELECT can_use FROM credential_user_grants WHERE credential_id=:credential AND customer_id=:customer AND user_id=:user');
                $grant->execute(['credential'=>$row['credential_id'],'customer'=>$row['customer_id'],'user'=>$row['user_id']]);
                if(!(bool)$grant->fetchColumn()){
                    $pdo->rollBack();
                    Response::json(['success'=>false,'error'=>['code'=>'CREDENTIAL_GRANT_REVOKED','message'=>'Credential use permission has been revoked.']],403);
                }
            }
            $policy=$pdo->prepare("SELECT is_allowed,valid_from,valid_until FROM access_policies WHERE customer_id=:customer AND user_id=:user AND asset_id=:asset AND protocol='ssh'");
            $policy->execute(['customer'=>$row['customer_id'],'user'=>$row['user_id'],'asset'=>$row['asset_id']]);
            $p=$policy->fetch(PDO::FETCH_ASSOC);
            if($p&&(!(bool)$p['is_allowed']||($p['valid_from']!==null&&strtotime((string)$p['valid_from'])>time())||($p['valid_until']!==null&&strtotime((string)$p['valid_until'])<=time()))){
                $pdo->rollBack();
                Response::json(['success'=>false,'error'=>['code'=>'ACCESS_POLICY_DENIED','message'=>'The current access policy denies this connection.']],403);
            }
            // Serialize quota checks on the customer and requester rows. This keeps
            // per-customer and per-user limits correct across multiple Gateway replicas.
            $lockCustomer=$pdo->prepare('SELECT id FROM customers WHERE id=:customer FOR UPDATE');
            $lockCustomer->execute(['customer'=>$row['customer_id']]);
            $lockUser=$pdo->prepare('SELECT id FROM users WHERE id=:user FOR UPDATE');
            $lockUser->execute(['user'=>$row['user_id']]);
            $maxPerUser=self::positiveLimit('GATEWAY_MAX_CONCURRENT_SESSIONS_PER_USER',2,100);
            $maxPerCustomer=self::positiveLimit('GATEWAY_MAX_CONCURRENT_SESSIONS_PER_CUSTOMER',20,500);
            $countUser=$pdo->prepare("SELECT COUNT(*) FROM access_sessions WHERE user_id=:user AND id<>:session AND status IN ('launching','active','terminating')");
            $countUser->execute(['user'=>$row['user_id'],'session'=>$row['access_session_id']]);
            if((int)$countUser->fetchColumn()>=$maxPerUser){
                $pdo->rollBack();
                Response::json(['success'=>false,'error'=>['code'=>'USER_SESSION_QUOTA_EXCEEDED','message'=>'The requester has reached the concurrent SSH session limit.']],429);
            }
            $countCustomer=$pdo->prepare("SELECT COUNT(*) FROM access_sessions WHERE customer_id=:customer AND id<>:session AND status IN ('launching','active','terminating')");
            $countCustomer->execute(['customer'=>$row['customer_id'],'session'=>$row['access_session_id']]);
            if((int)$countCustomer->fetchColumn()>=$maxPerCustomer){
                $pdo->rollBack();
                Response::json(['success'=>false,'error'=>['code'=>'CUSTOMER_SESSION_QUOTA_EXCEEDED','message'=>'The customer has reached the concurrent SSH session limit.']],429);
            }

            $sessionRef=bin2hex(random_bytes(32));
            $consume=$pdo->prepare('UPDATE gateway_launch_tickets SET consumed_at=UTC_TIMESTAMP(6) WHERE id=:id AND consumed_at IS NULL AND revoked_at IS NULL AND expires_at>UTC_TIMESTAMP(6)');
            $consume->execute(['id'=>$row['ticket_id']]);
            if($consume->rowCount()!==1){$pdo->rollBack();Response::json(['success'=>false,'error'=>['code'=>'TICKET_REPLAY_REJECTED','message'=>'The launch ticket has already been consumed.']],409);}
            $update=$pdo->prepare("UPDATE access_sessions SET status='launching',gateway_session_ref=:ref,started_at=UTC_TIMESTAMP(6),last_activity_at=UTC_TIMESTAMP(6) WHERE id=:id AND status='authorized'");
            $update->execute(['ref'=>$sessionRef,'id'=>$row['access_session_id']]);
            if($update->rowCount()!==1){$pdo->rollBack();Response::json(['success'=>false,'error'=>['code'=>'SESSION_STATE_CONFLICT','message'=>'The access session is no longer launchable.']],409);}
            $pdo->commit();
            Response::json(['success'=>true,'data'=>[
                'gateway_session_ref'=>$sessionRef,'access_session_id'=>$row['access_session_id'],
                'customer'=>['id'=>(int)$row['customer_id'],'code'=>$row['customer_code'],'name'=>$row['customer_name']],
                'asset'=>['id'=>(int)$row['asset_id'],'name'=>$row['asset_name'],'host'=>$row['host'],'port'=>(int)$row['port'],'protocol'=>'ssh'],
                'credential'=>['id'=>(int)$row['credential_id'],'type'=>$row['credential_type'],'secret_version'=>(int)$row['secret_version'],
                    'ciphertext'=>base64_encode($row['secret_ciphertext']),'nonce'=>base64_encode($row['secret_nonce']),
                    'tag'=>base64_encode($row['secret_tag']),'wrapped_dek'=>base64_encode($row['wrapped_dek']),
                    'wrapped_dek_nonce'=>base64_encode($row['wrapped_dek_nonce']),'wrapped_dek_tag'=>base64_encode($row['wrapped_dek_tag']),
                    'kek_version'=>$row['kek_version'],
                    'aad'=>'mtechcare-credential:v1:'.(int)$row['customer_id'].':'.(int)$row['asset_id'].':'.$row['credential_type'].':'.(int)$row['secret_version']],
                'limits'=>['connect_by_seconds'=>30,'session_max_seconds'=>1800]
            ]]);
        }catch(PDOException $e){
            if($pdo->inTransaction())$pdo->rollBack();
            if((string)$e->getCode()==='23000')Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_REPLAY_REJECTED','message'=>'The signed request nonce has already been used.']],409);
            error_log('Gateway redemption database failure: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_REDEEM_UNAVAILABLE','message'=>'Gateway redemption is temporarily unavailable.']],503);
        }catch(Throwable $e){
            if($pdo->inTransaction())$pdo->rollBack();
            error_log('Gateway redemption failure: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_REDEEM_UNAVAILABLE','message'=>'Gateway redemption is temporarily unavailable.']],503);
        }
    }

    public function lifecycle(Request $request): never
    {
        $input=$request->input();
        $sessionId=$input['access_session_id']??null;$sessionRef=$input['gateway_session_ref']??null;
        $status=$input['status']??null;$reason=$input['reason']??'';
        if(count($input)!==4||!is_string($sessionId)||!preg_match('/^[0-9a-f-]{36}$/i',$sessionId)||
            !is_string($sessionRef)||!preg_match('/^[a-f0-9]{64}$/',$sessionRef)||
            !in_array($status,['active','terminated','failed'],true)||!is_string($reason)||strlen($reason)>200){
            Response::json(['success'=>false,'error'=>['code'=>'INVALID_LIFECYCLE_EVENT','message'=>'Invalid Gateway lifecycle event.']],422);
        }
        $path='/api/v1/internal/gateway/lifecycle';
        $canonicalBody=json_encode(['access_session_id'=>$sessionId,'gateway_session_ref'=>$sessionRef,'status'=>$status,'reason'=>$reason],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        $auth=GatewayRequestAuthenticator::verify($request,$path,$canonicalBody);
        if($auth===null) Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_AUTH_FAILED','message'=>'Gateway service authentication failed.']],401);
        $pdo=Database::connection();
        try{
            $pdo->beginTransaction();$this->storeNonce($pdo,$auth['nonce']);
            $find=$pdo->prepare('SELECT id,customer_id,status FROM access_sessions WHERE id=:id AND gateway_session_ref=:ref FOR UPDATE');
            $find->execute(['id'=>$sessionId,'ref'=>$sessionRef]);$row=$find->fetch(PDO::FETCH_ASSOC);
            if(!$row){$pdo->rollBack();Response::json(['success'=>false,'error'=>['code'=>'SESSION_NOT_FOUND','message'=>'Gateway session was not found.']],404);}
            if($status==='active'){
                $stmt=$pdo->prepare("UPDATE access_sessions SET status='active',last_activity_at=UTC_TIMESTAMP(6) WHERE id=:id AND status='launching'");
                $stmt->execute(['id'=>$sessionId]);
            }else{
                $stmt=$pdo->prepare("UPDATE access_sessions SET status=:status,ended_at=UTC_TIMESTAMP(6),last_activity_at=UTC_TIMESTAMP(6),termination_reason=:reason WHERE id=:id AND status IN ('launching','active','terminating')");
                $stmt->execute(['status'=>$status,'reason'=>$reason,'id'=>$sessionId]);
            }
            if($stmt->rowCount()===0&&!(($status==='active'&&$row['status']==='active')||($status!=='active'&&in_array($row['status'],['terminated','failed','revoked'],true)))){
                $pdo->rollBack();Response::json(['success'=>false,'error'=>['code'=>'SESSION_STATE_CONFLICT','message'=>'Gateway lifecycle transition is not allowed.']],409);
            }
            $pdo->commit();
            Response::json(['success'=>true,'data'=>['accepted'=>true,'status'=>$status]]);
        }catch(PDOException $e){
            if($pdo->inTransaction())$pdo->rollBack();
            if((string)$e->getCode()==='23000')Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_REPLAY_REJECTED','message'=>'The signed request nonce has already been used.']],409);
            error_log('Gateway lifecycle database failure: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_LIFECYCLE_UNAVAILABLE','message'=>'Gateway lifecycle update is temporarily unavailable.']],503);
        }catch(Throwable $e){
            if($pdo->inTransaction())$pdo->rollBack();
            error_log('Gateway lifecycle failure: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_LIFECYCLE_UNAVAILABLE','message'=>'Gateway lifecycle update is temporarily unavailable.']],503);
        }
    }

    public function heartbeat(Request $request): never
    {
        $input=$request->input();$sessionId=$input['access_session_id']??null;$sessionRef=$input['gateway_session_ref']??null;
        if(count($input)!==2||!is_string($sessionId)||!preg_match('/^[0-9a-f-]{36}$/i',$sessionId)||
            !is_string($sessionRef)||!preg_match('/^[a-f0-9]{64}$/',$sessionRef)){
            Response::json(['success'=>false,'error'=>['code'=>'INVALID_HEARTBEAT','message'=>'Invalid Gateway heartbeat.']],422);
        }
        $path='/api/v1/internal/gateway/heartbeat';
        $canonicalBody=json_encode(['access_session_id'=>$sessionId,'gateway_session_ref'=>$sessionRef],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        $auth=GatewayRequestAuthenticator::verify($request,$path,$canonicalBody);
        if($auth===null)Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_AUTH_FAILED','message'=>'Gateway service authentication failed.']],401);
        $pdo=Database::connection();
        try{
            $pdo->beginTransaction();$this->storeNonce($pdo,$auth['nonce']);
            $find=$pdo->prepare('SELECT id,status FROM access_sessions WHERE id=:id AND gateway_session_ref=:ref FOR UPDATE');
            $find->execute(['id'=>$sessionId,'ref'=>$sessionRef]);$row=$find->fetch(PDO::FETCH_ASSOC);
            if(!$row){$pdo->rollBack();Response::json(['success'=>false,'error'=>['code'=>'SESSION_NOT_FOUND','message'=>'Gateway session was not found.']],404);}
            $terminate=in_array($row['status'],['terminating','revoked','expired','failed','terminated'],true);
            if(!$terminate&&in_array($row['status'],['launching','active'],true)){
                $touch=$pdo->prepare('UPDATE access_sessions SET last_activity_at=UTC_TIMESTAMP(6) WHERE id=:id AND gateway_session_ref=:ref');
                $touch->execute(['id'=>$sessionId,'ref'=>$sessionRef]);
            }else{$terminate=true;}
            $pdo->commit();
            Response::json(['success'=>true,'data'=>['terminate'=>$terminate,'interval_seconds'=>5]]);
        }catch(PDOException $e){
            if($pdo->inTransaction())$pdo->rollBack();
            if((string)$e->getCode()==='23000')Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_REPLAY_REJECTED','message'=>'The signed request nonce has already been used.']],409);
            error_log('Gateway heartbeat database failure: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_HEARTBEAT_UNAVAILABLE','message'=>'Gateway heartbeat is temporarily unavailable.']],503);
        }catch(Throwable $e){
            if($pdo->inTransaction())$pdo->rollBack();
            error_log('Gateway heartbeat failure: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'GATEWAY_HEARTBEAT_UNAVAILABLE','message'=>'Gateway heartbeat is temporarily unavailable.']],503);
        }
    }

    private static function positiveLimit(string $name,int $default,int $maximum): int
    {
        $raw=getenv($name);
        if($raw===false||$raw==='')return $default;
        if(!ctype_digit((string)$raw))return $default;
        $value=(int)$raw;
        return $value>=1&&$value<=$maximum?$value:$default;
    }

    private function storeNonce(PDO $pdo,string $nonce): void
    {
        $stmt=$pdo->prepare('INSERT INTO gateway_request_nonces(nonce,expires_at) VALUES(:nonce,DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 5 MINUTE))');
        $stmt->execute(['nonce'=>hex2bin($nonce)]);
    }
}
