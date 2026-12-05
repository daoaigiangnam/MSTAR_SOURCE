<?php
declare(strict_types=1);
namespace MTechcare\SecureAccess\Controllers;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Response;
use PDO;
final class AssetController {
    public function index(): never {
        if (empty($_SESSION['user_id']) || empty($_SESSION['mfa_verified_at'])) Response::json(['success'=>false,'error'=>['code'=>'UNAUTHORIZED','message'=>'Authentication and MFA are required.']],401);
        $pdo = Database::connection();
        if (!empty($_SESSION['is_admin'])) {
            $stmt = $pdo->query('SELECT a.id,a.customer_id,c.code customer_code,c.name customer_name,a.name,a.hostname,a.management_ip,t.code asset_type,a.status FROM assets a JOIN customers c ON c.id=a.customer_id JOIN asset_types t ON t.id=a.type_id ORDER BY c.name,a.name LIMIT 1000');
            Response::json(['success'=>true,'data'=>['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC)]]);
        }
        $stmt = $pdo->prepare('SELECT a.id,a.customer_id,c.code customer_code,c.name customer_name,a.name,a.hostname,a.management_ip,t.code asset_type,a.status FROM assets a JOIN customers c ON c.id=a.customer_id JOIN asset_types t ON t.id=a.type_id JOIN customer_members cm ON cm.customer_id=a.customer_id WHERE cm.user_id=:user_id AND a.status="active" ORDER BY c.name,a.name LIMIT 1000');
        $stmt->execute(['user_id'=>(int)$_SESSION['user_id']]);
        Response::json(['success'=>true,'data'=>['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC)]]);
    }
}