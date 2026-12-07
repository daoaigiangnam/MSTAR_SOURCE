<?php
declare(strict_types=1);
namespace MTechcare\SecureAccess\Controllers;
use MTechcare\SecureAccess\Core\Csrf;
use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Request;
use MTechcare\SecureAccess\Core\Response;
use MTechcare\SecureAccess\Services\AuditLogger;
use MTechcare\SecureAccess\Services\ApiRateLimiter;
use MTechcare\SecureAccess\Services\LoginRateLimiter;
use MTechcare\SecureAccess\Services\MfaCrypto;
use MTechcare\SecureAccess\Services\TotpService;
use PDO;
use Throwable;
final class MfaController
{
    private function pendingUser(): int {
        $id=(int)($_SESSION['pending_user_id']??0); $at=(int)($_SESSION['pending_auth_at']??0);
        if($id<1||$at<1||time()-$at>300) Response::json(['success'=>false,'error'=>['code'=>'MFA_CHALLENGE_EXPIRED','message'=>'Sign in again to continue.']],401);
        $stmt=Database::connection()->prepare('SELECT id FROM users WHERE id=:id AND status=\'active\'');
        $stmt->execute(['id'=>$id]);
        if(!$stmt->fetchColumn()) Response::json(['success'=>false,'error'=>['code'=>'ACCOUNT_UNAVAILABLE','message'=>'The account is unavailable.']],401);
        return $id;
    }
    public function enroll(Request $request): never {
        Csrf::enforce($request); $userId=$this->pendingUser(); ApiRateLimiter::enforce('mfa.enroll',$userId,$request->ip(),3,900); $pdo=Database::connection();
        $check=$pdo->prepare('SELECT id FROM mfa_devices WHERE user_id=:uid AND status=\'active\' LIMIT 1'); $check->execute(['uid'=>$userId]);
        if($check->fetch()) Response::json(['success'=>false,'error'=>['code'=>'MFA_ALREADY_ENROLLED','message'=>'An MFA device is already enrolled.']],409);
        $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $secret='';
        for($i=0;$i<32;$i++)$secret.=$alphabet[random_int(0,31)];
        $_SESSION['pending_mfa_secret']=$secret; $_SESSION['pending_mfa_secret_at']=time();
        $user=$pdo->prepare('SELECT email FROM users WHERE id=:id AND status=\'active\''); $user->execute(['id'=>$userId]); $email=(string)($user->fetchColumn()?:'user');
        $uri='otpauth://totp/'.rawurlencode('M-Techcare Secure Access:'.$email).'?secret='.$secret.'&issuer='.rawurlencode('M-Techcare Secure Access').'&algorithm=SHA1&digits=6&period=30';
        (new AuditLogger())->record($userId,'auth.mfa.enrollment_started','success',$request->ip(),(string)$userId);
        Response::json(['success'=>true,'data'=>['secret'=>$secret,'otpauth_uri'=>$uri,'expires_in'=>300,'csrf_token'=>Csrf::token()]]);
    }
    public function confirm(Request $request): never {
        Csrf::enforce($request); $userId=$this->pendingUser(); $ip=$request->ip(); ApiRateLimiter::enforce('mfa.confirm',$userId,$ip,8,300); $limiter=new LoginRateLimiter(); $scope='mfa-enroll-'.$userId;
        if($limiter->blocked($scope,$ip)) Response::json(['success'=>false,'error'=>['code'=>'RATE_LIMITED','message'=>'Too many MFA attempts. Try again later.']],429);
        $secret=(string)($_SESSION['pending_mfa_secret']??'');
        if($secret===''||time()-(int)($_SESSION['pending_mfa_secret_at']??0)>300) Response::json(['success'=>false,'error'=>['code'=>'ENROLLMENT_EXPIRED','message'=>'Start MFA enrollment again.']],409);
        $code=trim((string)($request->input()['code']??'')); $counter=(new TotpService())->verifiedCounter($secret,$code);
        if($counter===null) {
            $limiter->recordFailure($scope,$ip); (new AuditLogger())->record($userId,'auth.mfa.enrollment_failed','failure',$ip,(string)$userId);
            Response::json(['success'=>false,'error'=>['code'=>'INVALID_MFA_CODE','message'=>'The verification code is invalid.']],422);
        }
        $cipher=(new MfaCrypto())->encrypt($secret); $pdo=Database::connection();
        $stmt=$pdo->prepare('INSERT INTO mfa_devices (user_id,secret_ciphertext,last_counter,status,confirmed_at) VALUES (:uid,:secret,:counter,\'active\',UTC_TIMESTAMP(6))');
        $stmt->execute(['uid'=>$userId,'secret'=>$cipher,'counter'=>$counter]);
        unset($_SESSION['pending_mfa_secret'],$_SESSION['pending_mfa_secret_at']); $limiter->clear($scope,$ip);
        (new AuditLogger())->record($userId,'auth.mfa.enrolled','success',$ip,(string)$userId);
        $this->promoteSession($userId,$ip);
    }
    public function verify(Request $request): never {
        Csrf::enforce($request); $userId=$this->pendingUser(); $ip=$request->ip(); ApiRateLimiter::enforce('mfa.verify',$userId,$ip,8,300); $limiter=new LoginRateLimiter(); $scope='mfa-login-'.$userId;
        if($limiter->blocked($scope,$ip)) Response::json(['success'=>false,'error'=>['code'=>'RATE_LIMITED','message'=>'Too many MFA attempts. Try again later.']],429);
        $code=trim((string)($request->input()['code']??'')); $pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT id,secret_ciphertext,last_counter FROM mfa_devices WHERE user_id=:uid AND status=\'active\' ORDER BY id DESC LIMIT 1');
        $stmt->execute(['uid'=>$userId]); $device=$stmt->fetch(PDO::FETCH_ASSOC);
        if(!$device) Response::json(['success'=>false,'error'=>['code'=>'MFA_NOT_ENROLLED','message'=>'MFA enrollment is required.']],409);
        try{$secret=(new MfaCrypto())->decrypt((string)$device['secret_ciphertext']);}
        catch(Throwable $e){error_log('MFA secret decrypt failed: '.$e->getMessage()); Response::json(['success'=>false,'error'=>['code'=>'MFA_UNAVAILABLE','message'=>'MFA verification is unavailable.']],503);}
        $counter=(new TotpService())->verifiedCounter($secret,$code);
        if($counter===null||$counter<=(int)$device['last_counter']) {
            $limiter->recordFailure($scope,$ip); (new AuditLogger())->record($userId,'auth.mfa.failed','failure',$ip,(string)$userId);
            usleep(random_int(100000,250000));
            Response::json(['success'=>false,'error'=>['code'=>'INVALID_MFA_CODE','message'=>'The verification code is invalid.']],401);
        }
        $update=$pdo->prepare('UPDATE mfa_devices SET last_counter=:new_counter,last_used_at=UTC_TIMESTAMP(6) WHERE id=:id AND last_counter < :previous_counter');
        $update->execute(['new_counter'=>$counter,'previous_counter'=>$counter,'id'=>$device['id']]);
        if($update->rowCount()!==1) Response::json(['success'=>false,'error'=>['code'=>'MFA_CODE_REPLAYED','message'=>'The verification code has already been used.']],401);
        $limiter->clear($scope,$ip); (new AuditLogger())->record($userId,'auth.mfa.verified','success',$ip,(string)$userId);
        $this->promoteSession($userId,$ip);
    }
    private function promoteSession(int $userId,string $ip): never {
        $pdo=Database::connection(); $check=$pdo->prepare('SELECT id FROM users WHERE id=:id AND status=\'active\''); $check->execute(['id'=>$userId]);
        if(!$check->fetchColumn()) Response::json(['success'=>false,'error'=>['code'=>'ACCOUNT_UNAVAILABLE','message'=>'The account is unavailable.']],401);
        session_regenerate_id(true);
        $_SESSION=['user_id'=>$userId,'mfa_verified_at'=>time(),'authenticated_at'=>time(),'last_activity'=>time()];
        $pdo->prepare('UPDATE users SET last_login_at=UTC_TIMESTAMP(6) WHERE id=:id')->execute(['id'=>$userId]);
        Response::json(['success'=>true,'data'=>['authenticated'=>true,'mfa_verified'=>true,'csrf_token'=>Csrf::token()]]);
    }
}
