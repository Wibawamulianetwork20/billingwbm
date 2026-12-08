<?php
// Salin menjadi config.php. Jangan unggah config.php ke repositori publik.
return [
    'site_name' => 'WBM.NET Payment',
    'base_url' => 'https://pay.wbmnet.site.je',
    'timezone' => 'Asia/Jakarta',

    // Isi dari APIQris dashboard. Gunakan AQ_TEST_ dahulu untuk pengujian.
    'apiqris_key' => 'ISI_API_KEY_APIQRIS',
    'apiqris_webhook_secret' => 'ISI_WEBHOOK_SECRET_APIQRIS',
    'apiqris_base' => 'https://app.apiqris.com/v1',

    // Buat hash password dengan password_hash() di PHP, jangan simpan password polos.
    'admin_password_hash' => 'GANTI_DENGAN_HASH_PASSWORD_ADMIN',

    // MySQL dari panel hosting.
    'db_host' => 'localhost',
    'db_name' => 'ISI_NAMA_DATABASE',
    'db_user' => 'ISI_USERNAME_DATABASE',
    'db_pass' => 'ISI_PASSWORD_DATABASE',
];
