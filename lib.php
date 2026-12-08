<?php
declare(strict_types=1);
$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['timezone'] ?? 'Asia/Jakarta');

function db(): PDO {
    static $pdo = null;
    global $config;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4';
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function h(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function apiqris(string $method, string $path, ?array $body = null): array {
    global $config;
    if (empty($config['apiqris_key']) || str_starts_with($config['apiqris_key'], 'ISI_')) {
        throw new RuntimeException('API key APIQris belum diatur.');
    }
    $ch = curl_init(rtrim($config['apiqris_base'], '/') . $path);
    $headers = ['Authorization: Bearer '.$config['apiqris_key'], 'Accept: application/json'];
    if ($body !== null) $headers[] = 'Content-Type: application/json';
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 25,
    ]);
    if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_SLASHES));
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($raw === false) throw new RuntimeException('Koneksi APIQris gagal: '.$err);
    $data = json_decode($raw, true);
    if (!is_array($data) || $code < 200 || $code >= 300) {
        $msg = $data['error']['message'] ?? ('HTTP '.$code);
        throw new RuntimeException('APIQris: '.$msg);
    }
    return $data;
}
function require_admin(): void {
    if (empty($_SESSION['wbm_admin'])) {
        header('Location: admin.php'); exit;
    }
}
