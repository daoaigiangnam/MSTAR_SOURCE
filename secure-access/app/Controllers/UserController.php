<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Controllers;

use MTechcare\SecureAccess\Core\Csrf;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AccessControl;
use MTechcare\SecureAccess\Services\AuditLogger;
use PDO;
use Throwable;

final class UserController
{
    public function index(): never
    {
        AccessControl::requirePermission('users.read');
        $stmt = Database::connection()->query(
            "SELECT u.id, u.username, u.email, u.full_name, u.status, u.is_admin,
                    u.last_login_at, u.created_at,
                    COALESCE(GROUP_CONCAT(r.code ORDER BY r.code SEPARATOR ','), '') AS role_codes
             FROM users u
             LEFT JOIN user_roles ur ON ur.user_id = u.id
             LEFT JOIN roles r ON r.id = ur.role_id
             GROUP BY u.id
             ORDER BY u.full_name
             LIMIT 500"
        );
        Response::json(['success' => true, 'data' => ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC)]]);
    }

    public function create(Request $request): never
    {
        Csrf::enforce($request);
        $actorId = AccessControl::requirePermission('users.manage');
        $input = $request->input();
        $username = trim((string) ($input['username'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $fullName = trim((string) ($input['full_name'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $roleCodes = $input['roles'] ?? [];

        if ($username === '' || strlen($username) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 ||
            $fullName === '' || strlen($fullName) > 190 ||
            strlen($password) < 14 || strlen($password) > 1024 ||
            !is_array($roleCodes) || count($roleCodes) > 10) {
            Response::json(['success' => false, 'error' => [
                'code' => 'VALIDATION_ERROR',
                'message' => 'Provide valid username, email, full name, a password of at least 14 characters, and up to 10 role codes.',
            ]], 422);
        }

        $roleCodes = array_values(array_unique(array_filter(
            array_map(static fn ($v): string => strtoupper(trim((string) $v)), $roleCodes),
            static fn (string $v): bool => $v !== ''
        )));
        if (in_array('SUPER_ADMIN', $roleCodes, true) && !AccessControl::isSuperAdmin($actorId)) {
            Response::json(['success' => false, 'error' => [
                'code' => 'FORBIDDEN',
                'message' => 'Only a SUPER_ADMIN can grant the SUPER_ADMIN role.',
            ]], 403);
        }

        $pdo = Database::connection();
        try {
            $pdo->beginTransaction();
            $insert = $pdo->prepare(
                "INSERT INTO users (username, email, full_name, password_hash, status)
                 VALUES (:username, :email, :full_name, :password_hash, 'active')"
            );
            $insert->execute([
                'username' => $username,
                'email' => $email,
                'full_name' => $fullName,
                'password_hash' => password_hash($password, PASSWORD_ARGON2ID),
            ]);
            $userId = (int) $pdo->lastInsertId();

            foreach ($roleCodes as $code) {
                $role = $pdo->prepare('SELECT id FROM roles WHERE code = :code LIMIT 1');
                $role->execute(['code' => $code]);
                $roleId = $role->fetchColumn();
                if (!$roleId) {
                    throw new \InvalidArgumentException('Unknown role code: ' . $code);
                }
                $assign = $pdo->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)');
                $assign->execute(['user_id' => $userId, 'role_id' => (int) $roleId]);
            }
            $pdo->commit();
            (new AuditLogger())->record($actorId, 'users.created', 'success', $request->ip(), (string) $userId);
            Response::json(['success' => true, 'data' => ['id' => $userId]], 201);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e instanceof \PDOException && $e->getCode() === '23000') {
                Response::json(['success' => false, 'error' => [
                    'code' => 'USER_CONFLICT',
                    'message' => 'Username or email already exists.',
                ]], 409);
            }
            if ($e instanceof \InvalidArgumentException) {
                Response::json(['success' => false, 'error' => [
                    'code' => 'INVALID_ROLE',
                    'message' => 'One or more role codes are invalid.',
                ]], 422);
            }
            error_log('User creation failed: ' . $e->getMessage());
            Response::json(['success' => false, 'error' => [
                'code' => 'SERVICE_UNAVAILABLE',
                'message' => 'Unable to create user.',
            ]], 503);
        }
    }

    public function updateStatus(Request $request, array $params): never
    {
        Csrf::enforce($request);
        $actorId = AccessControl::requirePermission('users.manage');
        $targetId = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($request->input()['status'] ?? '');
        if (!$targetId || !in_array($status, ['active', 'locked', 'disabled'], true)) {
            Response::json(['success' => false, 'error' => [
                'code' => 'VALIDATION_ERROR',
                'message' => 'A valid user ID and status are required.',
            ]], 422);
        }
        if ((int) $targetId === $actorId && $status !== 'active') {
            Response::json(['success' => false, 'error' => [
                'code' => 'SELF_LOCKOUT_BLOCKED',
                'message' => 'You cannot disable or lock your own account.',
            ]], 409);
        }

        $pdo = Database::connection();
        $check = $pdo->prepare('SELECT id FROM users WHERE id = :id LIMIT 1');
        $check->execute(['id' => $targetId]);
        if (!$check->fetchColumn()) {
            Response::notFound();
        }

        if ($status !== 'active' && AccessControl::isSuperAdmin((int) $targetId)) {
            $count = $pdo->query(
                "SELECT COUNT(*) FROM users u
                 INNER JOIN user_roles ur ON ur.user_id = u.id
                 INNER JOIN roles r ON r.id = ur.role_id
                 WHERE u.status = 'active' AND r.code = 'SUPER_ADMIN'"
            )->fetchColumn();
            if ((int) $count <= 1) {
                Response::json(['success' => false, 'error' => [
                    'code' => 'LAST_SUPER_ADMIN',
                    'message' => 'The last active SUPER_ADMIN cannot be disabled or locked.',
                ]], 409);
            }
        }

        $update = $pdo->prepare('UPDATE users SET status = :status WHERE id = :id');
        $update->execute(['status' => $status, 'id' => $targetId]);
        if ($status !== 'active') {
            $pdo->prepare("UPDATE mfa_devices SET status = 'revoked' WHERE user_id = :id AND status = 'active'")
                ->execute(['id' => $targetId]);
            $pdo->prepare(
                "UPDATE access_sessions SET status = 'revoked', ended_at = UTC_TIMESTAMP(6)
                 WHERE user_id = :id AND status IN ('requested','authorized','launching','active','terminating')"
            )->execute(['id' => $targetId]);
        }

        (new AuditLogger())->record($actorId, 'users.status_changed.' . $status, 'success', $request->ip(), (string) $targetId);
        Response::json(['success' => true, 'data' => ['id' => (int) $targetId, 'status' => $status]]);
    }

    public function assignRoles(Request $request, array $params): never
    {
        Csrf::enforce($request);
        $actorId = AccessControl::requirePermission('users.manage');
        $targetId = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
        $roleCodes = $request->input()['roles'] ?? null;
        if (!$targetId || !is_array($roleCodes) || count($roleCodes) > 10) {
            Response::json(['success' => false, 'error' => [
                'code' => 'VALIDATION_ERROR',
                'message' => 'A valid user ID and roles array are required.',
            ]], 422);
        }
        $roleCodes = array_values(array_unique(array_map(
            static fn ($v): string => strtoupper(trim((string) $v)),
            $roleCodes
        )));
        if (in_array('SUPER_ADMIN', $roleCodes, true) && !AccessControl::isSuperAdmin($actorId)) {
            Response::json(['success' => false, 'error' => [
                'code' => 'FORBIDDEN',
                'message' => 'Only a SUPER_ADMIN can grant the SUPER_ADMIN role.',
            ]], 403);
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $exists = $pdo->prepare('SELECT id FROM users WHERE id = :id FOR UPDATE');
            $exists->execute(['id' => $targetId]);
            if (!$exists->fetchColumn()) {
                $pdo->rollBack();
                Response::notFound();
            }
            $targetIsSuperAdmin = AccessControl::isSuperAdmin((int) $targetId);
            if ($targetIsSuperAdmin && !in_array('SUPER_ADMIN', $roleCodes, true)) {
                $activeAdmins = $pdo->query(
                    "SELECT COUNT(*) FROM users u
                     INNER JOIN user_roles ur ON ur.user_id = u.id
                     INNER JOIN roles r ON r.id = ur.role_id
                     WHERE u.status = 'active' AND r.code = 'SUPER_ADMIN'"
                )->fetchColumn();
                $targetStatus = $pdo->prepare('SELECT status FROM users WHERE id = :id');
                $targetStatus->execute(['id' => $targetId]);
                if ((string) $targetStatus->fetchColumn() === 'active' && (int) $activeAdmins <= 1) {
                    throw new \DomainException('Cannot remove the last active SUPER_ADMIN role.');
                }
            }
            $resolved = [];
            foreach ($roleCodes as $code) {
                $role = $pdo->prepare('SELECT id FROM roles WHERE code = :code');
                $role->execute(['code' => $code]);
                $id = $role->fetchColumn();
                if (!$id) {
                    throw new \InvalidArgumentException('Unknown role');
                }
                $resolved[] = (int) $id;
            }
            $pdo->prepare('DELETE FROM user_roles WHERE user_id = :id')->execute(['id' => $targetId]);
            $insert = $pdo->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)');
            foreach ($resolved as $roleId) {
                $insert->execute(['user_id' => $targetId, 'role_id' => $roleId]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e instanceof \InvalidArgumentException) {
                Response::json(['success' => false, 'error' => [
                    'code' => 'INVALID_ROLE',
                    'message' => 'One or more role codes are invalid.',
                ]], 422);
            }
            if ($e instanceof \DomainException) {
                Response::json(['success' => false, 'error' => [
                    'code' => 'LAST_SUPER_ADMIN',
                    'message' => 'The last active SUPER_ADMIN role cannot be removed.',
                ]], 409);
            }
            error_log('Role assignment failed: ' . $e->getMessage());
            Response::json(['success' => false, 'error' => [
                'code' => 'SERVICE_UNAVAILABLE',
                'message' => 'Unable to update user roles.',
            ]], 503);
        }

        (new AuditLogger())->record($actorId, 'users.roles_changed', 'success', $request->ip(), (string) $targetId);
        Response::json(['success' => true, 'data' => ['id' => (int) $targetId, 'roles' => $roleCodes]]);
    }
}
