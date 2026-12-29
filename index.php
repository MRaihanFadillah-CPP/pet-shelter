<?php

require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/koneksi.php';
$pdo = koneksi_pdo();

$search = trim((string) ($_GET['q'] ?? ''));
$jenis = trim((string) ($_GET['jenis'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));

$jenisValid = ['Kucing', 'Anjing', 'Lainnya'];
$statusValid = ['Tersedia', 'Sudah Diadopsi'];

if (!in_array($jenis, $jenisValid, true)) {
    $jenis = '';
}
if (!in_array($status, $statusValid, true)) {
    $status = '';
}
if (panjang_teks($search) > 100) {
    $search = function_exists('mb_substr') ? mb_substr($search, 0, 100) : substr($search, 0, 100);
}

$sql = 'SELECT id, nama_hewan, jenis, umur, status_vaksin, status_adopsi, deskripsi, foto, created_at
        FROM hewan_adopsi
        WHERE 1 = 1';
$params = [];

if ($search !== '') {
    $sql .= ' AND nama_hewan LIKE :search';
    $params[':search'] = '%' . $search . '%';
}
if ($jenis !== '') {
    $sql .= ' AND jenis = :jenis';
    $params[':jenis'] = $jenis;
}
if ($status !== '') {
    $sql .= ' AND status_adopsi = :status';
    $params[':status'] = $status;
}

$sql .= " ORDER BY (status_adopsi = 'Tersedia') DESC, created_at DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$hewanList = $stmt->fetchAll();

$summary = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status_adopsi = 'Tersedia'), 0) AS tersedia,
            COALESCE(SUM(status_adopsi = 'Sudah Diadopsi'), 0) AS diadopsi
     FROM hewan_adopsi"
)->fetch();

$total = (int) ($summary['total'] ?? 0);
$totalTersedia = (int) ($summary['tersedia'] ?? 0);
$totalDiadopsi = (int) ($summary['diadopsi'] ?? 0);

$adaFilter = $search !== '' || $jenis !== '' || $status !== '';
$jumlahHasil = count($hewanList);

$pageTitle = 'Adopsi Hewan Peliharaan';
$pageDescription = 'Temukan kucing dan anjing yang menunggu keluarga baru di PawHaven Shelter. Cari berdasarkan nama, jenis, dan status adopsi.';
$activePage = 'beranda';

require __DIR__ . '/partials/public_header.php';
?>

