<?php
declare(strict_types=1);
namespace MTechcare\\SecureAccess\\Core;
final class Csrf
{
    public static function token(): string {
        if(!isset($_SESSION['_csrf'])||!is_string($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32));
        return (string)$_SESSION['_csrf'];
    }
    public static function verify(?string $candidate): bool {
        $known=$_SESSION['_csrf']??null;
        return is_string($known)&&is_string($candidate)&&hash_equals($known,$candidate);
    }
    public static function enforce(Request $request): void {
        if(!self::verify($request->header('X-CSRF-Token'))) Response::json(['success'=>false,'error'=>['code'=>'CSRF_INVALID','message'=>'A valid CSRF token is required.']],403);
    }
}
