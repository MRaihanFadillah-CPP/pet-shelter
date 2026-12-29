<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/koneksi.php';
$pdo = koneksi_pdo();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('error', 'Aksi hapus harus dilakukan melalui tombol hapus di dashboard.');
    redirect('index.php');
}

if (!csrf_valid()) {
    set_flash('error', 'Sesi form telah kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.');
    redirect('index.php');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    set_flash('error', 'ID hewan tidak valid.');
    redirect('index.php');
}

$stmt = $pdo->prepare('SELECT id, nama_hewan, foto FROM hewan_adopsi WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$hewan = $stmt->fetch();

if (!$hewan) {
    set_flash('error', 'Data hewan tidak ditemukan atau sudah dihapus.');
    redirect('index.php');
}

try {
    $delete = $pdo->prepare('DELETE FROM hewan_adopsi WHERE id = :id');
    $delete->execute([':id' => $id]);

    hapus_file_upload((string) $hewan['foto']);

    set_flash('success', 'Data hewan ' . $hewan['nama_hewan'] . ' berhasil dihapus.');
} catch (PDOException $exception) {
    error_log('Gagal menghapus hewan: ' . $exception->getMessage());
    set_flash('error', 'Data hewan gagal dihapus. Silakan coba lagi.');
}

redirect('index.php');
