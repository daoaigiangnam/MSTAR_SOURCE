<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;

final class CustomerController
{
    public function index(Request $request): never
    {
        if (empty($_SESSION['user_id']) || empty($_SESSION['mfa_verified_at'])) {
            Response::json(['success' => false, 'error' => ['code' => 'UNAUTHORIZED', 'message' => 'Authentication and MFA are required.']], 401);
        }

        // Admin-only bootstrap endpoint. Tenant membership filtering is added with IAM policy migration.
        if (empty($_SESSION['is_admin'])) {
            Response::json(['success' => false, 'error' => ['code' => 'FORBIDDEN', 'message' => 'Administrator permission required.']], 403);
        }

        $stmt = Database::connection()->query(
            "SELECT id, code, name, status, created_at FROM customers ORDER BY name LIMIT 500"
        );
        Response::json(['success' => true, 'data' => ['items' => $stmt->fetchAll()]]);
    }
}