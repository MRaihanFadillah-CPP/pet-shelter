</main>

<footer class="mt-24 border-t border-slate-200 bg-slate-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="index.php" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-400 to-brand-700 text-white">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6" aria-hidden="true">
                            <ellipse cx="6.3" cy="9.2" rx="1.8" ry="2.4"/>
                            <ellipse cx="10.2" cy="6.6" rx="1.8" ry="2.5"/>
                            <ellipse cx="14.4" cy="6.9" rx="1.8" ry="2.5"/>
                            <ellipse cx="18" cy="9.8" rx="1.8" ry="2.3"/>
                            <path d="M12.2 11.2c-2.7 0-5.5 2.2-5.5 4.9 0 2 1.5 3.2 3.3 3.2 1 0 1.6-.4 2.2-.4s1.2.4 2.2.4c1.8 0 3.3-1.2 3.3-3.2 0-2.7-2.8-4.9-5.5-4.9z"/>
                        </svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-lg font-extrabold tracking-tight text-white">PawHaven</span>
                        <span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-brand-300">Pet Shelter</span>
                    </span>
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-slate-400">
                    Rumah singgah bagi hewan peliharaan yang membutuhkan keluarga baru. Kami percaya setiap hewan berhak mendapatkan rumah yang aman, penuh kasih, dan bertanggung jawab.
                </p>
                <div class="mt-6 flex items-center gap-3">
                    <a href="https://wa.me/<?= e(APP_WA_NUMBER) ?>" target="_blank" rel="noopener noreferrer" class="flex h-10 w-10 items-center justify-center rounded-full bg-white/5 text-slate-300 transition hover:bg-brand-600 hover:text-white" aria-label="WhatsApp PawHaven">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </a>
                    <a href="mailto:<?= e(APP_EMAIL) ?>" class="flex h-10 w-10 items-center justify-center rounded-full bg-white/5 text-slate-300 transition hover:bg-brand-600 hover:text-white" aria-label="Email PawHaven">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                    </a>
                    <a href="tel:+<?= e(APP_WA_NUMBER) ?>" class="flex h-10 w-10 items-center justify-center rounded-full bg-white/5 text-slate-300 transition hover:bg-brand-600 hover:text-white" aria-label="Telepon PawHaven">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Navigasi</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="index.php" class="transition hover:text-brand-300">Beranda</a></li>
                    <li><a href="index.php#hewan" class="transition hover:text-brand-300">Daftar Hewan</a></li>
                    <li><a href="index.php#cara-adopsi" class="transition hover:text-brand-300">Cara Adopsi</a></li>
                    <li><a href="index.php#tentang" class="transition hover:text-brand-300">Tentang Kami</a></li>
                    <li><a href="auth/login.php" class="transition hover:text-brand-300">Login Admin</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Kontak</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li class="flex gap-3">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        <span><?= e(APP_ADDRESS) ?></span>
                    </li>
                    <li class="flex gap-3">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        <a href="mailto:<?= e(APP_EMAIL) ?>" class="transition hover:text-brand-300"><?= e(APP_EMAIL) ?></a>
                    </li>
                    <li class="flex gap-3">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                        </svg>
                        <a href="tel:+<?= e(APP_WA_NUMBER) ?>" class="transition hover:text-brand-300"><?= e(APP_PHONE) ?></a>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Jam Kunjung</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                        <span>Senin - Jumat</span>
                        <span class="font-medium text-slate-200">09.00 - 17.00</span>
                    </li>
                    <li class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                        <span>Sabtu</span>
                        <span class="font-medium text-slate-200">09.00 - 15.00</span>
                    </li>
                    <li class="flex items-center justify-between gap-4">
                        <span>Minggu</span>
                        <span class="font-medium text-amber-300">Tutup</span>
                    </li>
                </ul>
                <p class="mt-4 text-xs leading-relaxed text-slate-500">Kunjungan adopsi disarankan membuat janji terlebih dahulu melalui WhatsApp.</p>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Seluruh hak cipta dilindungi.</p>
            <p>Dibuat untuk tugas akhir Pemrograman Web Dasar.</p>
        </div>
    </div>
</footer>

<script>
    (function () {
        const menuButton = document.getElementById('mobileMenuButton');
        const menu = document.getElementById('mobileMenu');
        const iconOpen = document.getElementById('mobileMenuIconOpen');
        const iconClose = document.getElementById('mobileMenuIconClose');

        if (menuButton && menu) {
            menuButton.addEventListener('click', function () {
                const willOpen = menu.classList.contains('hidden');
                menu.classList.toggle('hidden');
                menuButton.setAttribute('aria-expanded', String(willOpen));

                if (iconOpen && iconClose) {
                    iconOpen.classList.toggle('hidden', willOpen);
                    iconClose.classList.toggle('hidden', !willOpen);
                }
            });
        }

        document.querySelectorAll('img[data-fallback]').forEach(function (image) {
            image.addEventListener('error', function () {
                const fallback = image.getAttribute('data-fallback');

                if (fallback && image.getAttribute('src') !== fallback) {
                    image.setAttribute('src', fallback);
                }
            });
        });
    })();
</script>
</body>
</html>
