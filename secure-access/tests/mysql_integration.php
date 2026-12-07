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
require dirname(__DIR__).'/app/Services/ApiRateLimiter.php';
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
$assert(count($files)>=13,'All thirteen ordered migrations are available and applied');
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
$nonceTable=$pdo->query("SHOW TABLES LIKE 'gateway_request_nonces'")->fetchColumn();
$assert($nonceTable==='gateway_request_nonces','Gateway signed-request replay nonce table exists after migration 010');
$terminatePermission=$pdo->query("SELECT 1 FROM permissions WHERE code='access.terminate'")->fetchColumn();
$assert((bool)$terminatePermission,'Administrator session termination permission is seeded by migration 011');
$heartbeatIndex=$pdo->query("SHOW INDEX FROM access_sessions WHERE Key_name='idx_access_sessions_gateway_heartbeat'")->fetch();
$assert((bool)$heartbeatIndex,'Gateway heartbeat state index exists after migration 011');
$auditPermission=$pdo->query("SELECT 1 FROM permissions WHERE code='audit.read'")->fetchColumn();
$assert((bool)$auditPermission,'Tenant-scoped audit permission is seeded by migration 012');
$auditIndex=$pdo->query("SHOW INDEX FROM audit_logs WHERE Key_name='idx_audit_customer_created_id'")->fetch();
$assert((bool)$auditIndex,'Audit monitoring tenant/date index exists after migration 012');
$ticketTable=$pdo->query("SHOW TABLES LIKE 'gateway_launch_tickets'")->fetchColumn();
$assert($ticketTable==='gateway_launch_tickets','One-time Gateway launch ticket table exists after migration 009');
$rateLimitTable=$pdo->query("SHOW TABLES LIKE 'api_rate_limits'")->fetchColumn();
$assert($rateLimitTable==='api_rate_limits','Persistent API rate-limit table exists after migration 013');
$limiter=new \\MTechcare\\SecureAccess\\Services\\ApiRateLimiter();
$rateIdentity='integration:'.bin2hex(random_bytes(8));
$firstRate=$limiter->consume('integration.api.rate',$rateIdentity,2,60);
$secondRate=$limiter->consume('integration.api.rate',$rateIdentity,2,60);
$thirdRate=$limiter->consume('integration.api.rate',$rateIdentity,2,60);
$assert($firstRate['allowed']&&$secondRate['allowed'],'API rate limiter permits requests within configured window');
$assert(!$thirdRate['allowed']&&$thirdRate['retry_after']>0,'API rate limiter blocks requests exceeding configured window');
$rateKey=hash('sha256','integration.api.rate|'.$rateIdentity);
$pdo->prepare('DELETE FROM api_rate_limits WHERE scope_key=:key')->execute(['key'=>$rateKey]);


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
    $member=$pdo->prepare('INSERT INTO customer_members(customer_id,user_id) VALUES(:customer,:user)');
    $member->execute(['customer'=>$customerA,'user'=>$userId]);
    $auditInsert=$pdo->prepare("INSERT INTO audit_logs(user_id,customer_id,action,resource_type,resource_id,result,correlation_id) VALUES(:user,:customer,:action,'integration_test',:resource,'success',:correlation)");
    $auditInsert->execute(['user'=>$otherUserId,'customer'=>$customerA,'action'=>'integration.tenant-a','resource'=>'A-'.$suffix,'correlation'=>sprintf('%08x-%04x-4%03x-8%03x-%012x',random_int(0,0xffffffff),random_int(0,0xffff),random_int(0,0xfff),random_int(0,0xfff),random_int(0,0xffffffffffff))]);
    $auditInsert->execute(['user'=>$otherUserId,'customer'=>$customerB,'action'=>'integration.tenant-b','resource'=>'B-'.$suffix,'correlation'=>sprintf('%08x-%04x-4%03x-8%03x-%012x',random_int(0,0xffffffff),random_int(0,0xffff),random_int(0,0xfff),random_int(0,0xfff),random_int(0,0xffffffffffff))]);
    $auditScope=$pdo->prepare("SELECT al.customer_id FROM audit_logs al WHERE al.resource_type='integration_test' AND (al.user_id=:viewer OR EXISTS (SELECT 1 FROM customer_members cm WHERE cm.customer_id=al.customer_id AND cm.user_id=:member))");
    $auditScope->execute(['viewer'=>$userId,'member'=>$userId]);
    $visibleAuditCustomers=array_map('intval',$auditScope->fetchAll(PDO::FETCH_COLUMN));
    $assert(count($visibleAuditCustomers)===1&&$visibleAuditCustomers[0]===$customerA,'Audit query scope exposes assigned tenant events and excludes other tenants');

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

    $sessionId=sprintf('%08x-%04x-4%03x-8%03x-%012x',random_int(0,0xffffffff),random_int(0,0xffff),random_int(0,0xfff),random_int(0,0xfff),random_int(0,0xffffffffffff));
    $session=$pdo->prepare("INSERT INTO access_sessions(id,user_id,customer_id,asset_id,protocol,credential_id,requested_reason,status,expires_at) VALUES(:id,:user,:customer,:asset,'ssh',:credential,'Integration test','authorized',DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 5 MINUTE))");
    $session->execute(['id'=>$sessionId,'user'=>$userId,'customer'=>$customerA,'asset'=>$assetA,'credential'=>$credentialId]);
    $rawTicket=rtrim(strtr(base64_encode(random_bytes(32)),'+/','-_'),'=');
    $ticketHash=hash('sha256',$rawTicket,true);
    $ticketInsert=$pdo->prepare("INSERT INTO gateway_launch_tickets(access_session_id,ticket_hash,expires_at) VALUES(:session,:hash,DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 30 SECOND))");
    $ticketInsert->execute(['session'=>$sessionId,'hash'=>$ticketHash]);
    $ticketLookup=$pdo->prepare("SELECT ticket_hash FROM gateway_launch_tickets WHERE access_session_id=:session");
    $ticketLookup->execute(['session'=>$sessionId]);$storedHash=$ticketLookup->fetchColumn();
    $assert(is_string($storedHash)&&hash_equals($ticketHash,$storedHash),'Gateway launch ticket persists only its SHA-256 hash');
    $assert(is_string($storedHash)&&strlen($storedHash)===32,'Gateway ticket storage contains only a 32-byte digest, not the bearer token');
    $consumeTicket=$pdo->prepare("UPDATE gateway_launch_tickets SET consumed_at=UTC_TIMESTAMP(6) WHERE ticket_hash=:hash AND consumed_at IS NULL AND revoked_at IS NULL AND expires_at>UTC_TIMESTAMP(6)");
    $consumeTicket->execute(['hash'=>$ticketHash]);
    $assert($consumeTicket->rowCount()===1,'Gateway launch ticket can be atomically consumed once');
    $consumeTicket->execute(['hash'=>$ticketHash]);
    $assert($consumeTicket->rowCount()===0,'Gateway launch ticket rejects replay after first consumption');

    $expiredToken=rtrim(strtr(base64_encode(random_bytes(32)),'+/','-_'),'=');
    $expiredHash=hash('sha256',$expiredToken,true);
    $expiredInsert=$pdo->prepare("INSERT INTO gateway_launch_tickets(access_session_id,ticket_hash,expires_at) VALUES(:session,:hash,DATE_SUB(UTC_TIMESTAMP(6),INTERVAL 1 MINUTE))");
    $expiredInsert->execute(['session'=>$sessionId,'hash'=>$expiredHash]);
    $consumeTicket->execute(['hash'=>$expiredHash]);
    $assert($consumeTicket->rowCount()===0,'Expired Gateway launch ticket cannot be consumed');

    $nonce=random_bytes(32);
    $nonceInsert=$pdo->prepare("INSERT INTO gateway_request_nonces(nonce,expires_at) VALUES(:nonce,DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 5 MINUTE))");
    $nonceInsert->execute(['nonce'=>$nonce]);
    $nonceReplayRejected=false;
    try{$nonceInsert->execute(['nonce'=>$nonce]);}catch(PDOException $e){$nonceReplayRejected=true;}
    $assert($nonceReplayRejected,'Gateway signed-request nonce rejects replay through unique primary key');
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
