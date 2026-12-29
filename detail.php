<?php

require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/koneksi.php';
$pdo = koneksi_pdo();

$id = (int) ($_GET['id'] ?? 0);
$hewan = null;

if ($id > 0) {
    $stmt = $pdo->prepare(
        'SELECT id, nama_hewan, jenis, umur, status_vaksin, status_adopsi, deskripsi, foto, created_at
         FROM hewan_adopsi
         WHERE id = :id
         LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $hewan = $stmt->fetch();
}

if (!$hewan) {
    http_response_code(404);
    $pageTitle = 'Hewan Tidak Ditemukan';
    $pageDescription = 'Profil hewan yang Anda cari tidak ditemukan atau sudah dihapus.';
    $activePage = 'hewan';

    require __DIR__ . '/partials/public_header.php';
    ?>
    <section class="mx-auto flex max-w-3xl flex-col items-center px-4 py-24 text-center sm:px-6 lg:px-8">
        <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-sand-100 text-sand-500">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-10 w-10" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 9h.01M15 9h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </span>
        <p class="mt-6 text-xs font-bold uppercase tracking-[0.24em] text-brand-600">Error 404</p>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Hewan tidak ditemukan</h1>
        <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-600 sm:text-base">
            Profil yang Anda cari mungkin sudah dihapus atau tautannya tidak lagi valid. Silakan kembali ke galeri untuk melihat hewan yang masih menunggu keluarga baru.
        </p>
        <a href="index.php#hewan" class="mt-7 inline-flex items-center gap-2 rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-800">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Kembali ke galeri
        </a>
    </section>
    <?php
    require __DIR__ . '/partials/public_footer.php';
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, nama_hewan, jenis, umur, status_vaksin, status_adopsi, deskripsi, foto, created_at
     FROM hewan_adopsi
     WHERE jenis = :jenis AND id <> :id
     ORDER BY (status_adopsi = 'Tersedia') DESC, created_at DESC
     LIMIT 3"
);
$stmt->execute([
    ':jenis' => $hewan['jenis'],
    ':id' => (int) $hewan['id'],
]);
$hewanLain = $stmt->fetchAll();

$tersedia = $hewan['status_adopsi'] === 'Tersedia';
$sudahVaksin = $hewan['status_vaksin'] === 'Sudah Vaksin';

$pesanWhatsapp = 'Halo PawHaven, saya tertarik untuk mengadopsi ' . $hewan['nama_hewan']
    . ' (ID ' . $hewan['id'] . '). Boleh saya mendapatkan informasi lebih lanjut tentang proses adopsinya?';

$pageTitle = $hewan['nama_hewan'] . ' - Profil Adopsi';
$pageDescription = 'Profil adopsi ' . $hewan['nama_hewan'] . ', ' . $hewan['jenis'] . ' berumur '
    . $hewan['umur'] . ' di PawHaven Shelter. Status: ' . $hewan['status_adopsi'] . '.';
$activePage = 'hewan';

require __DIR__ . '/partials/public_header.php';
?>

<div class="border-b border-slate-200/80 bg-white/60">
    <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
            <a href="index.php" class="transition hover:text-brand-700">Beranda</a>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3 w-3 text-slate-300" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="index.php#hewan" class="transition hover:text-brand-700">Galeri Hewan</a>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3 w-3 text-slate-300" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="font-semibold text-slate-800"><?= e($hewan['nama_hewan']) ?></span>
        </nav>
    </div>
</div>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-7">
            <div class="relative overflow-hidden rounded-[2rem] bg-sand-100 shadow-soft ring-1 ring-slate-200">
                <img
                    src="<?= e(foto_url($hewan['foto'])) ?>"
                    alt="Foto <?= e($hewan['nama_hewan']) ?>"
                    class="h-[22rem] w-full object-cover sm:h-[30rem]"
                    data-fallback="uploads/placeholder.svg"
                >
                <div class="absolute inset-x-0 top-0 flex flex-wrap items-start justify-between gap-3 p-5">
                    <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold shadow-sm ring-1 backdrop-blur <?= $tersedia ? 'bg-emerald-500/95 text-white ring-emerald-300/50' : 'bg-slate-700/90 text-slate-100 ring-white/20' ?>">
                        <span class="h-2 w-2 rounded-full <?= $tersedia ? 'bg-white' : 'bg-slate-300' ?>"></span>
                        <?= e($hewan['status_adopsi']) ?>
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-xs font-bold shadow-sm ring-1 ring-white/60 backdrop-blur <?= $sudahVaksin ? 'text-emerald-700' : 'text-amber-700' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                        </svg>
                        <?= e($hewan['status_vaksin']) ?>
                    </span>
                </div>
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/60 to-transparent p-6 pt-20">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/70">Profil adopsi</p>
                    <p class="mt-1 text-2xl font-extrabold text-white sm:text-3xl"><?= e($hewan['nama_hewan']) ?></p>
                </div>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Jenis hewan</p>
                    <p class="mt-1.5 text-sm font-bold text-slate-900"><?= e($hewan['jenis']) ?></p>
                </div>
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Usia</p>
                    <p class="mt-1.5 text-sm font-bold text-slate-900"><?= e($hewan['umur']) ?></p>
                </div>
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Status vaksin</p>
                    <p class="mt-1.5 text-sm font-bold <?= $sudahVaksin ? 'text-emerald-700' : 'text-amber-700' ?>"><?= e($hewan['status_vaksin']) ?></p>
                </div>
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Terdaftar sejak</p>
                    <p class="mt-1.5 text-sm font-bold text-slate-900"><?= e(tanggal_indonesia((string) $hewan['created_at'])) ?></p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-28">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700"><?= e($hewan['jenis']) ?></span>
                    <span class="rounded-full bg-sand-100 px-3 py-1 text-xs font-bold text-sand-500"><?= e($hewan['umur']) ?></span>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold <?= $tersedia ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                        <span class="h-1.5 w-1.5 rounded-full <?= $tersedia ? 'bg-emerald-500' : 'bg-slate-400' ?>"></span>
                        <?= e($hewan['status_adopsi']) ?>
                    </span>
                </div>

                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Halo, aku <?= e($hewan['nama_hewan']) ?>!</h1>
                <p class="mt-2 text-sm font-medium text-slate-500">Menunggu keluarga baru di PawHaven Shelter</p>

                <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Tentang <?= e($hewan['nama_hewan']) ?></h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($hewan['deskripsi']) ?></p>
                </div>

                <?php if ($tersedia): ?>
                    <div class="mt-5 rounded-3xl bg-gradient-to-br from-brand-900 to-teal-700 p-6 text-white shadow-soft">
                        <div class="flex items-start gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-extrabold">Tertarik mengadopsi?</h2>
                                <p class="mt-1 text-sm leading-relaxed text-brand-100/85">
                                    Hubungi pengurus untuk bertanya, menjadwalkan kunjungan, dan memulai proses wawancara adopsi.
                                </p>
                            </div>
                        </div>
                        <a
                            href="<?= e(tautan_whatsapp($pesanWhatsapp)) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full bg-amber-400 px-5 py-3 text-sm font-bold text-slate-900 transition hover:bg-amber-300"
                        >
                            <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Ajukan Adopsi via WhatsApp
                        </a>
                        <p class="mt-3 text-center text-[11px] text-brand-200/70">Tidak ada biaya adopsi. Calon adopter akan mengikuti wawancara singkat.</p>
                    </div>
                <?php else: ?>
                    <div class="mt-5 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">Sudah menemukan rumah</h2>
                                <p class="mt-1 text-sm leading-relaxed text-slate-500">
                                    <?= e($hewan['nama_hewan']) ?> sudah diadopsi oleh keluarga yang penuh kasih. Lihat hewan lain yang masih menunggu kesempatan yang sama.
                                </p>
                            </div>
                        </div>
                        <a href="index.php?status=Tersedia#hewan" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-800">
                            Lihat hewan yang tersedia
                        </a>
                    </div>
                <?php endif; ?>

                <a href="index.php#hewan" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali ke galeri
                </a>
            </div>
        </div>
    </div>
</section>

<?php if (count($hewanLain) > 0): ?>
    <section class="border-t border-slate-200/80 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Masih menunggu</span>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Hewan <?= e($hewan['jenis']) ?> lainnya</h2>
                </div>
                <a href="index.php?jenis=<?= e(urlencode((string) $hewan['jenis'])) ?>#hewan" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800">
                    Lihat semua
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($hewanLain as $lain): ?>
                    <?php $lainTersedia = $lain['status_adopsi'] === 'Tersedia'; ?>
                    <a
                        href="detail.php?id=<?= (int) $lain['id'] ?>"
                        class="group flex items-center gap-4 rounded-2xl bg-sand-50 p-4 ring-1 ring-slate-200/80 transition hover:-translate-y-0.5 hover:bg-white hover:shadow-lg"
                    >
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-sand-100">
                            <img
                                src="<?= e(foto_url($lain['foto'])) ?>"
                                alt="Foto <?= e($lain['nama_hewan']) ?>"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                                data-fallback="uploads/placeholder.svg"
                            >
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="truncate text-base font-extrabold text-slate-900 group-hover:text-brand-700"><?= e($lain['nama_hewan']) ?></h3>
                                <span class="h-2 w-2 shrink-0 rounded-full <?= $lainTersedia ? 'bg-emerald-500' : 'bg-slate-400' ?>" title="<?= e($lain['status_adopsi']) ?>"></span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500"><?= e($lain['jenis']) ?> &middot; <?= e($lain['umur']) ?></p>
                            <p class="mt-2 text-[11px] font-semibold <?= $lainTersedia ? 'text-emerald-700' : 'text-slate-500' ?>"><?= e($lain['status_adopsi']) ?></p>
                        </div>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-brand-600" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/partials/public_footer.php'; ?>
