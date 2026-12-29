<?php

/**
 * Helper bersama untuk seluruh aplikasi.
 * Berisi fungsi escape output, session, flash message, CSRF,
 * validasi form, dan upload foto.
 */

declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && basename((string) $_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Akses langsung ke file konfigurasi tidak diizinkan.');
}

if (!defined('APP_NAME')) {
    define('APP_NAME', 'PawHaven Shelter');
}
if (!defined('APP_TAGLINE')) {
    define('APP_TAGLINE', 'Rumah singgah dan adopsi hewan peliharaan');
}
if (!defined('APP_EMAIL')) {
    define('APP_EMAIL', 'halo@pawhaven.id');
}
if (!defined('APP_PHONE')) {
    define('APP_PHONE', '0812-3456-7890');
}
if (!defined('APP_WA_NUMBER')) {
    define('APP_WA_NUMBER', '6285210415114');
}
if (!defined('APP_ADDRESS')) {
    define('APP_ADDRESS', 'Jl. Cinta Kasih No. 12, Bandung, Jawa Barat');
}
if (!defined('APP_DEBUG')) {
    $debugEnv = getenv('APP_DEBUG');

    if ($debugEnv === false || $debugEnv === '') {
        $debugEnv = getenv('VERCEL') ? '0' : '1';
    }

    define('APP_DEBUG', filter_var($debugEnv, FILTER_VALIDATE_BOOLEAN));
}
if (!defined('UPLOAD_DIR')) {
    define('UPLOAD_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads');
}
if (!defined('UPLOAD_MAX_SIZE')) {
    define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024);
}
if (!defined('UPLOAD_ALLOWED_EXTENSIONS')) {
    define('UPLOAD_ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);
}
if (!defined('UPLOAD_ALLOWED_MIMES')) {
    define('UPLOAD_ALLOWED_MIMES', ['image/jpeg', 'image/png', 'image/webp']);
}

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

/**
 * Escape output agar aman dari XSS.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * URL foto hewan. Mendukung nama file di folder uploads maupun data URI
 * (penyimpanan database untuk deployment serverless seperti Vercel).
 */
function foto_url(?string $foto, string $prefix = ''): string
{
    $foto = trim((string) $foto);

    if ($foto === '') {
        return $prefix . 'uploads/placeholder.svg';
    }

    if (strpos($foto, 'data:') === 0 || preg_match('~^https?://~i', $foto) === 1) {
        return $foto;
    }

    return $prefix . 'uploads/' . rawurlencode(basename($foto));
}

/**
 * Label singkat foto untuk ditampilkan di form admin.
 */
function foto_nama(?string $foto): string
{
    $foto = trim((string) $foto);

    if ($foto === '') {
        return '-';
    }

    if (strpos($foto, 'data:') === 0) {
        return 'Foto tersimpan di database';
    }

    return basename($foto);
}

/**
 * Driver penyimpanan foto: "file" (folder uploads) atau "db" (data URI).
 * Di Vercel otomatis memakai database karena filesystem bersifat read-only.
 */
function upload_storage_driver(): string
{
    $driver = getenv('UPLOAD_STORAGE');

    if ($driver === false || $driver === '') {
        $driver = getenv('VERCEL') ? 'db' : 'file';
    }

    return $driver === 'db' ? 'db' : 'file';
}

/**
 * Mulai session dengan konfigurasi cookie yang lebih aman.
 */
function ensure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $driver = getenv('SESSION_DRIVER');

        if ($driver === false || $driver === '') {
            $driver = getenv('VERCEL') ? 'db' : 'file';
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        if ($driver === 'db') {
            require_once __DIR__ . '/session_handler.php';
            session_set_save_handler(new DbSessionHandler(session_pdo()), true);
        }

        session_start();
    }
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    ensure_session();
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    ensure_session();

    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function csrf_token(): string
{
    ensure_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    ensure_session();

    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && $token !== ''
        && isset($_SESSION['csrf_token'])
        && hash_equals((string) $_SESSION['csrf_token'], $token);
}

function verify_csrf_or_fail(): void
{
    if (!csrf_valid()) {
        http_response_code(419);
        exit('Sesi form telah kedaluwarsa. Silakan kembali, muat ulang halaman, lalu coba lagi.');
    }
}

/**
 * Panjang teks yang aman untuk karakter multibyte.
 */
function panjang_teks(string $teks): int
{
    return function_exists('mb_strlen') ? mb_strlen($teks) : strlen($teks);
}

/**
 * Ambil data hewan dari input form.
 */
function data_hewan_dari_input(array $input): array
{
    return [
        'nama_hewan' => trim((string) ($input['nama_hewan'] ?? '')),
        'jenis' => (string) ($input['jenis'] ?? ''),
        'umur' => trim((string) ($input['umur'] ?? '')),
        'status_vaksin' => (string) ($input['status_vaksin'] ?? ''),
        'status_adopsi' => (string) ($input['status_adopsi'] ?? ''),
        'deskripsi' => trim((string) ($input['deskripsi'] ?? '')),
    ];
}

/**
 * Validasi sisi server untuk data hewan.
 *
 * @return array<string, string> Daftar error per field.
 */
function validasi_data_hewan(array $data): array
{
    $errors = [];

    if ($data['nama_hewan'] === '') {
        $errors['nama_hewan'] = 'Nama hewan wajib diisi.';
    } elseif (panjang_teks($data['nama_hewan']) > 100) {
        $errors['nama_hewan'] = 'Nama hewan maksimal 100 karakter.';
    }

    if (!in_array($data['jenis'], ['Kucing', 'Anjing', 'Lainnya'], true)) {
        $errors['jenis'] = 'Pilih jenis hewan yang valid.';
    }

    if ($data['umur'] === '') {
        $errors['umur'] = 'Umur hewan wajib diisi.';
    } elseif (panjang_teks($data['umur']) > 50) {
        $errors['umur'] = 'Umur hewan maksimal 50 karakter.';
    }

    if (!in_array($data['status_vaksin'], ['Sudah Vaksin', 'Belum Vaksin'], true)) {
        $errors['status_vaksin'] = 'Pilih status vaksin yang valid.';
    }

    if (!in_array($data['status_adopsi'], ['Tersedia', 'Sudah Diadopsi'], true)) {
        $errors['status_adopsi'] = 'Pilih status adopsi yang valid.';
    }

    if ($data['deskripsi'] === '') {
        $errors['deskripsi'] = 'Deskripsi hewan wajib diisi.';
    } elseif (panjang_teks($data['deskripsi']) > 5000) {
        $errors['deskripsi'] = 'Deskripsi maksimal 5000 karakter.';
    }

    return $errors;
}

/**
 * Validasi dan simpan file foto ke folder /uploads.
 * Mengembalikan nama file baru, atau null bila tidak ada file / gagal.
 */
function upload_gambar(array $file, ?string &$error = null): ?string
{
    $error = null;

    if (!isset($file['error'])) {
        return null;
    }

    if (is_array($file['error'])) {
        $error = 'File foto tidak valid.';
        return null;
    }

    if ((int) $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ((int) $file['error'] !== UPLOAD_ERR_OK) {
        switch ((int) $file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $error = 'Ukuran foto melebihi batas server. Maksimal 2 MB.';
                break;
            case UPLOAD_ERR_PARTIAL:
                $error = 'Foto hanya terunggah sebagian. Silakan coba lagi.';
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
            case UPLOAD_ERR_CANT_WRITE:
                $error = 'Server tidak dapat menyimpan foto. Periksa izin folder uploads.';
                break;
            default:
                $error = 'Terjadi kesalahan saat mengunggah foto.';
        }

        return null;
    }

    if (
        !isset($file['tmp_name'], $file['name'], $file['size'])
        || !is_uploaded_file($file['tmp_name'])
    ) {
        $error = 'Upload foto tidak valid. Silakan pilih ulang file.';
        return null;
    }

    if ((int) $file['size'] > UPLOAD_MAX_SIZE) {
        $error = 'Ukuran foto maksimal 2 MB.';
        return null;
    }

    if ((int) $file['size'] <= 0) {
        $error = 'File foto kosong atau rusak.';
        return null;
    }

    $ext = strtolower((string) pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, UPLOAD_ALLOWED_EXTENSIONS, true)) {
        $error = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
        return null;
    }

    $mime = '';
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file((string) $file['tmp_name']);
    } elseif (function_exists('mime_content_type')) {
        $mime = (string) mime_content_type((string) $file['tmp_name']);
    }

    if (!in_array($mime, UPLOAD_ALLOWED_MIMES, true)) {
        $error = 'Tipe file tidak dikenali. Gunakan gambar JPG, PNG, atau WEBP yang valid.';
        return null;
    }

    if (@getimagesize((string) $file['tmp_name']) === false) {
        $error = 'File yang diunggah bukan gambar yang valid.';
        return null;
    }

    if (upload_storage_driver() === 'db') {
        $isi = file_get_contents((string) $file['tmp_name']);

        if ($isi === false) {
            $error = 'Foto gagal dibaca. Silakan pilih ulang file.';
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($isi);
    }

    $mimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $ext = $mimeToExt[$mime];

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0775, true) && !is_dir(UPLOAD_DIR)) {
        $error = 'Folder uploads tidak tersedia. Hubungi administrator.';
        return null;
    }

    $namaBaru = 'pet-' . date('Ymd-His') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    $tujuan = UPLOAD_DIR . DIRECTORY_SEPARATOR . $namaBaru;

    if (!move_uploaded_file((string) $file['tmp_name'], $tujuan)) {
        $error = 'Foto gagal disimpan ke server. Silakan coba lagi.';
        return null;
    }

    return $namaBaru;
}

