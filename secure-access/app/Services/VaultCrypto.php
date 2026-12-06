<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Services;

use MTechcare\SecureAccess\Core\Config;
use RuntimeException;

final class VaultCrypto
{
    private const CIPHER = 'aes-256-gcm';
    private const KEK_VERSION = 'vault-kek-v1';

    private function kek(): string
    {
        $path=(string)Config::get('VAULT_KEK_FILE','');
        if($path===''||!is_file($path)||!is_readable($path)) throw new RuntimeException('Vault key material is unavailable.');
        $encoded=trim((string)file_get_contents($path));
        $key=base64_decode($encoded,true);
        if(!is_string($key)||strlen($key)!==32) throw new RuntimeException('Vault key material is invalid.');
        return $key;
    }

    public function encrypt(array $secret,string $aad): array
    {
        $json=json_encode($secret,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        $dek=random_bytes(32);$nonce=random_bytes(12);$tag='';
        $ciphertext=openssl_encrypt($json,self::CIPHER,$dek,OPENSSL_RAW_DATA,$nonce,$tag,$aad,16);
        if(!is_string($ciphertext)||strlen($tag)!==16) throw new RuntimeException('Vault encryption failed.');
        $wrapNonce=random_bytes(12);$wrapTag='';
        $wrapped=openssl_encrypt($dek,self::CIPHER,$this->kek(),OPENSSL_RAW_DATA,$wrapNonce,$wrapTag,self::KEK_VERSION,16);
        if(!is_string($wrapped)||strlen($wrapTag)!==16||strlen($wrapped)!==32) throw new RuntimeException('Vault key wrapping failed.');
        return [
            'secret_ciphertext'=>$ciphertext,'secret_nonce'=>$nonce,'secret_tag'=>$tag,
            'wrapped_dek'=>$wrapped,'wrapped_dek_nonce'=>$wrapNonce,'wrapped_dek_tag'=>$wrapTag,
            'kek_version'=>self::KEK_VERSION,
        ];
    }

    public function decrypt(array $row,string $aad): array
    {
        if(($row['kek_version']??'')!==self::KEK_VERSION) throw new RuntimeException('Unsupported vault key version.');
        $dek=openssl_decrypt((string)$row['wrapped_dek'],self::CIPHER,$this->kek(),OPENSSL_RAW_DATA,(string)$row['wrapped_dek_nonce'],(string)$row['wrapped_dek_tag'],self::KEK_VERSION);
        if(!is_string($dek)||strlen($dek)!==32) throw new RuntimeException('Vault data key unwrap failed.');
        $plain=openssl_decrypt((string)$row['secret_ciphertext'],self::CIPHER,$dek,OPENSSL_RAW_DATA,(string)$row['secret_nonce'],(string)$row['secret_tag'],$aad);
        if(!is_string($plain)) throw new RuntimeException('Vault secret authentication failed.');
        $decoded=json_decode($plain,true);
        if(!is_array($decoded)) throw new RuntimeException('Vault secret payload is invalid.');
        return $decoded;
    }
}
