<?php

require_once __DIR__ . '/../config/helpers.php';

$pageTitle = $pageTitle ?? 'Beranda';
$pageDescription = $pageDescription ?? 'PawHaven Shelter membantu hewan peliharaan menemukan keluarga baru yang penuh kasih. Lihat profil hewan dan mulai proses adopsi.';
$activePage = $activePage ?? '';

$navActiveClass = 'text-brand-700';
$navIdleClass = 'text-slate-600 hover:text-brand-700';

?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <meta name="description" content="<?= e($pageDescription) ?>">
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
                        soft: '0 24px 60px -28px rgba(15, 118, 110, 0.45)'
                    }
                }
            }
        };
    </script>

    <style>
        @keyframes floaty {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .floaty { animation: floaty 6s ease-in-out infinite; }
        .floaty-delay { animation-delay: 1.8s; }
    </style>
</head>
<body class="min-h-screen bg-sand-50 font-sans text-slate-800 antialiased">

<header class="sticky top-0 z-50 border-b border-slate-200/70 bg-sand-50/90 backdrop-blur-md">
    <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8" aria-label="Navigasi utama">
        <a href="index.php" class="flex items-center gap-3" aria-label="<?= e(APP_NAME) ?> - Beranda">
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

        <div class="hidden items-center gap-8 lg:flex">
            <a href="index.php" class="text-sm font-semibold transition <?= $activePage === 'beranda' ? $navActiveClass : $navIdleClass ?>">Beranda</a>
            <a href="index.php#hewan" class="text-sm font-semibold transition <?= $activePage === 'hewan' ? $navActiveClass : $navIdleClass ?>">Hewan</a>
            <a href="index.php#cara-adopsi" class="text-sm font-semibold transition <?= $navIdleClass ?>">Cara Adopsi</a>
            <a href="index.php#tentang" class="text-sm font-semibold transition <?= $navIdleClass ?>">Tentang</a>
            <a href="auth/login.php" class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-brand-700 hover:shadow-lg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 1115 0v.75H4.5v-.75z"/>
                </svg>
                Login Admin
            </a>
        </div>

        <div class="flex items-center gap-2 lg:hidden">
            <a href="auth/login.php" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Login</a>
            <button type="button" id="mobileMenuButton" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700" aria-controls="mobileMenu" aria-expanded="false" aria-label="Buka menu navigasi">
                <svg id="mobileMenuIconOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
                <svg id="mobileMenuIconClose" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </nav>

    <div id="mobileMenu" class="hidden border-t border-slate-200 bg-sand-50 px-4 pb-5 pt-3 lg:hidden">
        <div class="mx-auto max-w-7xl space-y-1">
            <a href="index.php" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white">Beranda</a>
            <a href="index.php#hewan" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white">Hewan</a>
            <a href="index.php#cara-adopsi" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white">Cara Adopsi</a>
            <a href="index.php#tentang" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white">Tentang</a>
            <a href="auth/login.php" class="mt-2 flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-4 py-3 text-sm font-semibold text-white">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 1115 0v.75H4.5v-.75z"/>
                </svg>
                Login Admin
            </a>
        </div>
    </div>
</header>

<main>
