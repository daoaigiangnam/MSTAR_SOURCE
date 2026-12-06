<?php
declare(strict_types=1);

$host=getenv('DB_HOST') ?: '127.0.0.1';
$port=getenv('DB_PORT') ?: '3306';
$name=getenv('DB_DATABASE') ?: 'mtechcare_secure_access';
$user=getenv('DB_USERNAME') ?: 'msa_app';
$password=getenv('DB_PASSWORD') ?: '';
require dirname(__DIR__).'/app/Core/Config.php';
require dirname(__DIR__).'/app/Core/Database.php';
require dirname(__DIR__).'/app/Services/AccessControl.php';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$password,[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false,
]);
$tests=0;$failures=[];
$assert=static function(bool $condition,string $label)use(&$tests,&$failures):void{
    $tests++;if(!$condition)$failures[]=$label;
};

// Apply the same ordered SQL migration files used by a fresh installation.
$migrationDir=dirname(__DIR__).'/database/migrations';
$files=glob($migrationDir.'/*.sql') ?: [];
sort($files,SORT_STRING);
foreach($files as $file){
    $sql=(string)file_get_contents($file);
    $sql=preg_replace('/^\\s*--.*$/m','',$sql) ?? $sql;
    foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$sql) ?: [] as $statement){
        $statement=trim($statement);
        if($statement!=='')$pdo->exec($statement);
    }
}
$assert(count($files)>=8,'All eight ordered migrations are available and applied');
$tables=$pdo->query("SHOW TABLES LIKE 'credentials'")->fetchColumn();
$assert($tables==='credentials','Credential table exists after migrations');
$column=$pdo->query("SHOW COLUMNS FROM credentials LIKE 'wrapped_dek'")->fetch();
$assert((bool)$column,'Wrapped DEK column exists');
$sessionReason=$pdo->query("SHOW COLUMNS FROM access_sessions LIKE 'requested_reason'")->fetch();
$assert((bool)$sessionReason,'SSH access request reason column exists after migration 008');
$sessionCredential=$pdo->query("SHOW COLUMNS FROM access_sessions LIKE 'credential_id'")->fetch();
$assert((bool)$sessionCredential,'SSH access credential binding exists after migration 008');
$approvalPermission=$pdo->query("SELECT 1 FROM permissions WHERE code='access.approve'")->fetchColumn();
$assert((bool)$approvalPermission,'SSH access approval permission is seeded');


$suffix=bin2hex(random_bytes(4));
$legacyAdmin=$pdo->prepare("INSERT INTO users(username,email,full_name,password_hash,status,is_admin) VALUES(:u,:e,'Legacy Admin','not-a-login-hash','active',1)");
$legacyAdmin->execute(['u'=>'legacy-'.$suffix,'e'=>'legacy-'.$suffix.'@example.invalid']);
$legacyAdminId=(int)$pdo->lastInsertId();
$assert(\MTechcare\SecureAccess\Services\AccessControl::isPlatformAdmin($legacyAdminId),'Legacy bootstrap administrator retains platform-wide scope');

