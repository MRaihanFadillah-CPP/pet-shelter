<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/koneksi.php';
$pdo = koneksi_pdo();

$summary = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status_adopsi = 'Tersedia'), 0) AS tersedia,
            COALESCE(SUM(status_adopsi = 'Sudah Diadopsi'), 0) AS diadopsi,
            COALESCE(SUM(status_vaksin = 'Sudah Vaksin'), 0) AS vaksin
     FROM hewan_adopsi"
)->fetch();

$total = (int) ($summary['total'] ?? 0);
$totalTersedia = (int) ($summary['tersedia'] ?? 0);
$totalDiadopsi = (int) ($summary['diadopsi'] ?? 0);
$totalVaksin = (int) ($summary['vaksin'] ?? 0);

$stmt = $pdo->query(
    'SELECT id, nama_hewan, jenis, umur, status_vaksin, status_adopsi, foto, created_at
     FROM hewan_adopsi
     ORDER BY created_at DESC, id DESC'
);
$hewanList = $stmt->fetchAll();
$jumlahHewan = count($hewanList);
$adminUsername = (string) ($_SESSION['admin_username'] ?? 'Admin');

$pageTitle = 'Dashboard Admin';
$activeMenu = 'dashboard';

require __DIR__ . '/partials/header.php';
require __DIR__ . '/../partials/flash.php';
?>

<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-950 via-brand-900 to-teal-700 p-6 shadow-soft sm:p-8">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -bottom-16 left-1/3 h-56 w-56 rounded-full bg-amber-300/10 blur-2xl"></div>
        <svg class="absolute right-6 top-4 h-32 w-32 text-white/5" viewBox="0 0 24 24" fill="currentColor">
            <ellipse cx="6.3" cy="9.2" rx="1.8" ry="2.4"/>
            <ellipse cx="10.2" cy="6.6" rx="1.8" ry="2.5"/>
            <ellipse cx="14.4" cy="6.9" rx="1.8" ry="2.5"/>
            <ellipse cx="18" cy="9.8" rx="1.8" ry="2.3"/>
            <path d="M12.2 11.2c-2.7 0-5.5 2.2-5.5 4.9 0 2 1.5 3.2 3.3 3.2 1 0 1.6-.4 2.2-.4s1.2.4 2.2.4c1.8 0 3.3-1.2 3.3-3.2 0-2.7-2.8-4.9-5.5-4.9z"/>
        </svg>
    </div>

    <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-100 ring-1 ring-inset ring-white/15">
                Dashboard Admin
            </span>
            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Selamat datang, <?= e($adminUsername) ?>.</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-brand-100/80">
                Kelola profil hewan, perbarui status adopsi, dan pastikan informasi di halaman publik selalu akurat.
            </p>
        </div>
        <a href="tambah.php" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-amber-400 px-5 py-3 text-sm font-bold text-slate-900 shadow-lg shadow-amber-500/20 transition hover:-translate-y-0.5 hover:bg-amber-300">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Hewan
        </a>
    </div>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/70">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Total hewan</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900"><?= $total ?></p>
                <p class="mt-1 text-xs text-slate-400">Seluruh data terdaftar</p>
            </div>
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                </svg>
            </span>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/70">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Tersedia</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-emerald-600"><?= $totalTersedia ?></p>
                <p class="mt-1 text-xs text-slate-400">Menunggu keluarga baru</p>
            </div>
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/70">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Sudah diadopsi</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-amber-600"><?= $totalDiadopsi ?></p>
                <p class="mt-1 text-xs text-slate-400">Sudah punya rumah</p>
            </div>
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
                </svg>
            </span>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/70">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Sudah vaksin</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-sky-600"><?= $totalVaksin ?></p>
                <p class="mt-1 text-xs text-slate-400">Status vaksin lengkap</p>
            </div>
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                </svg>
            </span>
        </div>
    </div>
</div>

