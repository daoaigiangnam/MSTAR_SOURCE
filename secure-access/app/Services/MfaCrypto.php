<?php
declare(strict_types=1);
namespace MTechcare\\SecureAccess\\Services;
use MTechcare\\SecureAccess\\Core\\Config;
use RuntimeException;
final class MfaCrypto
{
    private function key(): string {
        $encoded = (string) Config::get('MFA_ENCRYPTION_KEY', '');
        $key = base64_decode($encoded, true);
        if ($key === false || strlen($key) !== 32) throw new RuntimeException('MFA_ENCRYPTION_KEY must be a base64-encoded 32-byte key.');
        return $key;
    }
    public function encrypt(string $plaintext): string {
        $nonce = random_bytes(12); $tag = '';
        $cipher = openssl_encrypt($plaintext, 'aes-256-gcm', $this->key(), OPENSSL_RAW_DATA, $nonce, $tag, 'mtechcare-mfa-v1');
        if ($cipher === false) throw new RuntimeException('Unable to encrypt MFA secret.');
        return base64_encode($nonce . $tag . $cipher);
    }
    public function decrypt(string $payload): string {
        $raw = base64_decode($payload, true);
        if ($raw === false || strlen($raw) < 29) throw new RuntimeException('Invalid encrypted MFA secret.');
        $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $this->key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16), 'mtechcare-mfa-v1');
        if ($plain === false) throw new RuntimeException('MFA secret authentication failed.');
        return $plain;
    }
}