$pdo->beginTransaction();
try{
    $insertUser=$pdo->prepare("INSERT INTO users(username,email,full_name,password_hash,status,is_admin) VALUES(:u,:e,'Integration Test','not-a-login-hash','active',0)");
    $insertUser->execute(['u'=>'it-'.$suffix,'e'=>'it-'.$suffix.'@example.invalid']);
    $userId=(int)$pdo->lastInsertId();
    $otherUser=$insertUser;
    $otherUser->execute(['u'=>'it-other-'.$suffix,'e'=>'it-other-'.$suffix.'@example.invalid']);
    $otherUserId=(int)$pdo->lastInsertId();
    $customer=$pdo->prepare("INSERT INTO customers(code,name,status) VALUES(:code,:name,'active')");
    $customer->execute(['code'=>'IT-A-'.$suffix,'name'=>'Integration Tenant A']);$customerA=(int)$pdo->lastInsertId();
    $customer->execute(['code'=>'IT-B-'.$suffix,'name'=>'Integration Tenant B']);$customerB=(int)$pdo->lastInsertId();
    $typeId=(int)$pdo->query("SELECT id FROM asset_types WHERE code='SERVER'")->fetchColumn();
    $asset=$pdo->prepare("INSERT INTO assets(customer_id,type_id,name,status) VALUES(:customer,:type,:name,'active')");
    $asset->execute(['customer'=>$customerA,'type'=>$typeId,'name'=>'Tenant A server']);$assetA=(int)$pdo->lastInsertId();
    $asset->execute(['customer'=>$customerB,'type'=>$typeId,'name'=>'Tenant B server']);$assetB=(int)$pdo->lastInsertId();

    $credential=$pdo->prepare("INSERT INTO credentials(customer_id,asset_id,label,credential_type,secret_ciphertext,secret_nonce,secret_tag,wrapped_dek,wrapped_dek_nonce,wrapped_dek_tag,kek_version,created_by) VALUES(:customer,:asset,'Integration credential','password',:cipher,:nonce,:tag,:dek,:dek_nonce,:dek_tag,'vault-kek-v1',:actor)");
    $binary=['cipher'=>random_bytes(24),'nonce'=>random_bytes(12),'tag'=>random_bytes(16),'dek'=>random_bytes(32),'dek_nonce'=>random_bytes(12),'dek_tag'=>random_bytes(16)];
    $credential->execute(['customer'=>$customerA,'asset'=>$assetA,'actor'=>$userId]+$binary);
    $credentialId=(int)$pdo->lastInsertId();
    $assert($credentialId>0,'Credential can be created for its owning customer asset');

    $crossTenantRejected=false;
    try{$credential->execute(['customer'=>$customerA,'asset'=>$assetB,'actor'=>$userId]+$binary);}
    catch(PDOException $e){$crossTenantRejected=true;}
    $assert($crossTenantRejected,'Composite foreign key rejects cross-customer asset assignment');

    $grant=$pdo->prepare("INSERT INTO credential_user_grants(credential_id,customer_id,user_id,can_view_metadata,can_use,can_manage,granted_by) VALUES(:credential,:customer,:user,1,1,0,:actor)");
    $grant->execute(['credential'=>$credentialId,'customer'=>$customerA,'user'=>$userId,'actor'=>$userId]);
    $crossGrantRejected=false;
    try{$grant->execute(['credential'=>$credentialId,'customer'=>$customerB,'user'=>$otherUserId,'actor'=>$userId]);}
    catch(PDOException $e){$crossGrantRejected=true;}
    $assert($crossGrantRejected,'Composite foreign key rejects cross-customer credential grant');

    $grantLookup=$pdo->prepare('SELECT can_use FROM credential_user_grants WHERE credential_id=:credential AND customer_id=:customer AND user_id=:user');
    $grantLookup->execute(['credential'=>$credentialId,'customer'=>$customerA,'user'=>$userId]);
    $assert((bool)$grantLookup->fetchColumn(),'Credential grant persists for the matching customer');
    $pdo->rollBack();
    $cleanup=$pdo->prepare('DELETE FROM users WHERE id=:id');
    $cleanup->execute(['id'=>$legacyAdminId]);
}catch(Throwable $e){
    if($pdo->inTransaction())$pdo->rollBack();
    if(isset($legacyAdminId)){$cleanup=$pdo->prepare('DELETE FROM users WHERE id=:id');$cleanup->execute(['id'=>$legacyAdminId]);}
    fwrite(STDERR,'MySQL integration error: '.$e->getMessage().PHP_EOL);
    exit(1);
}
fwrite(STDOUT,sprintf("MySQL integration tests: %d, Failures: %d\n",$tests,count($failures)));
foreach($failures as $failure)fwrite(STDERR,'FAIL: '.$failure.PHP_EOL);
exit($failures===[]?0:1);
