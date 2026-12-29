<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/koneksi.php';
$pdo = koneksi_pdo();

$errors = [];
$data = [
    'nama_hewan' => '',
    'jenis' => 'Kucing',
    'umur' => '',
    'status_vaksin' => 'Sudah Vaksin',
    'status_adopsi' => 'Tersedia',
    'deskripsi' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Sesi form telah kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.');
        redirect('tambah.php');
    }

    $data = data_hewan_dari_input($_POST);
    $errors = validasi_data_hewan($data);

    $uploadedFoto = null;

    if (count($errors) === 0) {
        $uploadError = null;
        $uploadedFoto = upload_gambar($_FILES['foto'] ?? [], $uploadError);

        if ($uploadError !== null) {
            $errors['foto'] = $uploadError;
        } elseif ($uploadedFoto === null) {
            $errors['foto'] = 'Foto hewan wajib diunggah.';
        }
    }

    if (count($errors) === 0 && $uploadedFoto !== null) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO hewan_adopsi
                    (nama_hewan, jenis, umur, status_vaksin, status_adopsi, deskripsi, foto)
                 VALUES
                    (:nama_hewan, :jenis, :umur, :status_vaksin, :status_adopsi, :deskripsi, :foto)'
            );

            $stmt->execute([
                ':nama_hewan' => $data['nama_hewan'],
                ':jenis' => $data['jenis'],
                ':umur' => $data['umur'],
                ':status_vaksin' => $data['status_vaksin'],
                ':status_adopsi' => $data['status_adopsi'],
                ':deskripsi' => $data['deskripsi'],
                ':foto' => $uploadedFoto,
            ]);

            set_flash('success', 'Data hewan ' . $data['nama_hewan'] . ' berhasil ditambahkan.');
            redirect('index.php');
        } catch (PDOException $exception) {
            hapus_file_upload($uploadedFoto);
            error_log('Gagal menambah hewan: ' . $exception->getMessage());

            $errors['umum'] = 'Data hewan gagal disimpan. Silakan coba lagi.';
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

$pageTitle = 'Tambah Data Hewan';
$activeMenu = 'tambah';

require __DIR__ . '/partials/header.php';
require __DIR__ . '/../partials/flash.php';
?>

<div class="mb-5 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
    <a href="index.php" class="transition hover:text-brand-700">Dashboard</a>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3 w-3" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="font-semibold text-slate-600">Tambah Hewan</span>
</div>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Tambah Data Hewan</h1>
        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-500">
            Lengkapi informasi hewan dengan benar. Data yang disimpan akan langsung tampil di halaman publik.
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
                <p class="font-bold">Data belum dapat disimpan.</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<form method="post" action="tambah.php" enctype="multipart/form-data" class="mt-6">
    <?= csrf_field() ?>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/70">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h2 class="text-base font-extrabold text-slate-900">Informasi hewan</h2>
                    <p class="mt-1 text-xs text-slate-500">Isi data utama yang akan ditampilkan pada kartu profil.</p>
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
                                placeholder="Contoh: Oreo"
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

                    <div class="sm:max-w-xs">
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

                    <div>
                        <label for="deskripsi" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                            Deskripsi <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="5"
                            maxlength="5000"
                            required
                            placeholder="Ceritakan sifat, kebiasaan, dan kondisi hewan agar calon adopter lebih mengenalnya."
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
                    <p class="mt-1 text-xs text-slate-500">Unggah satu foto utama dengan format JPG, JPEG, PNG, atau WEBP.</p>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="overflow-hidden rounded-2xl border border-dashed border-slate-300 bg-slate-50">
                        <div class="relative aspect-[4/3] sm:aspect-[16/10]">
                            <img
                                id="fotoPreview"
                                src=""
                                alt="Pratinjau foto hewan"
                                class="hidden h-full w-full object-cover"
                                data-original-src=""
                                data-original-name="Belum ada file dipilih."
                            >
                            <div id="fotoPlaceholder" class="flex h-full flex-col items-center justify-center px-6 py-10 text-center">
                                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-7 w-7" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                                    </svg>
                                </span>
                                <p class="mt-4 text-sm font-bold text-slate-700">Pratinjau foto</p>
                                <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-500">Pilih file foto di bawah. Pratinjau akan muncul otomatis sebelum data disimpan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="foto" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                            File foto <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="file"
                            id="foto"
                            name="foto"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            required
                            class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-sm text-slate-500 outline-none transition file:mr-4 file:cursor-pointer file:rounded-l-xl file:border-0 file:bg-brand-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100 focus:ring-4 focus:ring-brand-100"
                        >
                        <p id="fotoFileName" class="mt-2 text-xs text-slate-400">Belum ada file dipilih.</p>
                        <p id="fotoClientError" class="mt-1.5 hidden text-xs font-medium text-rose-600"></p>
                        <?php if (isset($errors['foto'])): ?>
                            <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($errors['foto']) ?></p>
                        <?php endif; ?>
                        <p class="mt-1.5 text-xs text-slate-400">Format: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2 MB.</p>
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
                        Simpan Data Hewan
                    </button>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/70">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                        </svg>
                    </span>
                    <h2 class="text-sm font-extrabold text-slate-900">Panduan foto</h2>
                </div>
                <ul class="mt-4 space-y-3 text-xs leading-relaxed text-slate-600">
                    <li class="flex gap-2.5">
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                        Gunakan foto yang terang dan fokus pada wajah hewan.
                    </li>
                    <li class="flex gap-2.5">
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                        Rasio yang disarankan 4:3 atau 16:10 agar kartu terlihat rapi.
                    </li>
                    <li class="flex gap-2.5">
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                        Ukuran maksimal 2 MB dan format JPG, JPEG, PNG, atau WEBP.
                    </li>
                    <li class="flex gap-2.5">
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                        Nama file akan diubah otomatis agar unik dan aman.
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-sand-200 bg-sand-50 p-5">
                <h2 class="text-sm font-extrabold text-slate-900">Tips profil menarik</h2>
                <ul class="mt-3 space-y-2.5 text-xs leading-relaxed text-slate-600">
                    <li>Gunakan nama yang mudah diingat.</li>
                    <li>Tulis umur secara spesifik, misalnya "1 Tahun 2 Bulan".</li>
                    <li>Ceritakan sifat hewan dengan jujur dan positif.</li>
                    <li>Perbarui status adopsi segera setelah ada perubahan.</li>
                </ul>
            </div>

            <div class="rounded-3xl border border-sky-200 bg-sky-50 p-5">
                <div class="flex items-start gap-3">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="mt-0.5 h-5 w-5 shrink-0 text-sky-500" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                    <p class="text-xs leading-relaxed text-sky-800">
                        Semua field bertanda <span class="font-bold text-rose-500">*</span> wajib diisi. Validasi dilakukan kembali di sisi server untuk menjaga keamanan data.
                    </p>
                </div>
            </div>
        </aside>
    </div>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>
