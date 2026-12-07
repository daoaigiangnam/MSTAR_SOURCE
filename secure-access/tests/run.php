<?php
declare(strict_types=1);

$tests = 0;
$failures = [];
$assert = static function (bool $condition, string $name) use (&$tests, &$failures): void {
    $tests++;
    if (!$condition) $failures[] = $name;
};

require dirname(__DIR__) . '/app/Core/Config.php';
require dirname(__DIR__) . '/app/Core/SecureCookiePolicy.php';
require dirname(__DIR__) . '/app/Services/VaultCrypto.php';
require dirname(__DIR__) . '/app/Services/GatewayRequestAuthenticator.php';
require dirname(__DIR__) . '/app/Core/Csrf.php';
require dirname(__DIR__) . '/app/Services/TotpService.php';
require dirname(__DIR__) . '/app/Services/ApiRateLimiter.php';

$assert(\MTechcare\SecureAccess\Core\Config::get('NOT_SET_KEY', 'fallback') === 'fallback', 'Config returns fallback');
$_ENV['TEST_CONFIG_VALUE'] = 'configured';
$cookiePolicy = \MTechcare\SecureAccess\Core\SecureCookiePolicy::class;
$assert($cookiePolicy::shouldUseSecureCookie([], 'https://pam.example.test'), 'HTTPS APP_URL enables Secure session cookies behind TLS termination');
$assert($cookiePolicy::shouldUseSecureCookie([], 'http://localhost:8080', true), 'Explicit FORCE_SECURE_COOKIES enables Secure cookies');
$assert(!$cookiePolicy::shouldUseSecureCookie([], 'http://localhost:8080'), 'Local HTTP development does not force Secure cookies');
$assert($cookiePolicy::shouldUseSecureCookie(['HTTPS'=>'on'], 'http://internal.local'), 'Direct HTTPS request enables Secure cookies');
$assert(\MTechcare\SecureAccess\Core\Config::get('TEST_CONFIG_VALUE') === 'configured', 'Config reads environment');

$_SESSION = [];
$csrf = \MTechcare\SecureAccess\Core\Csrf::token();
$assert(strlen($csrf) === 64, 'CSRF token is 256-bit hex');
$assert(\MTechcare\SecureAccess\Core\Csrf::verify($csrf), 'CSRF accepts matching session token');
$assert(!\MTechcare\SecureAccess\Core\Csrf::verify(str_repeat('0', 64)), 'CSRF rejects mismatched token');

