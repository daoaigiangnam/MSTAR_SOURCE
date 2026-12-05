<?php
declare(strict_types=1);
namespace MTechcare\SecureAccess\Services;
use MTechcare\SecureAccess\Core\Database;
use PDO;
final class LoginRateLimiter
{
    public function __construct(private int $maxAttempts = 5, private int $windowSeconds = 900, private int $lockSeconds = 900) {}
    public function blocked(string $username, string $ip): bool {
        $pdo = Database::connection();
        foreach ($this->keys($username, $ip) as $key) {
            $stmt = $pdo->prepare('SELECT blocked_until FROM auth_rate_limits WHERE scope_key = :key');
            $stmt->execute(['key' => $key]);
            $until = $stmt->fetchColumn();
            if (is_string($until) && strtotime($until . ' UTC') > time()) return true;
        }
        return false;
    }
    public function recordFailure(string $username, string $ip): void {
        $pdo = Database::connection();
        foreach ($this->keys($username, $ip) as $key) {
            $pdo->prepare('INSERT IGNORE INTO auth_rate_limits (scope_key, attempts, window_started_at) VALUES (:key, 0, UTC_TIMESTAMP())')->execute(['key' => $key]);
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('SELECT attempts, window_started_at FROM auth_rate_limits WHERE scope_key = :key FOR UPDATE');
                $stmt->execute(['key' => $key]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $started = strtotime((string) $row['window_started_at'] . ' UTC');
                if ($started === false || time() - $started >= $this->windowSeconds) {
                    $pdo->prepare('UPDATE auth_rate_limits SET attempts = 1, window_started_at = UTC_TIMESTAMP(), blocked_until = NULL WHERE scope_key = :key')->execute(['key' => $key]);
                } else {
                    $attempts = (int) $row['attempts'] + 1;
                    $blocked = $attempts >= $this->maxAttempts ? gmdate('Y-m-d H:i:s', time() + $this->lockSeconds) : null;
                    $pdo->prepare('UPDATE auth_rate_limits SET attempts = :attempts, blocked_until = :blocked WHERE scope_key = :key')->execute(['attempts' => $attempts, 'blocked' => $blocked, 'key' => $key]);
                }
                $pdo->commit();
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                throw $e;
            }
        }
        $pdo->exec('DELETE FROM auth_rate_limits WHERE updated_at < UTC_TIMESTAMP() - INTERVAL 1 DAY LIMIT 500');
    }
    public function clear(string $username, string $ip): void {
        $stmt = Database::connection()->prepare('DELETE FROM auth_rate_limits WHERE scope_key = :key');
        $keys = $this->keys($username, $ip);
        $stmt->execute(['key' => $keys[0]]);
    }
    private function keys(string $username, string $ip): array {
        $normalized = strtolower(trim($username));
        return [
            hash('sha256', 'account-ip|' . $normalized . '|' . $ip),
            hash('sha256', 'ip|' . $ip),
        ];
    }
}
