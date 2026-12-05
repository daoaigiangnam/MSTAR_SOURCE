<?php
declare(strict_types=1);
namespace MTechcare\\SecureAccess\\Controllers;
use MTechcare\\SecureAccess\\Core\\Csrf;
use MTechcare\\SecureAccess\\Core\\Response;
final class CsrfController
{
    public function token(): never {
        Response::json(['success'=>true,'data'=>['csrf_token'=>Csrf::token()]]);
    }
}
