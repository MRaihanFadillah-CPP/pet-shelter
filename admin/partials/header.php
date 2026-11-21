<?php

require_once __DIR__ . '/../../config/helpers.php';
ensure_session();

if (empty($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Akses ditolak.');
}

$pageTitle = $pageTitle ?? 'Dashboard Admin';
$activeMenu = $activeMenu ?? 'dashboard';
$adminUsername = (string) ($_SESSION['admin_username'] ?? 'Admin');
$adminInitial = function_exists('mb_strtoupper')
    ? mb_strtoupper(mb_substr($adminUsername, 0, 1))
    : strtoupper(substr($adminUsername, 0, 1));

$menuClass = static function (string $key) use ($activeMenu): string {
    if ($activeMenu === $key) {
        return 'bg-brand-50 text-brand-700';
    }

    return 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?> &middot; Admin <?= e(APP_NAME) ?></title>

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
                        soft: '0 24px 60px -28px rgba(15, 118, 110, 0.45)'
                    }
                }
            }
        };
    </script>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="index.php" class="flex items-center gap-3" aria-label="Dashboard <?= e(APP_NAME) ?>">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-800 text-white shadow-md shadow-brand-600/20">
                <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                    <ellipse cx="6.3" cy="9.2" rx="1.8" ry="2.4"/>
                    <ellipse cx="10.2" cy="6.6" rx="1.8" ry="2.5"/>
                    <ellipse cx="14.4" cy="6.9" rx="1.8" ry="2.5"/>
                    <ellipse cx="18" cy="9.8" rx="1.8" ry="2.3"/>
                    <path d="M12.2 11.2c-2.7 0-5.5 2.2-5.5 4.9 0 2 1.5 3.2 3.3 3.2 1 0 1.6-.4 2.2-.4s1.2.4 2.2.4c1.8 0 3.3-1.2 3.3-3.2 0-2.7-2.8-4.9-5.5-4.9z"/>
                </svg>
            </span>
            <span class="flex flex-col leading-none">
                <span class="text-base font-extrabold tracking-tight text-slate-900">PawHaven</span>
                <span class="mt-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-brand-600">Admin Panel</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi admin">
            <a href="index.php" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition <?= $menuClass('dashboard') ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                </svg>
                Dashboard
            </a>
            <a href="tambah.php" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition <?= $menuClass('tambah') ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Hewan
            </a>
            <a href="../index.php" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
                Lihat Situs
            </a>
        </nav>

        <div class="flex items-center gap-2">
            <div class="hidden items-center gap-2.5 rounded-full border border-slate-200 bg-slate-50 py-1.5 pl-1.5 pr-3 sm:flex">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white"><?= e($adminInitial) ?></span>
                <div class="leading-tight">
                    <p class="text-[10px] font-medium text-slate-400">Masuk sebagai</p>
                    <p class="text-xs font-bold text-slate-700"><?= e($adminUsername) ?></p>
                </div>
            </div>
            <a href="../auth/logout.php" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600" title="Logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                </svg>
                <span class="hidden sm:inline">Logout</span>
            </a>
        </div>
    </div>

    <div class="border-t border-slate-100 md:hidden">
        <nav class="mx-auto flex max-w-7xl items-center gap-1 overflow-x-auto px-4 py-2" aria-label="Navigasi admin mobile">
            <a href="index.php" class="whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-semibold transition <?= $menuClass('dashboard') ?>">Dashboard</a>
            <a href="tambah.php" class="whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-semibold transition <?= $menuClass('tambah') ?>">Tambah Hewan</a>
            <a href="../index.php" target="_blank" rel="noopener noreferrer" class="whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">Lihat Situs</a>
        </nav>
    </div>
</header>

<main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
