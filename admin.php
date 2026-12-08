<?php
session_start();
require __DIR__.'/lib.php';
global $config;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if (password_verify((string)$_POST['password'], $config['admin_password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['wbm_admin'] = true;
        header('Location: admin.php'); exit;
    }
    $error = 'Password tidak sesuai.';
}
if (!empty($_GET['logout'])) { $_SESSION = []; session_destroy(); header('Location: admin.php'); exit; }
if (empty($_SESSION['wbm_admin'])):
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin WBM.NET Payment</title><link rel="stylesheet" href="assets/style.css">
<body><main class="wrap narrow"><section class="panel"><div class="brand">WBM<span>.NET</span></div><h1>Payment Link Admin</h1><p>Masuk untuk membuat tautan pembayaran pelanggan.</p>
<?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<form method="post"><label>Password admin</label><input type="password" name="password" required autocomplete="current-password"><button>Masuk</button></form>
</section></main></body></html><?php exit; endif;
$rows = db()->query("SELECT * FROM payment_invoices ORDER BY id DESC LIMIT 30")->fetchAll();
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>WBM.NET Payment Admin</title><link rel="stylesheet" href="assets/style.css">
<body><main class="wrap"><header class="top"><div><div class="brand">WBM<span>.NET</span></div><small>Payment Link Management</small></div><a href="?logout=1">Keluar</a></header>
<section class="panel"><h1>Buat payment link</h1><p>Form sementara untuk uji coba mandiri. Integrasi e-Billing.id dapat ditambahkan setelah API dari penyedia tersedia.</p>
<form method="post" action="create.php" class="grid">
<div><label>ID pelanggan</label><input name="customer_id" required maxlength="50" placeholder="WBM001"></div>
<div><label>Nama pelanggan</label><input name="customer_name" required maxlength="120" placeholder="Nama pelanggan"></div>
<div><label>WhatsApp (opsional)</label><input name="customer_whatsapp" inputmode="numeric" placeholder="62812xxxx"></div>
<div><label>Nominal tagihan (Rp)</label><input name="amount" type="number" min="1000" step="1" required placeholder="150000"></div>
<div class="full"><label>Keterangan tagihan</label><input name="description" maxlength="190" value="Tagihan internet WBM.NET" required></div>
<div class="full"><button>Buat QRIS & payment link</button></div>
</form></section>
<section class="panel"><h2>Invoice terbaru</h2><div class="tablewrap"><table><thead><tr><th>Invoice</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Link</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?=h($r['order_id'])?></td><td><?=h($r['customer_name'])?><br><small><?=h($r['customer_id'])?></small></td><td>Rp<?=number_format((int)($r['total_amount'] ?? $r['amount']),0,',','.')?></td><td><?=h(strtoupper($r['status']))?></td><td><a target="_blank" href="pay.php?t=<?=h($r['public_token'])?>">Buka</a></td></tr><?php endforeach; ?>
</tbody></table></div></section></main></body></html>
