<?php
declare(strict_types=1);

use MTechcare\SecureAccess\Controllers\AssetController;
use MTechcare\SecureAccess\Controllers\AccessSessionController;
use MTechcare\SecureAccess\Controllers\AuthController;
use MTechcare\SecureAccess\Controllers\CustomerController;
use MTechcare\SecureAccess\Controllers\CsrfController;
use MTechcare\SecureAccess\Controllers\CredentialController;
use MTechcare\SecureAccess\Controllers\HealthController;
use MTechcare\SecureAccess\Controllers\MfaController;
use MTechcare\SecureAccess\Controllers\UserController;
use MTechcare\SecureAccess\Core\Router;

return static function (Router $router): void {
    $health=new HealthController();$auth=new AuthController();$mfa=new MfaController();$csrf=new CsrfController();
    $customers=new CustomerController();$assets=new AssetController();$users=new UserController();$credentials=new CredentialController();$accessSessions=new AccessSessionController();$gateway=new GatewayController();
    $router->get('/api/v1/health',$health);
    $router->get('/api/v1/auth/csrf',[$csrf,'token']);
    $router->post('/api/v1/auth/login',[$auth,'login']);$router->post('/api/v1/auth/logout',[$auth,'logout']);
    $router->post('/api/v1/auth/mfa/enroll',[$mfa,'enroll']);$router->post('/api/v1/auth/mfa/confirm',[$mfa,'confirm']);$router->post('/api/v1/auth/mfa/verify',[$mfa,'verify']);
    $router->get('/api/v1/users',[$users,'index']);$router->post('/api/v1/users',[$users,'create']);
    $router->post('/api/v1/users/{id}/status',[$users,'updateStatus']);$router->post('/api/v1/users/{id}/roles',[$users,'assignRoles']);
    $router->get('/api/v1/customers',[$customers,'index']);$router->post('/api/v1/customers',[$customers,'create']);
    $router->post('/api/v1/customers/{id}',[$customers,'update']);
    $router->get('/api/v1/customers/{id}/branches',[$customers,'branches']);$router->post('/api/v1/customers/{id}/branches',[$customers,'createBranch']);
    $router->get('/api/v1/customers/{id}/members',[$customers,'members']);$router->post('/api/v1/customers/{id}/members',[$customers,'assignMember']);
    $router->post('/api/v1/customers/{id}/members/{user_id}/remove',[$customers,'removeMember']);
    $router->get('/api/v1/assets',[$assets,'index']);
    $router->get('/api/v1/asset-types',[$assets,'types']);
    $router->post('/api/v1/assets',[$assets,'create']);
    $router->get('/api/v1/assets/{id}',[$assets,'show']);
    $router->post('/api/v1/assets/{id}',[$assets,'update']);
    $router->post('/api/v1/assets/{id}/endpoints',[$assets,'addEndpoint']);
    $router->post('/api/v1/assets/{id}/endpoints/{endpoint_id}/remove',[$assets,'removeEndpoint']);
    $router->get('/api/v1/credentials',[$credentials,'index']);
    $router->post('/api/v1/credentials',[$credentials,'create']);
    $router->get('/api/v1/credentials/{id}',[$credentials,'show']);
    $router->post('/api/v1/credentials/{id}/rotate',[$credentials,'rotate']);
    $router->post('/api/v1/credentials/{id}/revoke',[$credentials,'revoke']);
    $router->post('/api/v1/credentials/{id}/grants',[$credentials,'grant']);
    $router->get('/api/v1/access-requests',[$accessSessions,'index']);
    $router->post('/api/v1/access-requests',[$accessSessions,'request']);
    $router->post('/api/v1/access-requests/{id}/approve',[$accessSessions,'approve']);
    $router->post('/api/v1/access-requests/{id}/launch-ticket',[$accessSessions,'launchTicket']);
    $router->post('/api/v1/internal/gateway/redeem',[$gateway,'redeem']);
    $router->post('/api/v1/access-requests/{id}/deny',[$accessSessions,'deny']);
    $router->post('/api/v1/access-requests/{id}/cancel',[$accessSessions,'cancel']);
};