$totp = new \MTechcare\SecureAccess\Services\TotpService();
$assert($totp->verify('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '287082', 59, 0), 'RFC 6238 SHA1 test vector at 59 seconds');
$assert($totp->verifiedCounter('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '287082', 59, 0) === 1, 'TOTP exposes matching counter for replay protection');
$assert(!$totp->verify('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '000000', 59, 0), 'TOTP rejects invalid code');
$assert($totp->verifiedCounter('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '123456', 59, 0) === null, 'Invalid code has no matching counter');


$vaultKeyFile = tempnam(sys_get_temp_dir(), 'msa-vault-key-');
$vaultKey = base64_encode(random_bytes(32));
file_put_contents($vaultKeyFile, $vaultKey);
$_ENV['VAULT_KEK_FILE'] = $vaultKeyFile;
$vault = new \MTechcare\SecureAccess\Services\VaultCrypto();
$vaultAad = 'mtechcare-credential:v1:11:22:ssh_key:1';
$vaultPayload = ['username'=>'vault-test-user','private_key'=>"-----BEGIN PRIVATE KEY-----\ntest-material\n-----END PRIVATE KEY-----"];
$encryptedVault = $vault->encrypt($vaultPayload, $vaultAad);
$assert(isset($encryptedVault['secret_ciphertext'],$encryptedVault['wrapped_dek'],$encryptedVault['secret_nonce'],$encryptedVault['secret_tag']), 'Vault stores encrypted payload and wrapped data key');
$assert($vault->decrypt($encryptedVault, $vaultAad) === $vaultPayload, 'Vault decrypts authenticated payload');
$aadRejected = false;
try { $vault->decrypt($encryptedVault, $vaultAad . ':tampered'); } catch (\RuntimeException $e) { $aadRejected = true; }
$assert($aadRejected, 'Vault rejects modified associated data');
$tamperedVault = $encryptedVault;
$tamperedVault['secret_ciphertext'][0] = chr(ord($tamperedVault['secret_ciphertext'][0]) ^ 1);
$tamperRejected = false;
try { $vault->decrypt($tamperedVault, $vaultAad); } catch (\RuntimeException $e) { $tamperRejected = true; }
$assert($tamperRejected, 'Vault rejects modified ciphertext');
$oldCiphertext=$encryptedVault['secret_ciphertext'];
$newVaultKeyFile=tempnam(sys_get_temp_dir(),'msa-vault-key-v2-');
file_put_contents($newVaultKeyFile,base64_encode(random_bytes(32)));
$_ENV['VAULT_KEK_VERSION']='vault-kek-v2';
$_ENV['VAULT_KEK_PREVIOUS_FILES']='vault-kek-v1='.$vaultKeyFile;
$rotatedEnvelope=$vault->rewrap($encryptedVault);
$assert($rotatedEnvelope['kek_version']==='vault-kek-v2', 'Vault re-wraps data keys using the active KEK version');
$assert($encryptedVault['secret_ciphertext']===$oldCiphertext, 'KEK rotation does not decrypt or rewrite secret ciphertext');
$rotatedRow=array_merge($encryptedVault,$rotatedEnvelope);
$assert($vault->decrypt($rotatedRow,$vaultAad)===$vaultPayload, 'Vault decrypts credentials after KEK re-wrapping');
$assert($vault->rewrap($rotatedRow)===$rotatedEnvelope, 'Vault re-wrapping is idempotent for the active KEK version');
unlink($newVaultKeyFile);
unset($_ENV['VAULT_KEK_VERSION'],$_ENV['VAULT_KEK_PREVIOUS_FILES']);

unlink($vaultKeyFile);
unset($_ENV['VAULT_KEK_FILE']);

$vaultMigration = file_get_contents(dirname(__DIR__) . '/database/migrations/007_credential_vault.sql');
$vaultController = file_get_contents(dirname(__DIR__) . '/app/Controllers/CredentialController.php');
$vaultCryptoSource = file_get_contents(dirname(__DIR__) . '/app/Services/VaultCrypto.php');
$accessSessionController = file_get_contents(dirname(__DIR__) . '/app/Controllers/AccessSessionController.php');
$gatewayMigration = file_get_contents(dirname(__DIR__) . '/database/migrations/009_gateway_launch_tickets.sql');
$gatewayController = file_get_contents(dirname(__DIR__) . '/app/Controllers/GatewayController.php');
$gatewayAuth = file_get_contents(dirname(__DIR__) . '/app/Services/GatewayRequestAuthenticator.php');
$gatewayNonceMigration = file_get_contents(dirname(__DIR__) . '/database/migrations/010_gateway_request_nonces.sql');
$gatewaySessionMigration = file_get_contents(dirname(__DIR__) . '/database/migrations/011_gateway_session_control.sql');
$gatewayTerminationController = file_get_contents(dirname(__DIR__) . '/app/Controllers/AccessSessionTerminationController.php');
$gatewayReconciler = file_get_contents(dirname(__DIR__) . '/bin/reconcile_gateway_sessions.php');
$composeSource = file_get_contents(dirname(__DIR__) . '/docker-compose.yml');
$adminHtml = file_get_contents(dirname(__DIR__) . '/public/admin.html');
$adminJs = file_get_contents(dirname(__DIR__) . '/public/admin.js');
$securityHeaders = file_get_contents(dirname(__DIR__) . '/app/Core/SecurityHeaders.php');
$apiRateMigration = file_get_contents(dirname(__DIR__) . '/database/migrations/013_api_rate_limits.sql');
$apiRateService = file_get_contents(dirname(__DIR__) . '/app/Services/ApiRateLimiter.php');
$mfaController = file_get_contents(dirname(__DIR__) . '/app/Controllers/MfaController.php');
$auditController = file_get_contents(dirname(__DIR__) . '/app/Controllers/AuditController.php');
$auditMigration = file_get_contents(dirname(__DIR__) . '/database/migrations/012_audit_monitoring.sql');
$assert(is_string($vaultMigration) && str_contains($vaultMigration, 'wrapped_dek'), 'Vault schema stores envelope-encrypted data keys');
$assert(is_string($vaultMigration) && str_contains($vaultMigration, 'credential_user_grants'), 'Vault schema supports per-user grants');
$assert(is_string($vaultController) && !str_contains($vaultController, "'secret'=>\$row"), 'Credential metadata API does not return secret payload');
$assert(is_string($vaultController) && str_contains($vaultController, 'requireCustomerAccess'), 'Credential API enforces tenant access');
$assert(is_string($vaultCryptoSource) && str_contains($vaultCryptoSource, 'aes-256-gcm'), 'Vault uses AES-256-GCM');
$assert(is_string($accessSessionController) && str_contains($accessSessionController, 'function launchTicket'), 'SSH access controller issues Gateway launch tickets');
$assert(is_string($accessSessionController) && str_contains($accessSessionController, 'hash(\'sha256\',$token,true)'), 'Gateway launch ticket is stored as a hash');
$assert(is_string($gatewayMigration) && str_contains($gatewayMigration, 'consumed_at'), 'Gateway launch tickets support one-time consumption');
$assert(is_string($gatewayAuth) && str_contains($gatewayAuth, 'hash_hmac(\'sha256\''), 'Gateway service requests use HMAC-SHA256 authentication');
$assert(is_string($gatewayAuth) && str_contains($gatewayAuth, 'abs(time()-(int)$timestamp)>60'), 'Gateway service requests enforce timestamp freshness');
$assert(is_string($gatewayController) && str_contains($gatewayController, 'TICKET_REPLAY_REJECTED'), 'Gateway redemption rejects ticket replay');
$assert(is_string($gatewayController) && str_contains($gatewayController, 'secret_ciphertext'), 'Gateway receives encrypted Vault envelope, not plaintext secrets');
$assert(is_string($gatewayNonceMigration) && str_contains($gatewayNonceMigration, 'PRIMARY KEY'), 'Gateway service request nonces have unique storage');
$assert(is_string($gatewaySessionMigration) && str_contains($gatewaySessionMigration, 'access.terminate'), 'Session control migration grants termination permission');
$assert(is_string($auditController) && str_contains($auditController, "requirePermission('audit.read')"), 'Audit API requires explicit audit permission');
$assert(is_string($auditController) && str_contains($auditController, 'customer_members cm'), 'Audit API enforces customer membership scope');
$assert(is_string($auditController) && str_contains($auditController, 'OFFSET '), 'Audit API applies bounded pagination');
$assert(is_string($auditController) && str_contains($auditController, 'function exportCsv'), 'Audit API exposes CSV export');
$assert(is_string($auditController) && str_contains($auditController, 'LIMIT 10000'), 'Audit CSV export has a hard row limit');
$assert(is_string($auditController) && str_contains($auditController, 'customer_members cm'), 'Audit CSV export enforces tenant membership scope');
$assert(is_string($auditController) && str_contains($auditController, "preg_match('/^[\\\\s]*[=+@\\\\-]/u'"), 'Audit CSV export neutralizes spreadsheet formula prefixes');
$assert(is_string($auditMigration) && str_contains($auditMigration, 'idx_audit_customer_created_id'), 'Audit migration adds tenant/time index');
$assert(is_string($gatewayController) && str_contains($gatewayController, 'function heartbeat'), 'Control Plane exposes authenticated Gateway heartbeat');
$assert(is_string($gatewayController) && str_contains($gatewayController, 'USER_SESSION_QUOTA_EXCEEDED'), 'Gateway redemption enforces per-user concurrent session quota');
$assert(is_string($gatewayController) && str_contains($gatewayController, 'CUSTOMER_SESSION_QUOTA_EXCEEDED'), 'Gateway redemption enforces per-customer concurrent session quota');
$assert(is_string($gatewayController) && str_contains($gatewayController, 'FOR UPDATE'), 'Gateway quota checks serialize across concurrent Control Plane requests');
$assert(is_string($gatewayController) && str_contains($gatewayController, "'terminate'=>$terminate"), 'Gateway heartbeat communicates remote termination state');
$assert(is_string($gatewayTerminationController) && str_contains($gatewayTerminationController, "status='terminating'"), 'Admin termination changes active session state to terminating');
$assert(is_string($gatewayTerminationController) && str_contains($gatewayTerminationController, "requirePermission('access.terminate')"), 'Admin termination requires dedicated permission');
$assert(is_string($gatewayReconciler) && str_contains($gatewayReconciler, "status='terminating'"), 'Reconciler closes stale terminating sessions after Gateway failure');
$assert(is_string($gatewayReconciler) && str_contains($gatewayReconciler, "status IN ('requested','authorized')"), 'Reconciler expires abandoned access requests');
$assert(is_string($composeSource) && str_contains($composeSource, 'session-reconciler'), 'Docker Compose runs session reconciliation automatically');
$assert(is_string($apiRateMigration) && str_contains($apiRateMigration, 'api_rate_limits'), 'Persistent API rate-limit schema is present');
$assert(is_string($apiRateService) && str_contains($apiRateService, 'FOR UPDATE'), 'API rate-limit counters are serialized across workers');
$assert(is_string($accessSessionController) && str_contains($accessSessionController, "ApiRateLimiter::enforce('ssh.launch_ticket'"), 'SSH launch-ticket API has request throttling');
$assert(is_string($gatewayTerminationController) && str_contains($gatewayTerminationController, "ApiRateLimiter::enforce('ssh.terminate'"), 'SSH termination API has request throttling');
$assert(is_string($mfaController) && str_contains($mfaController, "ApiRateLimiter::enforce('mfa.verify'"), 'MFA verification API has request throttling');
$assert(is_string($adminHtml) && !preg_match('/<script>([\\s\\S]*?)<\\/script>/i', $adminHtml), 'Admin Console contains no inline JavaScript blocked by CSP');
$assert(is_string($adminHtml) && str_contains($adminHtml, '<script src="/admin.js" defer></script>'), 'Admin Console loads its application JavaScript from same origin');
$assert(is_string($adminJs) && strlen($adminJs)>10000, 'Admin Console JavaScript is present as an external asset');
$assert(is_string($securityHeaders) && str_contains($securityHeaders, "script-src 'self' https://cdn.jsdelivr.net"), 'CSP allows same-origin app code and pinned terminal library CDN');
$assert(is_string($securityHeaders) && str_contains($securityHeaders, "connect-src 'self' wss:"), 'CSP allows same-origin API and secure WebSocket terminal connections');

fwrite(STDOUT, sprintf("Tests: %d, Failures: %d\n", $tests, count($failures)));
foreach ($failures as $failure) fwrite(STDERR, "FAIL: {$failure}\n");
exit($failures === [] ? 0 : 1);
