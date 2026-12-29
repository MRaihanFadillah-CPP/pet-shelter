<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/koneksi.php';
$pdo = koneksi_pdo();

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    set_flash('error', 'ID hewan tidak valid.');
    redirect('index.php');
}

$stmt = $pdo->prepare(
    'SELECT id, nama_hewan, jenis, umur, status_vaksin, status_adopsi, deskripsi, foto, created_at
     FROM hewan_adopsi
     WHERE id = :id
     LIMIT 1'
);
$stmt->execute([':id' => $id]);
$hewan = $stmt->fetch();

if (!$hewan) {
    set_flash('error', 'Data hewan tidak ditemukan atau sudah dihapus.');
    redirect('index.php');
}

$fotoSekarang = (string) $hewan['foto'];
$errors = [];
$data = [
    'nama_hewan' => (string) $hewan['nama_hewan'],
    'jenis' => (string) $hewan['jenis'],
    'umur' => (string) $hewan['umur'],
    'status_vaksin' => (string) $hewan['status_vaksin'],
    'status_adopsi' => (string) $hewan['status_adopsi'],
    'deskripsi' => (string) $hewan['deskripsi'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Sesi form telah kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.');
        redirect('edit.php?id=' . $id);
    }

    $data = data_hewan_dari_input($_POST);
    $errors = validasi_data_hewan($data);

    $uploadedFoto = null;

    if (count($errors) === 0) {
        $uploadError = null;
        $uploadedFoto = upload_gambar($_FILES['foto'] ?? [], $uploadError);

        if ($uploadError !== null) {
            $errors['foto'] = $uploadError;
        }
    }

    if (count($errors) === 0) {
        $fotoFinal = $uploadedFoto ?? $fotoSekarang;

        try {
            $stmt = $pdo->prepare(
                'UPDATE hewan_adopsi
                 SET nama_hewan = :nama_hewan,
                     jenis = :jenis,
                     umur = :umur,
                     status_vaksin = :status_vaksin,
                     status_adopsi = :status_adopsi,
                     deskripsi = :deskripsi,
                     foto = :foto
                 WHERE id = :id'
            );

            $stmt->execute([
                ':nama_hewan' => $data['nama_hewan'],
                ':jenis' => $data['jenis'],
                ':umur' => $data['umur'],
                ':status_vaksin' => $data['status_vaksin'],
                ':status_adopsi' => $data['status_adopsi'],
                ':deskripsi' => $data['deskripsi'],
                ':foto' => $fotoFinal,
                ':id' => $id,
            ]);

            if ($uploadedFoto !== null && $uploadedFoto !== $fotoSekarang) {
                hapus_file_upload($fotoSekarang);
            }

            set_flash('success', 'Data hewan ' . $data['nama_hewan'] . ' berhasil diperbarui.');
            redirect('index.php');
        } catch (PDOException $exception) {
            if ($uploadedFoto !== null) {
                hapus_file_upload($uploadedFoto);
            }

            error_log('Gagal mengedit hewan: ' . $exception->getMessage());

            $errors['umum'] = 'Data hewan gagal diperbarui. Silakan coba lagi.';
            if (APP_DEBUG) {
                $errors['umum'] .= ' Detail: ' . $exception->getMessage();
            }
        }
    }
}

$fieldClass = static function (string $field) use ($errors): string {
    $base = 'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-4';

    if (isset($errors[$field])) {
        return $base . ' border-rose-300 focus:border-rose-400 focus:ring-rose-100';
    }

    return $base . ' border-slate-200 focus:border-brand-500 focus:ring-brand-100';
};

$pageTitle = 'Edit Data Hewan';
$activeMenu = 'dashboard';

require __DIR__ . '/partials/header.php';
require __DIR__ . '/../partials/flash.php';
?>

<div class="mb-5 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
    <a href="index.php" class="transition hover:text-brand-700">Dashboard</a>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3 w-3" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="font-semibold text-slate-600">Edit <?= e($hewan['nama_hewan']) ?></span>
</div>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Edit Data Hewan</h1>
        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-500">
            Perbarui profil <?= e($hewan['nama_hewan']) ?>. Perubahan status adopsi akan langsung terlihat di halaman publik.
        </p>
    </div>
    <a href="index.php" class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali ke dashboard
    </a>
</div>

