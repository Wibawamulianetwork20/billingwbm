<?php
session_start();
require __DIR__.'/lib.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
$customerId = trim((string)($_POST['customer_id'] ?? ''));
$name = trim((string)($_POST['customer_name'] ?? ''));
$wa = preg_replace('/\D+/', '', (string)($_POST['customer_whatsapp'] ?? ''));
$amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT);
$desc = trim((string)($_POST['description'] ?? 'Tagihan internet WBM.NET'));
if ($customerId === '' || $name === '' || !$amount || $amount < 1000 || $amount > 100000000 || $desc === '') {
    http_response_code(400); exit('Data tidak valid. Nominal minimal Rp1.000.');
}
$orderId = 'WBM-'.date('ymdHis').'-'.strtoupper(bin2hex(random_bytes(3)));
$token = bin2hex(random_bytes(32));
$pdo = db();
$stmt = $pdo->prepare("INSERT INTO payment_invoices (order_id,public_token,customer_id,customer_name,customer_whatsapp,description,amount,status) VALUES (?,?,?,?,?,?,?,'creating')");
$stmt->execute([$orderId,$token,$customerId,$name,$wa ?: null,$desc,$amount]);
try {
    $q = apiqris('POST','/invoices',[
        'amount' => $amount,
        'order_id' => $orderId,
        'expired_minutes' => 30,
        'description' => $desc,
        'customer_whatsapp' => $wa ?: null,
        'callback_url' => rtrim($config['base_url'],'/').'/webhook.php',
        'redirect_url' => rtrim($config['base_url'],'/').'/pay.php?t='.$token,
    ]);
    $up = $pdo->prepare("UPDATE payment_invoices SET apiqris_id=?,total_amount=?,qr_image_url=?,status=?,expires_at=? WHERE order_id=?");
    $up->execute([
        $q['id'] ?? null, $q['total_amount'] ?? $amount, $q['qr_image_url'] ?? null,
        $q['status'] ?? 'pending',
        !empty($q['expires_at']) ? date('Y-m-d H:i:s', strtotime($q['expires_at'])) : null,
        $orderId
    ]);
    header('Location: pay.php?t='.$token); exit;
} catch (Throwable $e) {
    $pdo->prepare("UPDATE payment_invoices SET status='error' WHERE order_id=?")->execute([$orderId]);
    http_response_code(502);
    echo 'Gagal membuat QRIS. Periksa konfigurasi APIQris dan coba kembali. Detail: '.h($e->getMessage());
}
