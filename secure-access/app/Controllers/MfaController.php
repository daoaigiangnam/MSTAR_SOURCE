<?php
declare(strict_types=1);
namespace MTechcare\\SecureAccess\\Controllers;
use MTechcare\\SecureAccess\\Core\\Database;
use MTechcare\\SecureAccess\\Core\\Request;
use MTechcare\\SecureAccess\\Core\\Response;
use MTechcare\\SecureAccess\\Services\\MfaCrypto;
use MTechcare\\SecureAccess\\Services\\TotpService;
use PDO;
use Throwable;
final class MfaController
{
    private function pendingUser(): int {
        $id = (int) ($_SESSION['pending_user_id'] ?? 0);
        $at = (int) ($_SESSION['pending_auth_at'] ?? 0);
        if ($id < 1 || $at < 1 || time() - $at > 300) Response::json(['success'=>false,'error'=>['code'=>'MFA_CHALLENGE_EXPIRED','message'=>'Sign in again to continue.']], 401);
        return $id;
    }
    public function enroll(): never {
        $userId = $this->pendingUser();
        $pdo = Database::connection();
        $check = $pdo->prepare('SELECT id FROM mfa_devices WHERE user_id = :uid AND status = \'active\' LIMIT 1');
        $check->execute(['uid'=>$userId]);
        if ($check->fetch()) Response::json(['success'=>false,'error'=>['code'=>'MFA_ALREADY_ENROLLED','message'=>'An MFA device is already enrolled.']], 409);
        $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $secret='';
        for ($i=0;$i<32;$i++) $secret.=$alphabet[random_int(0,31)];
        $_SESSION['pending_mfa_secret'] = $secret;
        $_SESSION['pending_mfa_secret_at'] = time();
        $user=$pdo->prepare('SELECT email FROM users WHERE id=:id AND status=\'active\''); $user->execute(['id'=>$userId]);
        $email=(string)($user->fetchColumn() ?: 'user');
        $uri='otpauth://totp/'.rawurlencode('M-Techcare Secure Access:'.$email).'?secret='.$secret.'&issuer='.rawurlencode('M-Techcare Secure Access').'&algorithm=SHA1&digits=6&period=30';
        Response::json(['success'=>true,'data'=>['secret'=>$secret,'otpauth_uri'=>$uri,'expires_in'=>300]]);
    }
    public function confirm(Request $request): never {
        $userId=$this->pendingUser(); $secret=(string)($_SESSION['pending_mfa_secret']??'');
        if ($secret==='' || time()-(int)($_SESSION['pending_mfa_secret_at']??0)>300) Response::json(['success'=>false,'error'=>['code'=>'ENROLLMENT_EXPIRED','message'=>'Start MFA enrollment again.']], 409);
        $code=trim((string)($request->input()['code']??''));
        $totp=new TotpService(); $counter=$totp->verifiedCounter($secret,$code);
        if ($counter===null) Response::json(['success'=>false,'error'=>['code'=>'INVALID_MFA_CODE','message'=>'The verification code is invalid.']], 422);
        $cipher=(new MfaCrypto())->encrypt($secret); $pdo=Database::connection();
        $stmt=$pdo->prepare('INSERT INTO mfa_devices (user_id, secret_ciphertext, last_counter, status, confirmed_at) VALUES (:uid,:secret,:counter,\'active\',UTC_TIMESTAMP(6))');
        $stmt->execute(['uid'=>$userId,'secret'=>$cipher,'counter'=>$counter]);
        unset($_SESSION['pending_mfa_secret'],$_SESSION['pending_mfa_secret_at']);
        $this->promoteSession($userId);
    }
    public function verify(Request $request): never {
        $userId=$this->pendingUser(); $code=trim((string)($request->input()['code']??''));
        $pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT id,secret_ciphertext,last_counter FROM mfa_devices WHERE user_id=:uid AND status=\'active\' ORDER BY id DESC LIMIT 1');
        $stmt->execute(['uid'=>$userId]); $device=$stmt->fetch(PDO::FETCH_ASSOC);
        if (!$device) Response::json(['success'=>false,'error'=>['code'=>'MFA_NOT_ENROLLED','message'=>'MFA enrollment is required.']], 409);
        try { $secret=(new MfaCrypto())->decrypt((string)$device['secret_ciphertext']); }
        catch (Throwable) { Response::json(['success'=>false,'error'=>['code'=>'MFA_UNAVAILABLE','message'=>'MFA verification is unavailable.']], 503); }
        $totp=new TotpService(); $counter=$totp->verifiedCounter($secret,$code);
        if ($counter===null || $counter <= (int)$device['last_counter']) {
            usleep(random_int(100000,250000));
            Response::json(['success'=>false,'error'=>['code'=>'INVALID_MFA_CODE','message'=>'The verification code is invalid.']], 401);
        }
        $update=$pdo->prepare('UPDATE mfa_devices SET last_counter=:counter,last_used_at=UTC_TIMESTAMP(6) WHERE id=:id AND last_counter < :counter');
        $update->execute(['counter'=>$counter,'id'=>$device['id']]);
        if ($update->rowCount()!==1) Response::json(['success'=>false,'error'=>['code'=>'MFA_CODE_REPLAYED','message'=>'The verification code has already been used.']], 401);
        $this->promoteSession($userId);
    }
    private function promoteSession(int $userId): never {
        session_regenerate_id(true);
        $_SESSION=['user_id'=>$userId,'mfa_verified_at'=>time(),'authenticated_at'=>time(),'last_activity'=>time()];
        $pdo=Database::connection();
        $pdo->prepare('UPDATE users SET last_login_at=UTC_TIMESTAMP(6) WHERE id=:id')->execute(['id'=>$userId]);
        Response::json(['success'=>true,'data'=>['authenticated'=>true,'mfa_verified'=>true]]);
    }
}
