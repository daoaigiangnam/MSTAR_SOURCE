<?php
declare(strict_types=1);

use MTechcare\SecureAccess\Core\Database;

if(PHP_SAPI!=='cli'){
    http_response_code(404);
    exit(1);
}

require dirname(__DIR__).'/vendor/autoload.php';

$pdo=Database::connection();
$pdo->beginTransaction();
try{
    $active=$pdo->prepare("UPDATE access_sessions
        SET status='failed',ended_at=UTC_TIMESTAMP(6),termination_reason='gateway_heartbeat_timeout'
        WHERE status='active'
          AND (last_activity_at IS NULL OR last_activity_at<DATE_SUB(UTC_TIMESTAMP(6),INTERVAL 30 SECOND))");
    $active->execute();
    $activeCount=$active->rowCount();

    $launching=$pdo->prepare("UPDATE access_sessions
        SET status='failed',ended_at=UTC_TIMESTAMP(6),termination_reason='gateway_launch_heartbeat_timeout'
        WHERE status='launching'
          AND (last_activity_at IS NULL OR last_activity_at<DATE_SUB(UTC_TIMESTAMP(6),INTERVAL 45 SECOND))");
    $launching->execute();
    $launchingCount=$launching->rowCount();
    $terminating=$pdo->prepare("UPDATE access_sessions
        SET status='failed',ended_at=UTC_TIMESTAMP(6),termination_reason='gateway_termination_heartbeat_timeout'
        WHERE status='terminating'
          AND (last_activity_at IS NULL OR last_activity_at<DATE_SUB(UTC_TIMESTAMP(6),INTERVAL 30 SECOND))");
    $terminating->execute();
    $terminatingCount=$terminating->rowCount();

    $expired=$pdo->prepare("UPDATE access_sessions
        SET status='expired',ended_at=UTC_TIMESTAMP(6),termination_reason='access_window_expired'
        WHERE status IN ('requested','authorized') AND expires_at<=UTC_TIMESTAMP(6)");
    $expired->execute();
    $expiredCount=$expired->rowCount();

    $nonces=$pdo->prepare('DELETE FROM gateway_request_nonces WHERE expires_at<UTC_TIMESTAMP(6)');
    $nonces->execute();
    $nonceCount=$nonces->rowCount();

    $tickets=$pdo->prepare("DELETE FROM gateway_launch_tickets
        WHERE expires_at<DATE_SUB(UTC_TIMESTAMP(6),INTERVAL 7 DAY)");
    $tickets->execute();
    $ticketCount=$tickets->rowCount();

    $pdo->commit();
    fwrite(STDOUT,sprintf("Gateway reconciliation: active=%d launching=%d terminating=%d expired=%d nonces_pruned=%d tickets_pruned=%d\n",$activeCount,$launchingCount,$terminatingCount,$expiredCount,$nonceCount,$ticketCount));
}catch(Throwable $e){
    if($pdo->inTransaction())$pdo->rollBack();
    fwrite(STDERR,"Gateway session reconciliation failed: ".$e->getMessage()."\n");
    exit(1);
}
