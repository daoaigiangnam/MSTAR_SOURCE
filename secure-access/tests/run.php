<?php
declare(strict_types=1);

$tests = 0;
$failures = [];

$assert = static function (bool $condition, string $name) use (&$tests, &$failures): void {
    $tests++;
    if (!$condition) {
        $failures[] = $name;
    }
};

require dirname(__DIR__) . '/app/Core/Config.php';

use MTechcare\SecureAccess\Core\Config;

$assert(Config::get('NOT_SET_KEY', 'fallback') === 'fallback', 'Config returns fallback');
$_ENV['TEST_CONFIG_VALUE'] = 'configured';
$assert(Config::get('TEST_CONFIG_VALUE') === 'configured', 'Config reads environment');

fwrite(STDOUT, sprintf("Tests: %d, Failures: %d\n", $tests, count($failures)));
foreach ($failures as $failure) {
    fwrite(STDERR, "FAIL: {$failure}\n");
}
exit($failures === [] ? 0 : 1);
