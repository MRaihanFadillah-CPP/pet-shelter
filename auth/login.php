<?php

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/koneksi.php';
$pdo = koneksi_pdo();

ensure_session();

if (!empty($_SESSION['admin_id'])) {
    redirect('../admin/index.php');
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Sesi form telah kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '') {
            $errors[] = 'Username wajib diisi.';
        } elseif (panjang_teks($username) > 50) {
            $errors[] = 'Username maksimal 50 karakter.';
        }

        if ($password === '') {
            $errors[] = 'Password wajib diisi.';
        }

        if (count($errors) === 0) {
            $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, (string) $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['admin_username'] = (string) $admin['username'];
                $_SESSION['login_at'] = time();

                set_flash('success', 'Selamat datang kembali, ' . $admin['username'] . '.');
                redirect('../admin/index.php');
            }

            $errors[] = 'Username atau password salah. Periksa kembali data login Anda.';
        }
    }
}

$pageTitle = 'Login Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?> &middot; <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e'
                        },
                        sand: {
                            50: '#fdfaf5',
                            100: '#faf3e7',
                            200: '#f3e5ce',
                            300: '#e9d2ac',
                            400: '#dbb77f',
                            500: '#c99a55'
                        }
                    },
                    boxShadow: {
                        soft: '0 30px 80px -35px rgba(15, 118, 110, 0.5)'
                    }
                }
            }
        };
    </script>
