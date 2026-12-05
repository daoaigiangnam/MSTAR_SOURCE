<?php
declare(strict_types=1);
namespace MTechcare\\SecureAccess\\Services;
use InvalidArgumentException;
final class TotpService {
    public function verify(string $secretBase32, string $code, ?int $timestamp = null, int $window = 1): bool {
        return $this->verifiedCounter($secretBase32,$code,$timestamp,$window)!==null;
    }
    public function verifiedCounter(string $secretBase32, string $code, ?int $timestamp = null, int $window = 1): ?int {
        if (!preg_match('/^\\d{6}$/', $code) || $window < 0 || $window > 2) return null;
        $key=$this->decodeBase32($secretBase32); $counter=intdiv($timestamp??time(),30);
        for($offset=-$window;$offset<=$window;$offset++) {
            $candidate=$counter+$offset;
            if($candidate>=0 && hash_equals($this->generate($key,$candidate),$code)) return $candidate;
        }
        return null;
    }
    private function generate(string $key,int $counter): string {
        $message=pack('N2',($counter>>32)&0xffffffff,$counter&0xffffffff);
        $hash=hash_hmac('sha1',$message,$key,true); $offset=ord($hash[19])&0x0f;
        $binary=((ord($hash[$offset])&0x7f)<<24)|((ord($hash[$offset+1])&0xff)<<16)|((ord($hash[$offset+2])&0xff)<<8)|(ord($hash[$offset+3])&0xff);
        return str_pad((string)($binary%1000000),6,'0',STR_PAD_LEFT);
    }
    private function decodeBase32(string $input): string {
        $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $input=strtoupper(rtrim($input,'='));
        if($input==='' || preg_match('/[^A-Z2-7]/',$input)) throw new InvalidArgumentException('Invalid Base32 secret.');
        $bits=''; foreach(str_split($input) as $char) $bits.=str_pad(decbin(strpos($alphabet,$char)),5,'0',STR_PAD_LEFT);
        $binary=''; foreach(str_split($bits,8) as $byte) if(strlen($byte)===8) $binary.=chr(bindec($byte));
        return $binary;
    }
}