/**
 * Hapus file foto dari folder uploads dengan pengamanan path traversal.
 */
function hapus_file_upload(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }

    if (strpos($filename, 'data:') === 0 || preg_match('~^https?://~i', $filename) === 1) {
        return;
    }

    $filename = basename($filename);
    $protected = [
        '.gitkeep',
        '.htaccess',
        'placeholder.svg',
        'kucing-oreo.svg',
        'kucing-mochi.svg',
        'kucing-luna.svg',
        'anjing-bruno.svg',
        'anjing-coco.svg',
        'anjing-rocky.svg',
    ];

    if (in_array($filename, $protected, true)) {
        return;
    }

    $path = UPLOAD_DIR . DIRECTORY_SEPARATOR . $filename;

    if (is_file($path)) {
        @unlink($path);
    }
}

/**
 * Format tanggal menjadi format Indonesia, contoh: 21 November 2026.
 */
function tanggal_indonesia(string $datetime): string
{
    $timestamp = strtotime($datetime);

    if ($timestamp === false) {
        return $datetime;
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    return date('j', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

/**
 * Buat tautan WhatsApp dengan pesan otomatis.
 */
function tautan_whatsapp(string $pesan): string
{
    return 'https://wa.me/' . APP_WA_NUMBER . '?text=' . rawurlencode($pesan);
}
