<?php

/**
 * Konfigurasi koneksi database menggunakan PDO.
 *
 * Sesuaikan konstanta di bawah dengan pengaturan MySQL/MariaDB lokal.
 * Default ini cocok untuk XAMPP / Laragon (user root tanpa password).
 */

declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && basename((string) $_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Akses langsung ke file konfigurasi tidak diizinkan.');
}

if (!defined('DB_HOST')) {
    define('DB_HOST', '127.0.0.1');
}
if (!defined('DB_PORT')) {
    define('DB_PORT', '3306');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'db_pet_shelter');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}

$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_STRINGIFY_FETCHES => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $exception) {
    http_response_code(500);

    $pesan = 'Koneksi database gagal. Pastikan MySQL/MariaDB berjalan dan database '
        . DB_NAME . ' sudah diimpor dari database.sql.';

    if (defined('APP_DEBUG') && APP_DEBUG) {
        $pesan .= ' Detail: ' . $exception->getMessage();
    }

    exit(
        '<div style="max-width:720px;margin:64px auto;padding:24px 28px;font-family:Arial,sans-serif;'
        . 'background:#fff1f2;border:1px solid #fecdd3;border-radius:16px;color:#9f1239;line-height:1.6">'
        . '<strong style="display:block;margin-bottom:8px;font-size:18px">Terjadi kesalahan koneksi</strong>'
        . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8')
        . '</div>'
    );
}