<?php if (count($errors) > 0): ?>
    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-4 text-sm text-rose-700" role="alert">
        <div class="flex items-start gap-3">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-8.47 14.14A1.5 1.5 0 003.11 20.25h17.78a1.5 1.5 0 001.29-2.25L13.71 3.86a1.5 1.5 0 00-2.42 0z"/>
            </svg>
            <div>
                <p class="font-bold">Data belum dapat diperbarui.</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<form method="post" action="edit.php?id=<?= (int) $hewan['id'] ?>" enctype="multipart/form-data" class="mt-6">
    <?= csrf_field() ?>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/70">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Informasi hewan</h2>
                            <p class="mt-1 text-xs text-slate-500">Terdaftar sejak <?= e(tanggal_indonesia((string) $hewan['created_at'])) ?>.</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= $hewan['status_adopsi'] === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-slate-200' ?>">
                            <span class="h-1.5 w-1.5 rounded-full <?= $hewan['status_adopsi'] === 'Tersedia' ? 'bg-emerald-500' : 'bg-slate-400' ?>"></span>
                            <?= e($hewan['status_adopsi']) ?>
                        </span>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-6">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="nama_hewan" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Nama hewan <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama_hewan"
                                name="nama_hewan"
                                value="<?= e($data['nama_hewan']) ?>"
                                maxlength="100"
                                required
                                class="<?= $fieldClass('nama_hewan') ?>"
                            >
                            <?php if (isset($errors['nama_hewan'])): ?>
                                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['nama_hewan']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="jenis" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Jenis <span class="text-rose-500">*</span>
                            </label>
                            <select id="jenis" name="jenis" required class="<?= $fieldClass('jenis') ?>">
                                <option value="Kucing" <?= $data['jenis'] === 'Kucing' ? 'selected' : '' ?>>Kucing</option>
                                <option value="Anjing" <?= $data['jenis'] === 'Anjing' ? 'selected' : '' ?>>Anjing</option>
                                <option value="Lainnya" <?= $data['jenis'] === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                            <?php if (isset($errors['jenis'])): ?>
                                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['jenis']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="umur" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Umur <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="umur"
                                name="umur"
                                value="<?= e($data['umur']) ?>"
                                maxlength="50"
                                required
                                placeholder="Contoh: 4 Bulan atau 1 Tahun 2 Bulan"
                                class="<?= $fieldClass('umur') ?>"
                            >
                            <?php if (isset($errors['umur'])): ?>
                                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['umur']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="status_vaksin" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Status vaksin <span class="text-rose-500">*</span>
                            </label>
                            <select id="status_vaksin" name="status_vaksin" required class="<?= $fieldClass('status_vaksin') ?>">
                                <option value="Sudah Vaksin" <?= $data['status_vaksin'] === 'Sudah Vaksin' ? 'selected' : '' ?>>Sudah Vaksin</option>
                                <option value="Belum Vaksin" <?= $data['status_vaksin'] === 'Belum Vaksin' ? 'selected' : '' ?>>Belum Vaksin</option>
                            </select>
                            <?php if (isset($errors['status_vaksin'])): ?>
                                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['status_vaksin']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="status_adopsi" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Status adopsi <span class="text-rose-500">*</span>
                            </label>
                            <select id="status_adopsi" name="status_adopsi" required class="<?= $fieldClass('status_adopsi') ?>">
                                <option value="Tersedia" <?= $data['status_adopsi'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="Sudah Diadopsi" <?= $data['status_adopsi'] === 'Sudah Diadopsi' ? 'selected' : '' ?>>Sudah Diadopsi</option>
                            </select>
                            <?php if (isset($errors['status_adopsi'])): ?>
                                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['status_adopsi']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="rounded-xl border border-sky-100 bg-sky-50 px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-sky-500">Catatan status</p>
                            <p class="mt-1 text-xs leading-relaxed text-sky-800">
                                Pilih "Sudah Diadopsi" setelah proses adopsi selesai. Kartu akan ditandai abu-abu di halaman publik.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="deskripsi" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                            Deskripsi <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="6"
                            maxlength="5000"
                            required
                            class="<?= $fieldClass('deskripsi') ?> resize-y"
                        ><?= e($data['deskripsi']) ?></textarea>
                        <?php if (isset($errors['deskripsi'])): ?>
                            <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['deskripsi']) ?></p>
                        <?php endif; ?>
                        <p class="mt-1.5 text-xs text-slate-400">Maksimal 5000 karakter.</p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/70">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h2 class="text-base font-extrabold text-slate-900">Foto hewan</h2>
                    <p class="mt-1 text-xs text-slate-500">Biarkan kosong jika tidak ingin mengganti foto saat ini.</p>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="overflow-hidden rounded-2xl border border-dashed border-slate-300 bg-slate-50">
                        <div class="relative aspect-[4/3] sm:aspect-[16/10]">
                            <img
                                id="fotoPreview"
                                src="<?= e(foto_url($fotoSekarang, '../')) ?>"
                                alt="Foto <?= e($hewan['nama_hewan']) ?> saat ini"
                                class="h-full w-full object-cover"
                                data-original-src="<?= e(foto_url($fotoSekarang, '../')) ?>"
                                data-original-name="Foto saat ini: <?= e(foto_nama($fotoSekarang)) ?>"
                                data-fallback="../uploads/placeholder.svg"
                            >
                            <div id="fotoPlaceholder" class="hidden h-full flex-col items-center justify-center px-6 py-10 text-center flex">
                                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-7 w-7" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                                    </svg>
                                </span>
                                <p class="mt-4 text-sm font-bold text-slate-700">Pratinjau foto</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="foto" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                            Ganti foto <span class="font-medium normal-case text-slate-400">(opsional)</span>
                        </label>
                        <input
                            type="file"
                            id="foto"
                            name="foto"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-sm text-slate-500 outline-none transition file:mr-4 file:cursor-pointer file:rounded-l-xl file:border-0 file:bg-brand-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100 focus:ring-4 focus:ring-brand-100"
                        >
                        <p id="fotoFileName" class="mt-2 text-xs text-slate-400">Foto saat ini: <?= e(foto_nama($fotoSekarang)) ?></p>
                        <p id="fotoClientError" class="mt-1.5 hidden text-xs font-medium text-rose-600"></p>
                        <?php if (isset($errors['foto'])): ?>
                            <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['foto']) ?></p>
                        <?php endif; ?>
                        <p class="mt-1.5 text-xs text-slate-400">Format: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2 MB. File lama akan dihapus setelah foto baru tersimpan.</p>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-6">
                    <a href="index.php" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-200">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/70">
                <h2 class="text-sm font-extrabold text-slate-900">Ringkasan data</h2>
                <dl class="mt-4 space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <dt class="text-slate-500">ID hewan</dt>
                        <dd class="font-bold text-slate-800">#<?= (int) $hewan['id'] ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <dt class="text-slate-500">Nama</dt>
                        <dd class="max-w-[60%] truncate text-right font-bold text-slate-800"><?= e($hewan['nama_hewan']) ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <dt class="text-slate-500">Jenis</dt>
                        <dd class="font-bold text-slate-800"><?= e($hewan['jenis']) ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <dt class="text-slate-500">Umur</dt>
                        <dd class="font-bold text-slate-800"><?= e($hewan['umur']) ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Status</dt>
                        <dd>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold ring-1 ring-inset <?= $hewan['status_adopsi'] === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-slate-200' ?>">
                                <?= e($hewan['status_adopsi']) ?>
                            </span>
                        </dd>
                    </div>
                </dl>
                <a href="../detail.php?id=<?= (int) $hewan['id'] ?>" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                    Lihat profil publik
                </a>
            </div>

            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5">
                <h2 class="text-sm font-extrabold text-amber-900">Perubahan foto</h2>
                <p class="mt-2 text-xs leading-relaxed text-amber-800">
                    Foto baru hanya akan menggantikan foto lama setelah tombol Simpan Perubahan berhasil diproses. Jika tidak memilih file, foto lama tetap digunakan.
                </p>
            </div>

            <div class="rounded-3xl border border-sky-200 bg-sky-50 p-5">
                <div class="flex items-start gap-3">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="mt-0.5 h-5 w-5 shrink-0 text-sky-500" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                    <p class="text-xs leading-relaxed text-sky-800">
                        Perubahan pada halaman ini langsung tercermin di halaman publik setelah disimpan.
                    </p>
                </div>
            </div>
        </aside>
    </div>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>
