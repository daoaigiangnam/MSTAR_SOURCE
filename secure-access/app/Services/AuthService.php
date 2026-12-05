<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Services;

use MTechcare\SecureAccess\Core\Database;
use PDO;

final class AuthService
{
    public function authenticate(string $username, string $password): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT id, username, email, full_name, password_hash, status
             FROM users WHERE username = :username OR email = :email LIMIT 1'
        );
        $stmt->execute(['username' => $username, 'email' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_ARGON2ID)) {
            $hash = password_hash($password, PASSWORD_ARGON2ID);
            $update = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
            $update->execute(['hash' => $hash, 'id' => $user['id']]);
        }

        unset($user['password_hash']);
        return $user;
    }
}