</head>
<body class="min-h-screen bg-sand-50 font-sans text-slate-800 antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-24 top-0 h-72 w-72 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-amber-200/40 blur-3xl"></div>
    </div>

    <div class="relative mx-auto flex min-h-screen max-w-6xl flex-col px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex items-center justify-between">
            <a href="../index.php" class="flex items-center gap-3" aria-label="<?= e(APP_NAME) ?> - Beranda">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-800 text-white shadow-lg shadow-brand-600/25">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6" aria-hidden="true">
                        <ellipse cx="6.3" cy="9.2" rx="1.8" ry="2.4"/>
                        <ellipse cx="10.2" cy="6.6" rx="1.8" ry="2.5"/>
                        <ellipse cx="14.4" cy="6.9" rx="1.8" ry="2.5"/>
                        <ellipse cx="18" cy="9.8" rx="1.8" ry="2.3"/>
                        <path d="M12.2 11.2c-2.7 0-5.5 2.2-5.5 4.9 0 2 1.5 3.2 3.3 3.2 1 0 1.6-.4 2.2-.4s1.2.4 2.2.4c1.8 0 3.3-1.2 3.3-3.2 0-2.7-2.8-4.9-5.5-4.9z"/>
                    </svg>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="text-lg font-extrabold tracking-tight text-slate-900">PawHaven</span>
                    <span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-brand-600">Pet Shelter</span>
                </span>
            </a>
            <a href="../index.php" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white/80 px-4 py-2 text-xs font-semibold text-slate-600 shadow-sm backdrop-blur transition hover:bg-white hover:text-brand-700">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Halaman Publik
            </a>
        </header>

        <main class="flex flex-1 items-center justify-center py-10">
            <div class="grid w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white shadow-soft ring-1 ring-slate-200/70 lg:grid-cols-2">
                <div class="p-6 sm:p-10">
                    <div class="mx-auto max-w-md">
                        <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                            Area Administrator
                        </span>
                        <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">Masuk ke dashboard</h1>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            Kelola data hewan, perbarui status adopsi, dan pantau hewan yang sedang menunggu keluarga baru.
                        </p>

                        <?php require __DIR__ . '/../partials/flash.php'; ?>

                        <?php if (count($errors) > 0): ?>
                            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-700" role="alert">
                                <div class="flex items-start gap-3">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-8.47 14.14A1.5 1.5 0 003.11 20.25h17.78a1.5 1.5 0 001.29-2.25L13.71 3.86a1.5 1.5 0 00-2.42 0z"/>
                                    </svg>
                                    <ul class="list-inside list-disc space-y-1">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= e($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="login.php" class="space-y-5" novalidate>
                            <?= csrf_field() ?>

                            <div>
                                <label for="username" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">Username</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 1115 0v.75H4.5v-.75z"/>
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        id="username"
                                        name="username"
                                        value="<?= e($username) ?>"
                                        required
                                        maxlength="50"
                                        autocomplete="username"
                                        autofocus
                                        placeholder="Masukkan username"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                                    >
                                </div>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Password</label>
                                    <span class="text-[11px] text-slate-400">Case sensitive</span>
                                </div>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                        </svg>
                                    </span>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-12 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                                    >
                                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-slate-400 transition hover:text-brand-600" aria-label="Tampilkan password">
                                        <svg id="eyeIconOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <svg id="eyeIconClosed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden h-5 w-5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/20 transition hover:-translate-y-0.5 hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-200">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                                </svg>
                                Masuk ke Dashboard
                            </button>
                        </form>

                        <div class="mt-6 rounded-2xl border border-sand-200 bg-sand-50 p-4">
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-sand-500 ring-1 ring-sand-200">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                                    </svg>
                                </span>
                                <div class="text-xs leading-relaxed text-slate-600">
                                    <p class="font-bold text-slate-800">Akun demo</p>
                                    <p class="mt-1">Username: <code class="rounded bg-white px-1.5 py-0.5 font-semibold text-brand-700">admin</code></p>
                                    <p>Password: <code class="rounded bg-white px-1.5 py-0.5 font-semibold text-brand-700">admin123</code></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-teal-700 lg:block">
                    <div class="absolute inset-0 opacity-20" aria-hidden="true">
                        <div class="absolute -left-10 top-10 h-48 w-48 rounded-full border border-white/40"></div>
                        <div class="absolute bottom-16 right-0 h-64 w-64 rounded-full border border-white/30"></div>
                    </div>

                    <div class="relative flex h-full flex-col justify-between p-10">
                        <div>
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-brand-100 ring-1 ring-inset ring-white/15">
                                PawHaven Admin
                            </span>
                            <h2 class="mt-6 text-3xl font-extrabold leading-tight text-white">Satu dashboard untuk setiap ekor yang menunggu.</h2>
                            <p class="mt-3 text-sm leading-relaxed text-brand-100/80">
                                Perbarui profil, unggah foto terbaru, dan tandai hewan yang sudah menemukan rumah barunya.
                            </p>
                        </div>

                        <div class="relative mx-auto w-full max-w-xs">
                            <div class="overflow-hidden rounded-[1.75rem] border-8 border-white/10 bg-white/5 shadow-2xl">
                                <img src="../uploads/kucing-mochi.svg" alt="Ilustrasi kucing oranye" class="h-64 w-full object-cover">
                            </div>
                            <div class="absolute -bottom-4 -right-3 rounded-2xl bg-white px-4 py-3 shadow-xl">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Data hewan</p>
                                <p class="mt-0.5 text-sm font-extrabold text-slate-900">Terkelola rapi</p>
                            </div>
                        </div>

                        <p class="text-xs leading-relaxed text-brand-200/70">
                            Pastikan data hewan selalu diperbarui agar pengunjung mendapatkan informasi adopsi yang akurat.
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="flex flex-col items-center justify-between gap-2 py-4 text-center text-xs text-slate-400 sm:flex-row">
            <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?></p>
            <p>Halaman khusus administrator.</p>
        </footer>
    </div>

    <script>
        (function () {
            const toggle = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');

            if (!toggle || !password) {
                return;
            }

            toggle.addEventListener('click', function () {
                const show = password.type === 'password';
                password.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');

                if (eyeOpen && eyeClosed) {
                    eyeOpen.classList.toggle('hidden', show);
                    eyeClosed.classList.toggle('hidden', !show);
                }
            });
        })();
    </script>
</body>
</html>
