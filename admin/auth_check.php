<?php

/**
 * Middleware sederhana: semua halaman di folder /admin wajib
 * melewati file ini sebelum menampilkan konten.
 */

require_once __DIR__ . '/../config/helpers.php';

ensure_session();

if (empty($_SESSION['admin_id'])) {
    set_flash('warning', 'Silakan login terlebih dahulu untuk mengakses dashboard admin.');
    redirect('../auth/login.php');
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
