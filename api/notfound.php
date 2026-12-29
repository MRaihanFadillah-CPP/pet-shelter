<?php

declare(strict_types=1);

http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>404 &middot; Halaman Tidak Ditemukan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 p-6 font-sans text-slate-800">
    <div class="w-full max-w-md rounded-3xl bg-white p-10 text-center shadow-xl ring-1 ring-slate-200">
        <p class="text-6xl font-extrabold text-brand-700">404</p>
        <h1 class="mt-4 text-xl font-bold text-slate-900">Halaman tidak ditemukan</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Alamat yang Anda buka tidak tersedia di PawHaven Shelter.
        </p>
        <a href="/" class="mt-6 inline-flex items-center justify-center rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-800">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>
