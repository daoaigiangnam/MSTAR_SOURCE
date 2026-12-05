<?php
declare(strict_types=1);
namespace MTechcare\SecureAccess\Controllers;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Response;
use PDO;
final class CustomerController {
    public function index(): never {
        if (empty($_SESSION['user_id']) || empty($_SESSION['mfa_verified_at'])) Response::json(['success'=>false,'error'=>['code'=>'UNAUTHORIZED','message'=>'Authentication and MFA are required.']],401);
        $pdo=Database::connection();
        if (!empty($_SESSION['is_admin'])) $stmt=$pdo->query('SELECT id,code,name,status,created_at FROM customers ORDER BY name LIMIT 500');
        else {
            $stmt=$pdo->prepare('SELECT c.id,c.code,c.name,c.status,c.created_at FROM customers c INNER JOIN customer_members cm ON cm.customer_id=c.id WHERE cm.user_id=:user_id ORDER BY c.name LIMIT 500');
            $stmt->execute(['user_id'=>(int)$_SESSION['user_id']]);
        }
        Response::json(['success'=>true,'data'=>['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC)]]);
    }
}