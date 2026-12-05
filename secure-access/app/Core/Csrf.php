<?php
declare(strict_types=1);
namespace MTechcare\SecureAccess\Core;
final class Csrf {
    public static function token(): string {
        if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        return (string) $_SESSION['_csrf'];
    }
    public static function verify(?string $candidate): bool {
        $known = $_SESSION['_csrf'] ?? null;
        return is_string($known) && is_string($candidate) && hash_equals($known, $candidate);
    }
}