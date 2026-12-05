<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Services;

use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Response;
use PDO;

final class AccessControl
{
    public static function requireAuthenticated(): int
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId < 1 || empty($_SESSION['mfa_verified_at'])) {
            Response::json(['success' => false, 'error' => [
                'code' => 'UNAUTHORIZED',
                'message' => 'Authentication and MFA are required.',
            ]], 401);
        }

        $stmt = Database::connection()->prepare(
            "SELECT id FROM users WHERE id = :id AND status = 'active' LIMIT 1"
        );
        $stmt->execute(['id' => $userId]);
        if (!$stmt->fetchColumn()) {
            $_SESSION = [];
            Response::json(['success' => false, 'error' => [
                'code' => 'ACCOUNT_UNAVAILABLE',
                'message' => 'The account is unavailable.',
            ]], 401);
        }

        return $userId;
    }

    public static function requirePermission(string $permission): int
    {
        $userId = self::requireAuthenticated();
        $pdo = Database::connection();

        $stmt = $pdo->prepare(
            "SELECT u.is_admin
             FROM users u
             WHERE u.id = :id AND u.status = 'active'
             LIMIT 1"
        );
        $stmt->execute(['id' => $userId]);
        if ((bool) $stmt->fetchColumn()) {
            return $userId;
        }

        $grant = $pdo->prepare(
            'SELECT 1
             FROM user_roles ur
             INNER JOIN role_permissions rp ON rp.role_id = ur.role_id
             INNER JOIN permissions p ON p.id = rp.permission_id
             WHERE ur.user_id = :user_id AND p.code = :permission
             LIMIT 1'
        );
        $grant->execute(['user_id' => $userId, 'permission' => $permission]);
        if (!$grant->fetchColumn()) {
            Response::json(['success' => false, 'error' => [
                'code' => 'FORBIDDEN',
                'message' => 'You do not have permission to perform this action.',
            ]], 403);
        }

        return $userId;
    }

    public static function isSuperAdmin(int $userId): bool
    {
        $stmt = Database::connection()->prepare(
            "SELECT 1
             FROM users u
             LEFT JOIN user_roles ur ON ur.user_id = u.id
             LEFT JOIN roles r ON r.id = ur.role_id AND r.code = 'SUPER_ADMIN'
             WHERE u.id = :user_id AND (u.is_admin = TRUE OR r.id IS NOT NULL)
             LIMIT 1"
        );
        $stmt->execute(['user_id' => $userId]);
        return (bool) $stmt->fetchColumn();
    }
}
