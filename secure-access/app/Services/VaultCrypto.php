<?php
declare(strict_types=1);

namespace MTechcare\\SecureAccess\\Services;

use MTechcare\\SecureAccess\\Core\\Config;
use RuntimeException;

final class VaultCrypto
{
    private const CIPHER = 'aes-256-gcm';

    private function activeVersion(): string
    {
        $version=trim((string)Config::get('VAULT_KEK_VERSION','vault-kek-v1'));
        if($version===''||strlen($version)>40||!preg_match('/^[A-Za-z0-9._-]+$/',$version)) throw new RuntimeException('Vault key version is invalid.');
        return $version;
    }

    private function keyPath(string $version): string
    {
        if($version===$this->activeVersion()) {
            $path=(string)Config::get('VAULT_KEK_FILE','');
            if($path!=='') return $path;
        }
        $entries=explode(',',(string)Config::get('VAULT_KEK_PREVIOUS_FILES',''));
        foreach($entries as $entry) {
            $parts=explode('=',trim($entry),2);
            if(count($parts)===2&&trim($parts[0])===$version&&trim($parts[1])!=='') return trim($parts[1]);
        }
        throw new RuntimeException('Vault key version is unavailable.');
    }

    private function key(string $version): string
    {
        $path=$this->keyPath($version);
        if(!is_file($path)||!is_readable($path)) throw new RuntimeException('Vault key material is unavailable.');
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
        $version=$this->activeVersion();$wrapNonce=random_bytes(12);$wrapTag='';
        $wrapped=openssl_encrypt($dek,self::CIPHER,$this->key($version),OPENSSL_RAW_DATA,$wrapNonce,$wrapTag,$version,16);
        if(!is_string($wrapped)||strlen($wrapTag)!==16||strlen($wrapped)!==32) throw new RuntimeException('Vault key wrapping failed.');
        return [
            'secret_ciphertext'=>$ciphertext,'secret_nonce'=>$nonce,'secret_tag'=>$tag,
            'wrapped_dek'=>$wrapped,'wrapped_dek_nonce'=>$wrapNonce,'wrapped_dek_tag'=>$wrapTag,
            'kek_version'=>$version,
        ];
    }

    private function unwrapDek(array $row): string
    {
        $version=(string)($row['kek_version']??'');
        if($version==='') throw new RuntimeException('Vault key version is missing.');
        $dek=openssl_decrypt((string)$row['wrapped_dek'],self::CIPHER,$this->key($version),OPENSSL_RAW_DATA,(string)$row['wrapped_dek_nonce'],(string)$row['wrapped_dek_tag'],$version);
        if(!is_string($dek)||strlen($dek)!==32) throw new RuntimeException('Vault data key unwrap failed.');
        return $dek;
    }

    public function decrypt(array $row,string $aad): array
    {
        $dek=$this->unwrapDek($row);
        $plain=openssl_decrypt((string)$row['secret_ciphertext'],self::CIPHER,$dek,OPENSSL_RAW_DATA,(string)$row['secret_nonce'],(string)$row['secret_tag'],$aad);
        if(!is_string($plain)) throw new RuntimeException('Vault secret authentication failed.');
        $decoded=json_decode($plain,true);
        if(!is_array($decoded)) throw new RuntimeException('Vault secret payload is invalid.');
        return $decoded;
    }

    /** Re-wraps the existing DEK with the active KEK without decrypting or changing secret ciphertext. */
    public function rewrap(array $row): array
    {
        $version=$this->activeVersion();
        if(($row['kek_version']??'')===$version) return [
            'wrapped_dek'=>$row['wrapped_dek'],'wrapped_dek_nonce'=>$row['wrapped_dek_nonce'],
            'wrapped_dek_tag'=>$row['wrapped_dek_tag'],'kek_version'=>$version,
        ];
        $dek=$this->unwrapDek($row);$nonce=random_bytes(12);$tag='';
        $wrapped=openssl_encrypt($dek,self::CIPHER,$this->key($version),OPENSSL_RAW_DATA,$nonce,$tag,$version,16);
        if(!is_string($wrapped)||strlen($wrapped)!==32||strlen($tag)!==16) throw new RuntimeException('Vault data key re-wrapping failed.');
        return ['wrapped_dek'=>$wrapped,'wrapped_dek_nonce'=>$nonce,'wrapped_dek_tag'=>$tag,'kek_version'=>$version];
    }
}
