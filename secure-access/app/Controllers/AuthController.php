<?php
declare(strict_types=1);
namespace MTechcare\\SecureAccess\\Controllers;
use MTechcare\\SecureAccess\\Core\\Csrf;
use MTechcare\\SecureAccess\\Core\\Request;
use MTechcare\\SecureAccess\\Core\\Response;
use MTechcare\\SecureAccess\\Services\\AuditLogger;
use MTechcare\\SecureAccess\\Services\\AuthService;
use MTechcare\\SecureAccess\\Services\\LoginRateLimiter;
use Throwable;
final class AuthController
{
    public function login(Request $request): never {
        Csrf::enforce($request);
        $input=$request->input(); $username=trim((string)($input['username']??'')); $password=(string)($input['password']??''); $ip=$request->ip();
        if($username===''||$password===''||strlen($username)>190||strlen($password)>1024) Response::json(['success'=>false,'error'=>['code'=>'VALIDATION_ERROR','message'=>'Username and password are required.']],422);
        $limiter=new LoginRateLimiter();
        try {
            if($limiter->blocked($username,$ip)) {
                (new AuditLogger())->record(null,'auth.login.rate_limited','failure',$ip,hash('sha256',strtolower($username)));
                Response::json(['success'=>false,'error'=>['code'=>'RATE_LIMITED','message'=>'Too many attempts. Try again later.']],429);
            }
            $user=(new AuthService())->authenticate($username,$password);
        } catch(Throwable $e) {
            error_log('Login processing failed: '.$e->getMessage());
            Response::json(['success'=>false,'error'=>['code'=>'SERVICE_UNAVAILABLE','message'=>'Authentication service unavailable.']],503);
        }
        if($user===null) {
            try { $limiter->recordFailure($username,$ip); } catch(Throwable $e) { error_log('Login rate-limit update failed: '.$e->getMessage()); }
            (new AuditLogger())->record(null,'auth.login.failed','failure',$ip,hash('sha256',strtolower($username)));
            usleep(random_int(100000,250000));
            Response::json(['success'=>false,'error'=>['code'=>'INVALID_CREDENTIALS','message'=>'Invalid credentials.']],401);
        }
        $limiter->clear($username,$ip);
        (new AuditLogger())->record((int)$user['id'],'auth.password.accepted','success',$ip,(string)$user['id']);
        session_regenerate_id(true);
        $_SESSION=['pending_user_id'=>(int)$user['id'],'pending_auth_at'=>time()];
        Response::json(['success'=>true,'data'=>[
            'mfa_required'=>true,
            'csrf_token'=>Csrf::token(),
            'message'=>'Primary authentication passed. Complete MFA before accessing protected resources.'
        ]]);
    }
    public function logout(Request $request): never {
        Csrf::enforce($request);
        $userId=isset($_SESSION['user_id'])?(int)$_SESSION['user_id']:null;
        (new AuditLogger())->record($userId,'auth.logout','success',$request->ip(),$userId?(string)$userId:null);
        $_SESSION=[];
        if(ini_get('session.use_cookies')) {
            $params=session_get_cookie_params();
            setcookie(session_name(),'',[
                'expires'=>time()-42000,'path'=>$params['path'],'domain'=>$params['domain'],
                'secure'=>$params['secure'],'httponly'=>$params['httponly'],'samesite'=>'Strict',
            ]);
        }
        session_destroy();
        Response::json(['success'=>true,'data'=>['logged_out'=>true]]);
    }
}
