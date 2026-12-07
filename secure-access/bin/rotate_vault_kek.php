<?php
declare(strict_types=1);

use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Services\VaultCrypto;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit(1);
}

require dirname(__DIR__) . '/vendor/autoload.php';

$apply = in_array('--apply', $argv, true);
$batchSize = 100;
$pdo = Database::connection();
$vault = new VaultCrypto();
$activeVersion = (string) (getenv('VAULT_KEK_VERSION') ?: 'vault-kek-v1');
$lastId = 0;
$scanned = 0;
$rewrapped = 0;
$failed = 0;

fwrite(STDOUT, 'Vault KEK rotation mode: ' . ($apply ? 'APPLY' : 'DRY-RUN') . ' | target_version=' . $activeVersion . PHP_EOL);

do {
    $select = $pdo->prepare(
        'SELECT id, customer_id, asset_id, credential_type, secret_version, secret_ciphertext, secret_nonce, secret_tag, wrapped_dek, wrapped_dek_nonce, wrapped_dek_tag, kek_version
         FROM credentials
         WHERE id > :last_id AND kek_version <> :active_version
         ORDER BY id ASC
         LIMIT ' . $batchSize
    );
    $select->execute(['last_id' => $lastId, 'active_version' => $activeVersion]);
    $rows = $select->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $row) {
        $lastId = (int) $row['id'];
        $scanned++;

        try {
            $aad = 'mtechcare-credential:v1:' . (int) $row['customer_id'] . ':' . (int) $row['asset_id'] . ':' . $row['credential_type'] . ':' . (int) $row['secret_version'];
            $wrapped = $vault->rewrap($row);

            if ($apply) {
                $update = $pdo->prepare(
                    'UPDATE credentials
                     SET wrapped_dek = :dek, wrapped_dek_nonce = :nonce, wrapped_dek_tag = :tag, kek_version = :new_version
                     WHERE id = :id AND kek_version = :old_version'
                );
                $update->execute([
                    'dek' => $wrapped['wrapped_dek'],
                    'nonce' => $wrapped['wrapped_dek_nonce'],
                    'tag' => $wrapped['wrapped_dek_tag'],
                    'new_version' => $wrapped['kek_version'],
                    'id' => $lastId,
                    'old_version' => $row['kek_version'],
                ]);
                if ($update->rowCount() === 1) {
                    $rewrapped++;
                }
            } else {
                $rewrapped++;
            }
        } catch (Throwable $e) {
            $failed++;
            fwrite(STDERR, 'Credential id=' . $lastId . ' re-wrap failed: ' . $e->getMessage() . PHP_EOL);
        }
    }
} while (count($rows) === $batchSize);

fwrite(STDOUT, sprintf(
    "Vault KEK rotation finished: scanned=%d %s=%d failed=%d\n",
    $scanned,
    $apply ? 'rewrapped' : 'would_rewrap',
    $rewrapped,
    $failed
));

if ($failed > 0) {
    exit(2);
}

if (!$apply) {
    fwrite(STDOUT, "No database rows were changed. Re-run with --apply after verifying the target and previous KEK files.\n");
}
