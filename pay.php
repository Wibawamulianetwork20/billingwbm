<?php
require __DIR__.'/lib.php';
$token = (string)($_GET['t'] ?? '');
if (!preg_match('/^[a-f0-9]{64}$/', $token)) { http_response_code(404); exit('Link pembayaran tidak valid.'); }
$s = db()->prepare("SELECT * FROM payment_invoices WHERE public_token=? LIMIT 1");
$s->execute([$token]); $inv = $s->fetch();
if (!$inv) { http_response_code(404); exit('Invoice tidak ditemukan.'); }
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pembayaran <?=h($inv['order_id'])?> - WBM.NET</title><link rel="stylesheet" href="assets/style.css">
<body><main class="wrap narrow"><header class="top"><div><div class="brand">WBM<span>.NET</span></div><small>Internet Fiber Optik</small></div><span class="pill">PAYMENT</span></header>
<section class="panel center"><h1>Pembayaran Tagihan</h1><p><?=h($inv['description'])?></p><div class="amount">Rp<?=number_format((int)($inv['total_amount'] ?? $inv['amount']),0,',','.')?></div>
<div class="details"><div><span>ID Pelanggan</span><b><?=h($inv['customer_id'])?></b></div><div><span>Nama</span><b><?=h($inv['customer_name'])?></b></div><div><span>Invoice</span><b><?=h($inv['order_id'])?></b></div><div><span>Status</span><b class="status"><?=h(strtoupper($inv['status']))?></b></div></div>
<?php if ($inv['status']==='pending' && $inv['qr_image_url']): ?>
<img class="qr" src="<?=h($inv['qr_image_url'])?>" alt="QRIS pembayaran">
<p>Scan QRIS menggunakan aplikasi mobile banking atau e-wallet. Bayar sesuai nominal yang tertera.</p>
<?php elseif ($inv['status']==='paid'): ?><div class="success">Pembayaran diterima. Terima kasih telah membayar tagihan WBM.NET.</div>
<?php elseif ($inv['status']==='expired'): ?><div class="notice">QRIS telah kedaluwarsa. Hubungi admin WBM.NET untuk membuat link baru.</div>
<?php else: ?><div class="notice">Status: <?=h($inv['status'])?>. Silakan hubungi admin WBM.NET.</div><?php endif; ?>
<p class="muted">Jangan membayar jika nama merchant pada aplikasi pembayaran tidak sesuai dengan QRIS WBM.NET.</p></section><footer>© <?=date('Y')?> WBM.NET</footer></main>
<script>
setInterval(async()=>{try{const r=await fetch('status.php?t=<?=h($token)?>',{cache:'no-store'});const d=await r.json();if(d.status==='paid'||d.status==='expired'){location.reload();}}catch(e){}},5000);
</script></body></html>