<div class="mt-8 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/70">
    <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div>
            <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Daftar Hewan</h2>
            <p class="mt-1 text-xs text-slate-500"><?= $jumlahHewan ?> data hewan terdaftar di shelter.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="../index.php" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
                Pratinjau publik
            </a>
            <a href="tambah.php" class="inline-flex items-center gap-2 rounded-xl bg-brand-700 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-brand-800">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah data
            </a>
        </div>
    </div>

    <?php if ($jumlahHewan === 0): ?>
        <div class="px-6 py-16 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <svg viewBox="0 0 24 24" fill="currentColor" class="h-8 w-8" aria-hidden="true">
                    <ellipse cx="6.3" cy="9.2" rx="1.8" ry="2.4"/>
                    <ellipse cx="10.2" cy="6.6" rx="1.8" ry="2.5"/>
                    <ellipse cx="14.4" cy="6.9" rx="1.8" ry="2.5"/>
                    <ellipse cx="18" cy="9.8" rx="1.8" ry="2.3"/>
                    <path d="M12.2 11.2c-2.7 0-5.5 2.2-5.5 4.9 0 2 1.5 3.2 3.3 3.2 1 0 1.6-.4 2.2-.4s1.2.4 2.2.4c1.8 0 3.3-1.2 3.3-3.2 0-2.7-2.8-4.9-5.5-4.9z"/>
                </svg>
            </span>
            <h3 class="mt-5 text-lg font-bold text-slate-900">Belum ada data hewan</h3>
            <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">Mulai dengan menambahkan data hewan pertama agar tampil di halaman publik.</p>
            <a href="tambah.php" class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-brand-800">
                Tambah hewan sekarang
            </a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80">
                    <tr class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">
                        <th scope="col" class="px-5 py-3.5 sm:px-6">Hewan</th>
                        <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Umur</th>
                        <th scope="col" class="hidden px-5 py-3.5 lg:table-cell">Vaksin</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="hidden px-5 py-3.5 xl:table-cell">Ditambahkan</th>
                        <th scope="col" class="px-5 py-3.5 text-right sm:px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($hewanList as $hewan): ?>
                        <?php
                        $tersedia = $hewan['status_adopsi'] === 'Tersedia';
                        $sudahVaksin = $hewan['status_vaksin'] === 'Sudah Vaksin';
                        ?>
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-slate-100 ring-1 ring-slate-200">
                                        <img
                                            src="<?= e(foto_url($hewan['foto'], '../')) ?>"
                                            alt="Foto <?= e($hewan['nama_hewan']) ?>"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                            data-fallback="../uploads/placeholder.svg"
                                        >
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900"><?= e($hewan['nama_hewan']) ?></p>
                                        <p class="mt-0.5 text-xs text-slate-500"><?= e($hewan['jenis']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden whitespace-nowrap px-5 py-4 text-sm text-slate-600 md:table-cell"><?= e($hewan['umur']) ?></td>
                            <td class="hidden whitespace-nowrap px-5 py-4 lg:table-cell">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= $sudahVaksin ? 'bg-sky-50 text-sky-700 ring-sky-200' : 'bg-amber-50 text-amber-700 ring-amber-200' ?>">
                                    <span class="h-1.5 w-1.5 rounded-full <?= $sudahVaksin ? 'bg-sky-500' : 'bg-amber-500' ?>"></span>
                                    <?= e($hewan['status_vaksin']) ?>
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= $tersedia ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-slate-200' ?>">
                                    <span class="h-1.5 w-1.5 rounded-full <?= $tersedia ? 'bg-emerald-500' : 'bg-slate-400' ?>"></span>
                                    <?= e($hewan['status_adopsi']) ?>
                                </span>
                            </td>
                            <td class="hidden whitespace-nowrap px-5 py-4 text-xs text-slate-500 xl:table-cell"><?= e(tanggal_indonesia((string) $hewan['created_at'])) ?></td>
                            <td class="whitespace-nowrap px-5 py-4 text-right sm:px-6">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="edit.php?id=<?= (int) $hewan['id'] ?>"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-brand-50 hover:text-brand-700"
                                        title="Edit <?= e($hewan['nama_hewan']) ?>"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form
                                        method="post"
                                        action="hapus.php"
                                        class="inline"
                                        data-confirm="Hapus data <?= e($hewan['nama_hewan']) ?>? Foto hewan juga akan dihapus secara permanen."
                                    >
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $hewan['id'] ?>">
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-100" title="Hapus <?= e($hewan['nama_hewan']) ?>">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="mt-6 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4">
    <div class="flex items-start gap-3">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="mt-0.5 h-5 w-5 shrink-0 text-sky-500" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
        </svg>
        <p class="text-xs leading-relaxed text-sky-800">
            Setiap perubahan data, status adopsi, dan foto akan langsung tampil di halaman publik. Pastikan data yang disimpan sudah benar sebelum meninggalkan dashboard.
        </p>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
