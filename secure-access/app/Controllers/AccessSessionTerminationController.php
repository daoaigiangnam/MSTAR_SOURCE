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

final class AccessSessionTerminationController
{
    public function terminate(Request $request,array $params): never
    {
        Csrf::enforce($request);
        $actor=AccessControl::requirePermission('access.terminate');
        ApiRateLimiter::enforce('ssh.terminate',$actor,$request->ip(),20,60);
        $id=(string)($params['id']??'');
        if(!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',$id))Response::notFound();
        $input=$request->input();$reason=trim((string)($input['reason']??'Administrator terminated session'));
        if($reason===''||strlen($reason)>500)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'A termination reason is required (maximum 500 characters).']],422);
        $pdo=Database::connection();
        try{
            $pdo->beginTransaction();
            $find=$pdo->prepare('SELECT customer_id,status,user_id FROM access_sessions WHERE id=:id FOR UPDATE');
            $find->execute(['id'=>$id]);$row=$find->fetch(PDO::FETCH_ASSOC);
            if(!$row)Response::notFound();
            AccessControl::requireCustomerAccess($actor,(int)$row['customer_id']);
            if(!in_array($row['status'],['launching','active'],true)){
                $pdo->rollBack();
                Response::json(['success'=>false,'error'=>['code'=>'SESSION_NOT_ACTIVE','message'=>'Only launching or active sessions can be terminated.']],409);
            }
            $update=$pdo->prepare("UPDATE access_sessions SET status='terminating',terminated_by=:actor,termination_reason=:reason WHERE id=:id AND status IN ('launching','active')");
            $update->execute(['actor'=>$actor,'reason'=>$reason,'id'=>$id]);
            if($update->rowCount()!==1){$pdo->rollBack();Response::json(['success'=>false,'error'=>['code'=>'SESSION_STATE_CONFLICT','message'=>'The session state changed. Refresh and retry.']],409);}
            $pdo->commit();
            (new AuditLogger())->recordResource($actor,(int)$row['customer_id'],'access.ssh.termination_requested','access_session','success',$request->ip(),$id);
            Response::json(['success'=>true,'data'=>['id'=>$id,'status'=>'terminating','message'=>'The Gateway will close this session on its next heartbeat.']]);
        }catch(Throwable $e){
            if($pdo->inTransaction())$pdo->rollBack();
            if($e instanceof RuntimeException)throw $e;
            error_log('SSH session termination request failed: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'SESSION_TERMINATION_ERROR','message'=>'Unable to request session termination.']],503);
        }
    }
}