<section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-teal-800">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-brand-500/20 blur-3xl"></div>
        <div class="absolute -right-16 bottom-0 h-80 w-80 rounded-full bg-amber-400/10 blur-3xl"></div>
        <svg class="absolute right-8 top-10 h-40 w-40 text-white/5 sm:h-56 sm:w-56" viewBox="0 0 24 24" fill="currentColor">
            <ellipse cx="6.3" cy="9.2" rx="1.8" ry="2.4"/>
            <ellipse cx="10.2" cy="6.6" rx="1.8" ry="2.5"/>
            <ellipse cx="14.4" cy="6.9" rx="1.8" ry="2.5"/>
            <ellipse cx="18" cy="9.8" rx="1.8" ry="2.3"/>
            <path d="M12.2 11.2c-2.7 0-5.5 2.2-5.5 4.9 0 2 1.5 3.2 3.3 3.2 1 0 1.6-.4 2.2-.4s1.2.4 2.2.4c1.8 0 3.3-1.2 3.3-3.2 0-2.7-2.8-4.9-5.5-4.9z"/>
        </svg>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 pb-20 pt-14 sm:px-6 sm:pb-24 sm:pt-20 lg:px-8 lg:pb-28">
        <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-10">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-brand-100 ring-1 ring-inset ring-white/15">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-300"></span>
                    </span>
                    Shelter adopsi hewan terpercaya
                </span>

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Setiap hewan berhak punya <span class="text-amber-300">rumah</span> yang penuh kasih.
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-brand-100/85 sm:text-lg">
                    PawHaven Shelter merawat kucing dan anjing terlantar, lalu mempertemukan mereka dengan keluarga yang tepat. Adopsi bukan sekadar memberi tempat tinggal, tetapi memulai cerita baru bersama.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#hewan" class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-6 py-3 text-sm font-bold text-slate-900 shadow-lg shadow-amber-500/20 transition hover:-translate-y-0.5 hover:bg-amber-300">
                        Lihat Hewan
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                    <a href="#cara-adopsi" class="inline-flex items-center gap-2 rounded-full bg-white/10 px-6 py-3 text-sm font-semibold text-white ring-1 ring-inset ring-white/20 transition hover:bg-white/15">
                        Cara Adopsi
                    </a>
                </div>

                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-3">
                    <div class="rounded-2xl bg-white/5 px-4 py-3.5 ring-1 ring-inset ring-white/10">
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-brand-200">Total hewan</dt>
                        <dd class="mt-1.5 text-2xl font-extrabold text-white"><?= $total ?></dd>
                    </div>
                    <div class="rounded-2xl bg-white/5 px-4 py-3.5 ring-1 ring-inset ring-white/10">
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-brand-200">Tersedia</dt>
                        <dd class="mt-1.5 text-2xl font-extrabold text-emerald-300"><?= $totalTersedia ?></dd>
                    </div>
                    <div class="rounded-2xl bg-white/5 px-4 py-3.5 ring-1 ring-inset ring-white/10">
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-brand-200">Diadopsi</dt>
                        <dd class="mt-1.5 text-2xl font-extrabold text-amber-300"><?= $totalDiadopsi ?></dd>
                    </div>
                </dl>
            </div>

            <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                <div class="absolute -right-4 -top-6 h-32 w-32 rounded-full bg-amber-300/20 blur-2xl" aria-hidden="true"></div>

                <div class="relative overflow-hidden rounded-[2rem] border-[10px] border-white/10 bg-white/5 shadow-2xl">
                    <img
                        src="uploads/kucing-oreo.svg"
                        alt="Ilustrasi kucing hitam putih bernama Oreo"
                        class="h-80 w-full object-cover sm:h-[26rem]"
                        data-fallback="uploads/placeholder.svg"
                    >
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-950/70 to-transparent p-6 pt-16">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-200">Sedang menunggu</p>
                        <p class="mt-1 text-xl font-bold text-white">Oreo &amp; teman-temannya</p>
                    </div>
                </div>

                <div class="floaty absolute -bottom-8 -left-3 w-36 overflow-hidden rounded-3xl border-4 border-brand-950/40 shadow-xl sm:-left-8 sm:w-48">
                    <img
                        src="uploads/anjing-coco.svg"
                        alt="Ilustrasi anjing keemasan bernama Coco"
                        class="h-28 w-full object-cover sm:h-36"
                        data-fallback="uploads/placeholder.svg"
                    >
                </div>

                <div class="floaty floaty-delay absolute -right-2 bottom-12 rounded-2xl bg-white px-4 py-3 shadow-xl sm:-right-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Status shelter</p>
                            <p class="text-sm font-bold text-slate-800">Buka setiap hari</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="hewan" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Galeri adopsi</span>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Temukan sahabat berbulu Anda</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                Gunakan pencarian dan filter untuk menemukan hewan yang paling cocok dengan keluarga Anda. Klik kartu untuk melihat profil lengkapnya.
            </p>
        </div>
        <div class="inline-flex w-fit items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">
            <span class="h-2 w-2 rounded-full bg-brand-500"></span>
            <?= $jumlahHasil ?> hewan ditemukan
        </div>
    </div>

    <div class="mt-8 rounded-3xl bg-white p-5 shadow-soft ring-1 ring-slate-200/80 sm:p-6">
        <form method="get" action="index.php#hewan" class="grid gap-4 md:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-5">
                <label for="q" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Cari nama hewan</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </span>
                    <input
                        type="search"
                        id="q"
                        name="q"
                        value="<?= e($search) ?>"
                        maxlength="100"
                        placeholder="Contoh: Oreo"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                    >
                </div>
            </div>

            <div class="lg:col-span-2">
                <label for="jenis" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</label>
                <div class="relative">
                    <select
                        id="jenis"
                        name="jenis"
                        class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 py-3 pl-4 pr-10 text-sm text-slate-800 outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                    >
                        <option value="">Semua jenis</option>
                        <option value="Kucing" <?= $jenis === 'Kucing' ? 'selected' : '' ?>>Kucing</option>
                        <option value="Anjing" <?= $jenis === 'Anjing' ? 'selected' : '' ?>>Anjing</option>
                        <option value="Lainnya" <?= $jenis === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </span>
                </div>
            </div>

            <div class="lg:col-span-2">
                <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Status adopsi</label>
                <div class="relative">
                    <select
                        id="status"
                        name="status"
                        class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 py-3 pl-4 pr-10 text-sm text-slate-800 outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                    >
                        <option value="">Semua status</option>
                        <option value="Tersedia" <?= $status === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Sudah Diadopsi" <?= $status === 'Sudah Diadopsi' ? 'selected' : '' ?>>Sudah Diadopsi</option>
                    </select>
                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </span>
                </div>
            </div>

            <div class="flex gap-2 lg:col-span-3">
                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-200">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    Cari Hewan
                </button>
                <?php if ($adaFilter): ?>
                    <a href="index.php#hewan" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50" title="Reset pencarian dan filter">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span class="sr-only">Reset filter</span>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($adaFilter): ?>
            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500">
                <span class="font-semibold text-slate-600">Filter aktif:</span>
                <?php if ($search !== ''): ?>
                    <span class="rounded-full bg-brand-50 px-3 py-1 font-medium text-brand-700">Nama: <?= e($search) ?></span>
                <?php endif; ?>
                <?php if ($jenis !== ''): ?>
                    <span class="rounded-full bg-brand-50 px-3 py-1 font-medium text-brand-700">Jenis: <?= e($jenis) ?></span>
                <?php endif; ?>
                <?php if ($status !== ''): ?>
                    <span class="rounded-full bg-brand-50 px-3 py-1 font-medium text-brand-700">Status: <?= e($status) ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($jumlahHasil > 0): ?>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($hewanList as $hewan): ?>
                <?php
                $tersedia = $hewan['status_adopsi'] === 'Tersedia';
                $sudahVaksin = $hewan['status_vaksin'] === 'Sudah Vaksin';
                ?>
                <a
                    href="detail.php?id=<?= (int) $hewan['id'] ?>"
                    class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80 transition duration-300 hover:-translate-y-1 hover:shadow-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-200"
                >
                    <div class="relative aspect-[4/3] overflow-hidden bg-sand-100">
                        <img
                            src="<?= e(foto_url($hewan['foto'])) ?>"
                            alt="Foto <?= e($hewan['nama_hewan']) ?>"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy"
                            data-fallback="uploads/placeholder.svg"
                        >
                        <div class="absolute inset-x-0 top-0 flex flex-wrap items-start justify-between gap-2 p-4">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-bold shadow-sm ring-1 backdrop-blur <?= $tersedia ? 'bg-emerald-500/95 text-white ring-emerald-300/50' : 'bg-slate-700/90 text-slate-100 ring-white/20' ?>">
                                <span class="h-1.5 w-1.5 rounded-full <?= $tersedia ? 'bg-white' : 'bg-slate-300' ?>"></span>
                                <?= e($hewan['status_adopsi']) ?>
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-bold shadow-sm ring-1 ring-white/60 backdrop-blur <?= $sudahVaksin ? 'text-emerald-700' : 'text-amber-700' ?>">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                </svg>
                                <?= e($hewan['status_vaksin']) ?>
                            </span>
                        </div>
                        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-slate-950/45 to-transparent"></div>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-extrabold tracking-tight text-slate-900 transition group-hover:text-brand-700"><?= e($hewan['nama_hewan']) ?></h3>
                                <p class="mt-1 flex items-center gap-2 text-sm text-slate-500">
                                    <span><?= e($hewan['jenis']) ?></span>
                                    <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                    <span><?= e($hewan['umur']) ?></span>
                                </p>
                            </div>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sand-100 text-sand-500 transition group-hover:bg-brand-50 group-hover:text-brand-600">
                                <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4" aria-hidden="true">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </span>
                        </div>

                        <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-slate-600"><?= e($hewan['deskripsi']) ?></p>

                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4">
                            <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Lihat profil</span>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-sand-100 text-sand-500">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-8 w-8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
            </span>
            <h3 class="mt-5 text-xl font-bold text-slate-900">Belum ada hewan yang cocok</h3>
            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                Coba gunakan kata kunci lain atau reset filter untuk melihat seluruh hewan yang sedang menunggu keluarga baru.
            </p>
            <a href="index.php#hewan" class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                Reset pencarian
            </a>
        </div>
    <?php endif; ?>
