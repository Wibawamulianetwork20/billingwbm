# WBM.NET Payment Link (starter)

Starter PHP + MySQL untuk halaman pembayaran WBM.NET dengan APIQris.

## Yang tersedia
- Admin login untuk membuat invoice uji secara manual.
- Link pelanggan acak dan tidak mudah ditebak.
- Membuat QRIS dinamis melalui APIQris `POST /invoices`.
- Halaman pembayaran menampilkan nominal total dan QR.
- Webhook memverifikasi HMAC-SHA256 dan mengubah status menjadi `paid`.
- Halaman mengecek status terbaru setiap 5 detik.

## Belum termasuk
- Integrasi otomatis e-Billing.id (menunggu API/custom payment-link support dari penyedia).
- WhatsApp MeeChat.
- Manajemen pelanggan lengkap dan laporan.
- Pengaturan produksi dan uji keamanan hosting.

## Persyaratan hosting
- PHP 8.1+ (disarankan), ekstensi PDO MySQL, cURL, OpenSSL.
- MySQL/MariaDB.
- HTTPS aktif.
- `session` aktif.

## Instalasi
1. Buat database MySQL di panel hosting.
2. Import `schema.sql` melalui phpMyAdmin.
3. Upload isi folder ini ke document root subdomain pembayaran.
4. Salin `config.sample.php` menjadi `config.php`.
5. Isi koneksi database, `base_url`, API key TEST APIQris dan webhook secret.
6. Buat hash password admin dengan PHP:
   `echo password_hash('PASSWORD-KUAT-ANDA', PASSWORD_DEFAULT);`
   Masukkan hasilnya ke `admin_password_hash`.
7. Pastikan `config.php` tidak bisa diakses publik; `.htaccess` disertakan untuk Apache.
8. Buka `/admin.php`, login, buat invoice uji minimal Rp1.000.
9. Gunakan API key `AQ_TEST_` dan simulasi pembayaran dari dashboard APIQris sebelum memakai key live.

## Konfigurasi APIQris
Base URL: `https://app.apiqris.com/v1`
Endpoint pembuatan: `POST /invoices`
Callback: `https://DOMAIN-ANDA/webhook.php`

Webhook memeriksa `X-APIQris-Signature` dengan format `t=...,v1=...`, timestamp maksimal 5 menit.

## Catatan integrasi e-Billing
Untuk menautkan invoice e-Billing.id, sistem e-Billing perlu dapat menyimpan custom URL per invoice atau memanggil endpoint pembuatan link dari WBM.NET. Agar status LUNAS kembali ke e-Billing, diperlukan API/webhook resmi dari e-Billing. Jangan menganggap pembayaran otomatis akan mengubah status e-Billing sebelum koneksi tersebut benar-benar tersedia.

## Catatan keamanan sebelum live
- Jangan pernah mengirim API key atau webhook secret lewat chat publik.
- Jangan memakai API key live sebelum uji TEST berhasil.
- Batasi akses admin, gunakan password unik kuat dan HTTPS.
- Tambahkan rate limit, audit log, backup database, dan proteksi CSRF sebelum produksi.
- Verifikasi nama merchant yang tampil saat scan QRIS.
