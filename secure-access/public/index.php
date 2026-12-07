<?php
declare(strict_types=1);

use MTechcare\SecureAccess\Core\Config;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Core\Router;
use MTechcare\SecureAccess\Core\SecurityHeaders;
use MTechcare\SecureAccess\Core\SecureCookiePolicy;

require dirname(__DIR__) . '/vendor/autoload.php';

date_default_timezone_set((string) Config::get('APP_TIMEZONE', 'UTC'));
SecurityHeaders::send();

$isHttps = SecureCookiePolicy::shouldUseSecureCookie(
    $_SERVER,
    (string) Config::get('APP_URL', 'http://localhost:8080'),
    Config::bool('FORCE_SECURE_COOKIES', false)
);
session_name((string) Config::get('SESSION_NAME', 'msa_session'));
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Strict',
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_start();

$now = time();
if (!empty($_SESSION['pending_user_id'])) {
    $pendingAt = (int) ($_SESSION['pending_auth_at'] ?? 0);
    if ($pendingAt === 0 || ($now - $pendingAt) > 300) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}

$idleTimeout = (int) Config::get('SESSION_IDLE_TIMEOUT', 900);
$absoluteTimeout = (int) Config::get('SESSION_ABSOLUTE_TIMEOUT', 28800);
if (isset($_SESSION['user_id'])) {
    $last = (int) ($_SESSION['last_activity'] ?? $now);
    $created = (int) ($_SESSION['authenticated_at'] ?? $now);
    if (($now - $last) > $idleTimeout || ($now - $created) > $absoluteTimeout) {
        $_SESSION = [];
        session_regenerate_id(true);
    } else {
        $_SESSION['last_activity'] = $now;
    }
}

try {
    $router = new Router();
    $registerRoutes = require dirname(__DIR__) . '/routes/api.php';
    $registerRoutes($router);
    $router->dispatch(new Request());
} catch (Throwable $exception) {
    error_log('Unhandled application error: ' . $exception->getMessage());
    Response::json(['success' => false, 'error' => ['code' => 'INTERNAL_ERROR', 'message' => 'An unexpected error occurred.']], 500);
}