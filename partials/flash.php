<?php

if (!function_exists('get_flash')) {
    http_response_code(403);
    exit('Akses ditolak.');
}

$flash = get_flash();

if ($flash !== null):
    $tipe = (string) ($flash['type'] ?? 'info');
    $pesan = (string) ($flash['message'] ?? '');

    $gaya = [
        'success' => [
            'box' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
            'icon' => 'text-emerald-500',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        ],
        'error' => [
            'box' => 'border-rose-200 bg-rose-50 text-rose-800',
            'icon' => 'text-rose-500',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-8.47 14.14A1.5 1.5 0 003.11 20.25h17.78a1.5 1.5 0 001.29-2.25L13.71 3.86a1.5 1.5 0 00-2.42 0z"/>',
        ],
        'warning' => [
            'box' => 'border-amber-200 bg-amber-50 text-amber-800',
            'icon' => 'text-amber-500',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-8.47 14.14A1.5 1.5 0 003.11 20.25h17.78a1.5 1.5 0 001.29-2.25L13.71 3.86a1.5 1.5 0 00-2.42 0z"/>',
        ],
        'info' => [
            'box' => 'border-sky-200 bg-sky-50 text-sky-800',
            'icon' => 'text-sky-500',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>',
        ],
    ];

    $selected = $gaya[$tipe] ?? $gaya['info'];
?>
    <div class="mb-6 flex items-start gap-3 rounded-2xl border px-4 py-3.5 text-sm <?= $selected['box'] ?>" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="mt-0.5 h-5 w-5 shrink-0 <?= $selected['icon'] ?>" aria-hidden="true">
            <?= $selected['svg'] ?>
        </svg>
        <p class="leading-relaxed"><?= e($pesan) ?></p>
    </div>
<?php endif; ?>
