<?php
require __DIR__.'/lib.php';
global $config;
$raw = file_get_contents('php://input') ?: '';
$header = $_SERVER['HTTP_X_APIQRIS_SIGNATURE'] ?? '';
if (!preg_match('/t=(\d+),v1=([a-f0-9]{64})/i', $header, $m)) { http_response_code(401); exit; }
$timestamp=(int)$m[1]; $signature=strtolower($m[2]);
if (abs(time()-$timestamp)>300) { http_response_code(401); exit; }
$expected=hash_hmac('sha256',$timestamp.'.'.$raw,$config['apiqris_webhook_secret']);
if (!hash_equals($expected,$signature)) { http_response_code(401); exit; }
$event=json_decode($raw,true);
if (!is_array($event) || empty($event['event']) || empty($event['order_id'])) { http_response_code(400); exit; }
$pdo=db();
$eventKey=(string)($event['id']??'').':'.(string)$event['event'];
try {
    $pdo->beginTransaction();
    $ins=$pdo->prepare("INSERT INTO webhook_events (event_key,event_type,order_id,payload_json) VALUES (?,?,?,?)");
    $ins->execute([$eventKey,$event['event'],$event['order_id'],$raw]);
    if ($event['event']==='invoice.paid' && ($event['status']??'')==='paid') {
        $u=$pdo->prepare("UPDATE payment_invoices SET status='paid',paid_at=COALESCE(paid_at,NOW()),total_amount=? WHERE order_id=? AND status IN ('creating','pending')");
        $u->execute([(int)($event['total_amount']??0),$event['order_id']]);
    } elseif ($event['event']==='invoice.expired') {
        $u=$pdo->prepare("UPDATE payment_invoices SET status='expired' WHERE order_id=? AND status='pending'");
        $u->execute([$event['order_id']]);
    } elseif ($event['event']==='invoice.cancelled') {
        $u=$pdo->prepare("UPDATE payment_invoices SET status='cancelled' WHERE order_id=? AND status='pending'");
        $u->execute([$event['order_id']]);
    }
    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // Duplikat webhook: jawab 200 agar provider tidak terus mengulang.
    if ($e->getCode()==='23000') { http_response_code(200); echo 'duplicate'; exit; }
    http_response_code(500); exit;
}
http_response_code(200); echo 'ok';
