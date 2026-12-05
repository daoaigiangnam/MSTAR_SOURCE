<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Response;
use Throwable;

final class HealthController
{
    public function __invoke(): never
    {
        try {
            Database::connection()->query('SELECT 1');
            Response::json(['success' => true, 'data' => ['status' => 'ok', 'database' => 'ok']]);
        } catch (Throwable) {
            Response::json(['success' => false, 'data' => ['status' => 'degraded', 'database' => 'unavailable']], 503);
        }
    }
}