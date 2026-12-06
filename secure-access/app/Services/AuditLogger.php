<?php
declare(strict_types=1);
namespace MTechcare\SecureAccess\Services;
use MTechcare\SecureAccess\Core\Database;
use Throwable;
final class AuditLogger
{
    public function record(?int $userId,string $action,string $result,string $ip,?string $resourceId=null): void {
        try {
            $stmt=Database::connection()->prepare('INSERT INTO audit_logs (user_id,action,resource_type,resource_id,source_ip,result,correlation_id) VALUES (:uid,:action,\'authentication\',:resource,:ip,:result,:correlation)');
            $stmt->execute(['uid'=>$userId,'action'=>$action,'resource'=>$resourceId,'ip'=>filter_var($ip,FILTER_VALIDATE_IP)?$ip:null,'result'=>$result,'correlation'=>$this->uuid()]);
        } catch(Throwable $e) { error_log('Audit write failed: '.$e->getMessage()); }
    }
    public function recordResource(?int $userId,?int $customerId,string $action,string $resourceType,string $result,string $ip,?string $resourceId=null): void {
        try {
            $stmt=Database::connection()->prepare('INSERT INTO audit_logs (user_id,customer_id,action,resource_type,resource_id,source_ip,result,correlation_id) VALUES (:uid,:customer,:action,:type,:resource,:ip,:result,:correlation)');
            $stmt->execute(['uid'=>$userId,'customer'=>$customerId,'action'=>$action,'type'=>$resourceType,'resource'=>$resourceId,'ip'=>filter_var($ip,FILTER_VALIDATE_IP)?$ip:null,'result'=>$result,'correlation'=>$this->uuid()]);
        } catch(Throwable $e) { error_log('Audit write failed: '.$e->getMessage()); }
    }
    private function uuid(): string {
        $b=random_bytes(16); $b[6]=chr((ord($b[6])&0x0f)|0x40); $b[8]=chr((ord($b[8])&0x3f)|0x80);
        $h=bin2hex($b); return substr($h,0,8).'-'.substr($h,8,4).'-'.substr($h,12,4).'-'.substr($h,16,4).'-'.substr($h,20);
    }
}
