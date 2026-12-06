<?php
declare(strict_types=1);

namespace MTechcare\\SecureAccess\\Services;

use MTechcare\\SecureAccess\\Core\\Config;
use MTechcare\\SecureAccess\\Core\\Request;

final class GatewayRequestAuthenticator
{
    public static function verify(Request $request,string $path,string $canonicalBody): ?array
    {
        $timestamp=$request->header('X-Gateway-Timestamp') ?? '';
        $nonce=$request->header('X-Gateway-Nonce') ?? '';
        $signature=$request->header('X-Gateway-Signature') ?? '';
        if(!preg_match('/^[0-9]{10}$/',$timestamp)||abs(time()-(int)$timestamp)>60) return null;
        if(!preg_match('/^[a-f0-9]{64}$/',$nonce)||!preg_match('/^[a-f0-9]{64}$/',$signature)) return null;
        $file=(string)Config::get('GATEWAY_HMAC_KEY_FILE','');
        if($file===''||!is_file($file)||!is_readable($file)) return null;
        $encoded=trim((string)file_get_contents($file));
        $key=base64_decode($encoded,true);
        if(!is_string($key)||strlen($key)!==32) return null;
        $bodyHash=hash('sha256',$canonicalBody);
        $message="POST\n".$path."\n".$timestamp."\n".$nonce."\n".$bodyHash;
        $expected=hash_hmac('sha256',$message,$key);
        if(!hash_equals($expected,$signature)) return null;
        return ['timestamp'=>(int)$timestamp,'nonce'=>$nonce];
    }
}
