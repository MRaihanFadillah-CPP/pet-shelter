</main>

<footer class="mx-auto w-full max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-2 border-t border-slate-200 pt-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &middot; Admin Panel</p>
        <p>Dibuat untuk tugas akhir Pemrograman Web Dasar.</p>
    </div>
</footer>

<script>
    (function () {
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                const message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';

                if (!window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });

        document.querySelectorAll('img[data-fallback]').forEach(function (image) {
            image.addEventListener('error', function () {
                const fallback = image.getAttribute('data-fallback');

                if (fallback && image.getAttribute('src') !== fallback) {
                    image.setAttribute('src', fallback);
                }
            });
        });

        const input = document.getElementById('foto');
        const preview = document.getElementById('fotoPreview');
        const placeholder = document.getElementById('fotoPlaceholder');
        const fileName = document.getElementById('fotoFileName');
        const clientError = document.getElementById('fotoClientError');

        if (!input || !preview) {
            return;
        }

        const maxSize = 2 * 1024 * 1024;
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        function formatSize(bytes) {
            if (bytes >= 1024 * 1024) {
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }

            return Math.max(1, Math.round(bytes / 1024)) + ' KB';
        }

        function showError(message) {
            if (clientError) {
                clientError.textContent = message;
                clientError.classList.remove('hidden');
            }
        }

        function clearError() {
            if (clientError) {
                clientError.classList.add('hidden');
                clientError.textContent = '';
            }
        }

        function restorePreview() {
            const original = preview.getAttribute('data-original-src') || '';

            if (original !== '') {
                preview.setAttribute('src', original);
                preview.classList.remove('hidden');
                placeholder?.classList.add('hidden');
            } else {
                preview.removeAttribute('src');
                preview.classList.add('hidden');
                placeholder?.classList.remove('hidden');
            }

            if (fileName) {
                fileName.textContent = preview.getAttribute('data-original-name') || 'Belum ada file dipilih.';
            }
        }

        input.addEventListener('change', function () {
            clearError();

            const file = input.files && input.files[0];

            if (!file) {
                restorePreview();
                return;
            }

            if (!allowedTypes.includes(file.type)) {
                showError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                input.value = '';
                restorePreview();
                return;
            }

            if (file.size > maxSize) {
                showError('Ukuran foto maksimal 2 MB.');
                input.value = '';
                restorePreview();
                return;
            }

            const reader = new FileReader();
            reader.addEventListener('load', function (event) {
                preview.setAttribute('src', String(event.target?.result || ''));
                preview.classList.remove('hidden');
                placeholder?.classList.add('hidden');
            });
            reader.readAsDataURL(file);

            if (fileName) {
                fileName.textContent = file.name + ' (' + formatSize(file.size) + ')';
            }
        });
    })();
</script>
</body>
</html>
