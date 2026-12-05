<?php
declare(strict_types=1);
use MTechcare\SecureAccess\Controllers\AssetController;
use MTechcare\SecureAccess\Controllers\AuthController;
use MTechcare\SecureAccess\Controllers\CustomerController;
use MTechcare\SecureAccess\Controllers\CsrfController;
use MTechcare\SecureAccess\Controllers\HealthController;
use MTechcare\SecureAccess\Controllers\MfaController;
use MTechcare\SecureAccess\Core\Router;
return static function (Router $router): void {
    $health = new HealthController();
    $auth = new AuthController();
    $mfa = new MfaController();
    $csrf = new CsrfController();
    $customers = new CustomerController();
    $assets = new AssetController();
    $router->get('/api/v1/health', $health);
    $router->get('/api/v1/auth/csrf', [$csrf, 'token']);
    $router->post('/api/v1/auth/login', [$auth, 'login']);
    $router->post('/api/v1/auth/logout', [$auth, 'logout']);
    $router->post('/api/v1/auth/mfa/enroll', [$mfa, 'enroll']);
    $router->post('/api/v1/auth/mfa/confirm', [$mfa, 'confirm']);
    $router->post('/api/v1/auth/mfa/verify', [$mfa, 'verify']);
    $router->get('/api/v1/customers', [$customers, 'index']);
    $router->get('/api/v1/assets', [$assets, 'index']);
};