</section>

<section id="cara-adopsi" class="scroll-mt-24 bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Alur adopsi</span>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Tiga langkah menuju rumah baru</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                Proses adopsi dibuat sederhana dan transparan agar hewan serta calon keluarga sama-sama nyaman.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <div class="relative rounded-3xl border border-slate-200 bg-sand-50 p-6">
                <span class="text-4xl font-extrabold text-brand-200">01</span>
                <div class="mt-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-brand-600 shadow-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-6 w-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-bold text-slate-900">Pilih hewan</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Telusuri galeri dan baca profil hewan dengan saksama. Sesuaikan dengan kondisi rumah dan waktu Anda.</p>
            </div>

            <div class="relative rounded-3xl border border-slate-200 bg-sand-50 p-6">
                <span class="text-4xl font-extrabold text-brand-200">02</span>
                <div class="mt-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-brand-600 shadow-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-6 w-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-bold text-slate-900">Hubungi &amp; wawancara</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Hubungi pengurus melalui WhatsApp untuk menjadwalkan kunjungan dan wawancara singkat seputar rencana adopsi.</p>
            </div>

            <div class="relative rounded-3xl border border-slate-200 bg-sand-50 p-6">
                <span class="text-4xl font-extrabold text-brand-200">03</span>
                <div class="mt-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-brand-600 shadow-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-6 w-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-bold text-slate-900">Bawa pulang</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Setelah disetujui, siapkan perlengkapan dasar dan bawa sahabat baru Anda pulang dengan penuh tanggung jawab.</p>
            </div>
        </div>

        <div class="mt-12 overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-teal-700 px-6 py-10 sm:px-10">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <h3 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Masih ragu memilih?</h3>
                    <p class="mt-2 text-sm leading-relaxed text-brand-100/85 sm:text-base">Tim kami siap membantu merekomendasikan hewan yang sesuai dengan gaya hidup dan kondisi rumah Anda.</p>
                </div>
                <a
                    href="<?= e(tautan_whatsapp('Halo PawHaven, saya ingin berkonsultasi sebelum mengadopsi hewan.')) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-brand-800 shadow-lg transition hover:-translate-y-0.5 hover:bg-brand-50"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Tanya via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
    <div class="grid items-center gap-12 lg:grid-cols-2">
        <div class="relative order-2 lg:order-1">
            <div class="overflow-hidden rounded-[2rem] bg-sand-100 ring-1 ring-slate-200">
                <img
                    src="uploads/kucing-mochi.svg"
                    alt="Ilustrasi kucing oranye bernama Mochi"
                    class="h-80 w-full object-cover sm:h-[28rem]"
                    loading="lazy"
                    data-fallback="uploads/placeholder.svg"
                >
            </div>
            <div class="absolute -bottom-5 left-5 right-5 rounded-2xl bg-white p-4 shadow-xl ring-1 ring-slate-100 sm:left-8 sm:right-auto sm:w-72">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-50 text-brand-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Peduli sejak 2020</p>
                        <p class="text-xs text-slate-500">Lebih dari 180 hewan telah diadopsi.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="order-1 lg:order-2">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Tentang kami</span>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Bukan sekadar shelter, tetapi rumah singgah.</h2>
            <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                PawHaven Shelter adalah komunitas relawan yang merawat hewan terlantar, memberikan pemeriksaan kesehatan awal, serta mencarikan keluarga yang bertanggung jawab. Setiap hewan yang kami rawat mendapat tempat aman, makanan, dan perhatian sampai hari adopsinya tiba.
            </p>

            <ul class="mt-6 space-y-4">
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Pendampingan proses adopsi</p>
                        <p class="text-sm text-slate-500">Kami membantu dari pemilihan hewan hingga adaptasi di rumah baru.</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Informasi kesehatan yang jelas</p>
                        <p class="text-sm text-slate-500">Status vaksin dan catatan kesehatan ditampilkan secara terbuka.</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Edukasi perawatan hewan</p>
                        <p class="text-sm text-slate-500">Panduan dasar merawat hewan untuk pemilik baru.</p>
                    </div>
                </li>
            </ul>

            <a href="index.php#hewan" class="mt-8 inline-flex items-center gap-2 rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-brand-800">
                Mulai cari hewan
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/public_footer.php'; ?>
