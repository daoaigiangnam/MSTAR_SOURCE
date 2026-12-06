<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AccessControl;
use PDO;

final class AuditController
{
    public function index(): never
    {
        $viewer=AccessControl::requirePermission('audit.read');
        $customerRaw=trim((string)($_GET['customer_id']??''));
        $customerId=null;
        if($customerRaw!==''){
            $customerId=filter_var($customerRaw,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            if($customerId===false)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid customer_id.']],422);
            $customerId=(int)$customerId;
            AccessControl::requireCustomerAccess($viewer,$customerId);
        }

        $result=trim((string)($_GET['result']??''));
        if($result!==''&&!in_array($result,['success','failure'],true))
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid audit result filter.']],422);
        $action=trim((string)($_GET['action']??''));
        if(strlen($action)>100||($action!==''&&!preg_match('/^[a-zA-Z0-9_.:-]+$/',$action)))
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid audit action filter.']],422);
        $from=trim((string)($_GET['from']??''));
        $to=trim((string)($_GET['to']??''));
        foreach(['from'=>$from,'to'=>$to] as $field=>$date){
            if($date!==''&&!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date))
                Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Dates must use YYYY-MM-DD format.']],422);
            if($date!==''&&\DateTimeImmutable::createFromFormat('!Y-m-d',$date)===false)
                Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid calendar date.']],422);
        }
        if($from!==''&&$to!==''&&$from>$to)
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'The from date must not be after the to date.']],422);

        $page=filter_var($_GET['page']??1,FILTER_VALIDATE_INT,['options'=>['default'=>1,'min_range'=>1,'max_range'=>100000]]);
        $perPage=filter_var($_GET['per_page']??25,FILTER_VALIDATE_INT,['options'=>['default'=>25,'min_range'=>1,'max_range'=>100]]);
        $offset=($page-1)*$perPage;
        $where=[];$params=[];
        if(!AccessControl::isPlatformAdmin($viewer)){
            $where[]='(al.user_id=:viewer OR EXISTS (SELECT 1 FROM customer_members cm WHERE cm.customer_id=al.customer_id AND cm.user_id=:member))';
            $params['viewer']=$viewer;$params['member']=$viewer;
        }
        if($customerId!==null){$where[]='al.customer_id=:customer';$params['customer']=$customerId;}
        if($result!==''){$where[]='al.result=:result';$params['result']=$result;}
        if($action!==''){$where[]='al.action=:action';$params['action']=$action;}
        if($from!==''){$where[]='al.created_at>=:from_date';$params['from_date']=$from.' 00:00:00.000000';}
        if($to!==''){$where[]='al.created_at<:to_exclusive';$params['to_exclusive']=(new \DateTimeImmutable($to))->modify('+1 day')->format('Y-m-d').' 00:00:00.000000';}
        $clause=$where?' WHERE '.implode(' AND ',$where):'';
        $pdo=Database::connection();
        $count=$pdo->prepare('SELECT COUNT(*) FROM audit_logs al'.$clause);$count->execute($params);
        $total=(int)$count->fetchColumn();
        $sql='SELECT al.id,al.user_id,u.username,u.full_name,al.customer_id,c.code customer_code,c.name customer_name,al.action,al.resource_type,al.resource_id,al.source_ip,al.result,al.correlation_id,al.created_at FROM audit_logs al LEFT JOIN users u ON u.id=al.user_id LEFT JOIN customers c ON c.id=al.customer_id'.$clause.' ORDER BY al.created_at DESC,al.id DESC LIMIT '.(int)$perPage.' OFFSET '.(int)$offset;
        $stmt=$pdo->prepare($sql);$stmt->execute($params);
        Response::json(['success'=>true,'data'=>['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC),'pagination'=>['page'=>$page,'per_page'=>$perPage,'total'=>$total,'pages'=>(int)ceil($total/$perPage)]]]);
    }

    public function exportCsv(): never
    {
        $viewer=AccessControl::requirePermission('audit.read');
        $customerRaw=trim((string)($_GET['customer_id']??''));
        $customerId=null;
        if($customerRaw!==''){
            $customerId=filter_var($customerRaw,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            if($customerId===false)Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid customer_id.']],422);
            $customerId=(int)$customerId;
            AccessControl::requireCustomerAccess($viewer,$customerId);
        }
        $result=trim((string)($_GET['result']??''));
        if($result!==''&&!in_array($result,['success','failure'],true))
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid audit result filter.']],422);
        $action=trim((string)($_GET['action']??''));
        if(strlen($action)>100||($action!==''&&!preg_match('/^[a-zA-Z0-9_.:-]+$/',$action)))
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid audit action filter.']],422);
        $from=trim((string)($_GET['from']??''));$to=trim((string)($_GET['to']??''));
        foreach(['from'=>$from,'to'=>$to] as $field=>$date){
            if($date!==''&&!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/',$date))
                Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Dates must use YYYY-MM-DD format.']],422);
            if($date!==''){
                $parsed=\\DateTimeImmutable::createFromFormat('!Y-m-d',$date);
                $errors=\\DateTimeImmutable::getLastErrors();
                if($parsed===false||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$parsed->format('Y-m-d')!==$date)
                    Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Invalid calendar date.']],422);
            }
        }
        if($from!==''&&$to!==''&&$from>$to)
            Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'The from date must not be after the to date.']],422);
        $where=[];$params=[];
        if(!AccessControl::isPlatformAdmin($viewer)){
            $where[]='(al.user_id=:viewer OR EXISTS (SELECT 1 FROM customer_members cm WHERE cm.customer_id=al.customer_id AND cm.user_id=:member))';
            $params['viewer']=$viewer;$params['member']=$viewer;
        }
        if($customerId!==null){$where[]='al.customer_id=:customer';$params['customer']=$customerId;}
        if($result!==''){$where[]='al.result=:result';$params['result']=$result;}
        if($action!==''){$where[]='al.action=:action';$params['action']=$action;}
        if($from!==''){$where[]='al.created_at>=:from_date';$params['from_date']=$from.' 00:00:00.000000';}
        if($to!==''){$where[]='al.created_at<:to_exclusive';$params['to_exclusive']=(new \\DateTimeImmutable($to))->modify('+1 day')->format('Y-m-d').' 00:00:00.000000';}
        $clause=$where?' WHERE '.implode(' AND ',$where):'';
        $sql='SELECT al.created_at,u.username,u.full_name,c.code customer_code,c.name customer_name,al.action,al.resource_type,al.resource_id,al.source_ip,al.result,al.correlation_id FROM audit_logs al LEFT JOIN users u ON u.id=al.user_id LEFT JOIN customers c ON c.id=al.customer_id'.$clause.' ORDER BY al.created_at DESC,al.id DESC LIMIT 10000';
        $stmt=Database::connection()->prepare($sql);$stmt->execute($params);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="mtechcare-audit-'.gmdate('Ymd-His').'.csv"');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('X-Content-Type-Options: nosniff');
        $out=fopen('php://output','wb');
        if($out===false)Response::json(['success'=>false,'error'=>['code'=>'EXPORT_FAILED','message'=>'Unable to create audit export.']],503);
        fwrite($out,"\\xEF\\xBB\\xBF");
        fputcsv($out,['created_at','username','full_name','customer_code','customer_name','action','resource_type','resource_id','source_ip','result','correlation_id']);
        while($row=$stmt->fetch(PDO::FETCH_NUM)){
            $safe=array_map(static function($value): string {
                $value=(string)($value??'');
                if($value!==''&&preg_match('/^[\\s]*[=+@\\-]/u',$value))return "'".$value;
                return $value;
            },$row);
            fputcsv($out,$safe);
        }
        fclose($out);
        exit;
    }

}
