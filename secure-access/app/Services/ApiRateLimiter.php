<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Services;

use MTechcare\SecureAccess\Core\Database;
use MTechcare\SecureAccess\Core\Response;
use PDO;
use InvalidArgumentException;
use RuntimeException;

final class ApiRateLimiter
{
    /**
     * Enforce a per-user bucket. Limits are shared by all PHP-FPM workers and
     * replicas because counters are serialized in MySQL. Source-IP throttling
     * for unauthenticated login is handled separately by LoginRateLimiter.
     */
    public static function enforce(string $scope,int $userId,int $maximum,int $windowSeconds): void
    {
        $limiter=new self();
        foreach (['user:'.$userId] as $identity) {
            $result=$limiter->consume($scope,$identity,$maximum,$windowSeconds);
            if (!$result['allowed']) {
                $retry=max(1,(int)$result['retry_after']);
                header('Retry-After: '.$retry);
                Response::json([
                    'success'=>false,
                    'error'=>[
                        'code'=>'API_RATE_LIMITED',
                        'message'=>'Too many requests. Please wait before trying again.',
                        'retry_after'=>$retry,
                    ],
                ],429);
            }
        }
    }

    /** @return array{allowed:bool,retry_after:int} */
    public function consume(string $scope,string $identity,int $maximum,int $windowSeconds): array
    {
        if ($maximum<1||$windowSeconds<1||$scope===''||$identity==='') {
            throw new InvalidArgumentException('Invalid API rate-limit parameters.');
        }

        $key=hash('sha256',$scope.'|'.$identity);
        $pdo=Database::connection();
        $pdo->prepare('INSERT IGNORE INTO api_rate_limits (scope_key,window_started_at,request_count) VALUES (:key,UTC_TIMESTAMP(),0)')
            ->execute(['key'=>$key]);

        $pdo->beginTransaction();
        try {
            $select=$pdo->prepare('SELECT window_started_at,request_count FROM api_rate_limits WHERE scope_key=:key FOR UPDATE');
            $select->execute(['key'=>$key]);
            $row=$select->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                throw new RuntimeException('API rate-limit bucket could not be locked.');
            }

            $started=strtotime((string)$row['window_started_at'].' UTC');
            $now=time();
            if ($started===false||($now-$started)>=$windowSeconds) {
                $count=1;
                $pdo->prepare('UPDATE api_rate_limits SET window_started_at=UTC_TIMESTAMP(),request_count=1 WHERE scope_key=:key')
                    ->execute(['key'=>$key]);
                $retryAfter=$windowSeconds;
            } else {
                $count=min($maximum+1,(int)$row['request_count']+1);
                $pdo->prepare('UPDATE api_rate_limits SET request_count=:count WHERE scope_key=:key')
                    ->execute(['count'=>$count,'key'=>$key]);
                $retryAfter=max(1,$started+$windowSeconds-$now);
            }

            $pdo->commit();
            return ['allowed'=>$count<=$maximum,'retry_after'=>$count<=$maximum?0:$retryAfter];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
