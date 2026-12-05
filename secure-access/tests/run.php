<?php
declare(strict_types=1);

$tests = 0;
$failures = [];
$assert = static function (bool $condition, string $name) use (&$tests, &$failures): void {
    $tests++;
    if (!$condition) $failures[] = $name;
};

require dirname(__DIR__) . '/app/Core/Config.php';
require dirname(__DIR__) . '/app/Core/Csrf.php';
require dirname(__DIR__) . '/app/Services/TotpService.php';

$assert(\\MTechcare\\SecureAccess\\Core\\Config::get('NOT_SET_KEY', 'fallback') === 'fallback', 'Config returns fallback');
$_ENV['TEST_CONFIG_VALUE'] = 'configured';
$assert(\\MTechcare\\SecureAccess\\Core\\Config::get('TEST_CONFIG_VALUE') === 'configured', 'Config reads environment');

$_SESSION = [];
$csrf = \\MTechcare\\SecureAccess\\Core\\Csrf::token();
$assert(strlen($csrf) === 64, 'CSRF token is 256-bit hex');
$assert(\\MTechcare\\SecureAccess\\Core\\Csrf::verify($csrf), 'CSRF accepts matching session token');
$assert(!\\MTechcare\\SecureAccess\\Core\\Csrf::verify(str_repeat('0', 64)), 'CSRF rejects mismatched token');

$totp = new \\MTechcare\\SecureAccess\\Services\\TotpService();
$assert($totp->verify('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '287082', 59, 0), 'RFC 6238 SHA1 test vector at 59 seconds');
$assert($totp->verifiedCounter('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '287082', 59, 0) === 1, 'TOTP exposes matching counter for replay protection');
$assert(!$totp->verify('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '000000', 59, 0), 'TOTP rejects invalid code');
$assert($totp->verifiedCounter('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '123456', 59, 0) === null, 'Invalid code has no matching counter');

fwrite(STDOUT, sprintf("Tests: %d, Failures: %d\n", $tests, count($failures)));
foreach ($failures as $failure) fwrite(STDERR, "FAIL: {$failure}\n");
exit($failures === [] ? 0 : 1);
