<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AccessControl;
use PDO;

final class AssetController
{
    public function index(): never
    {
        $uid=AccessControl::requirePermission('assets.read');$pdo=Database::connection();
        $sql="SELECT a.id,a.customer_id,c.code customer_code,c.name customer_name,a.branch_id,b.name branch_name,a.name,a.hostname,a.management_ip,t.code asset_type,a.status
              FROM assets a INNER JOIN customers c ON c.id=a.customer_id INNER JOIN asset_types t ON t.id=a.type_id
              LEFT JOIN customer_branches b ON b.id=a.branch_id AND b.customer_id=a.customer_id";
        if(AccessControl::isPlatformAdmin($uid))$s=$pdo->query($sql." ORDER BY c.name,a.name LIMIT 1000");
        else{$s=$pdo->prepare($sql." INNER JOIN customer_members cm ON cm.customer_id=a.customer_id WHERE cm.user_id=:uid AND c.status='active' AND a.status='active' ORDER BY c.name,a.name LIMIT 1000");$s->execute(['uid'=>$uid]);}
        Response::json(['success'=>true,'data'=>['items'=>$s->fetchAll(PDO::FETCH_ASSOC)]]);
    }
}
