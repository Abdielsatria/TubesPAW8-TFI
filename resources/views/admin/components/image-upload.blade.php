<div data-image-upload>
    <label for="{{ $inputId }}" class="mb-2 block text-sm font-semibold text-slate-800">{{ $inputLabel }}</label>
    <label
        for="{{ $inputId }}"
        data-image-drop-zone
        class="relative flex min-h-48 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-[#f1f3f1] px-5 py-7 text-center transition hover:border-emerald-400 hover:bg-emerald-50/40"
    >
        <input
            id="{{ $inputId }}"
            name="image"
            type="file"
            accept="{{ $accept }}"
            data-image-input
            data-max-bytes="{{ $maxBytes }}"
            data-allowed-types="{{ $allowedTypes }}"
            aria-describedby="{{ $inputId }}-error"
            class="sr-only"
            @required($required)
        >
        <div data-image-empty @class(['flex flex-col items-center', 'hidden' => filled($imageUrl)])>
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-800">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" aria-hidden="true">
                    <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v11a.5.5 0 0 1-.5.5h-15a.5.5 0 0 1-.5-.5v-11Z" stroke="currentColor" stroke-width="1.7"/>
                    <circle cx="9" cy="10" r="1.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="m5 17 4-4 3 3 3-4 4 5M17 3v4m-2-2h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="mt-3 text-sm font-medium text-slate-800">Tarik &amp; lepas foto ke sini atau klik untuk memilih file</span>
            <span class="mt-1 text-xs text-slate-500">{{ $uploadHint }}</span>
            <span class="mt-3 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#153B2B] shadow-sm">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                    <path d="M12 16V4m0 0L8 8m4-4 4 4M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Pilih File Foto
            </span>
        </div>
        <div data-image-preview @class(['absolute inset-0', 'hidden' => blank($imageUrl)])>
            <img
                data-image-preview-image
                src="{{ $imageUrl ?? '' }}"
                data-original-src="{{ $imageUrl ?? '' }}"
                alt=""
                class="h-full w-full object-cover"
            >
            <div class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-3 bg-gradient-to-t from-slate-950/80 to-transparent px-4 pb-4 pt-10 text-left text-xs font-medium text-white">
                <span data-image-file-name>{{ filled($imageUrl) ? 'Foto saat ini' : '' }}</span>
                <span class="shrink-0 rounded-full bg-white/90 px-3 py-1.5 font-semibold text-[#153B2B]">Pilih foto lain</span>
            </div>
        </div>
    </label>
    <p id="{{ $inputId }}-error" data-image-error role="alert" class="mt-2 text-xs font-medium text-red-600">@error('image'){{ $message }}@enderror</p>
</div>

@pushOnce('scripts')
    <script>
        document.querySelectorAll('[data-image-upload]').forEach((upload) => {
            const input = upload.querySelector('[data-image-input]');
            const dropZone = upload.querySelector('[data-image-drop-zone]');
            const preview = upload.querySelector('[data-image-preview]');
            const previewImage = upload.querySelector('[data-image-preview-image]');
            const fileName = upload.querySelector('[data-image-file-name]');
            const emptyState = upload.querySelector('[data-image-empty]');
            const error = upload.querySelector('[data-image-error]');
            let previewUrl;

            const showImage = (file) => {
                if (!file) {
                    return;
                }

                const allowedTypes = input.dataset.allowedTypes.split(',');

                if (!allowedTypes.includes(file.type) || file.size > Number(input.dataset.maxBytes)) {
                    input.value = '';
                    previewImage.src = previewImage.dataset.originalSrc;
                    fileName.textContent = previewImage.dataset.originalSrc ? 'Foto saat ini' : '';
                    preview.classList.toggle('hidden', !previewImage.dataset.originalSrc);
                    emptyState.classList.toggle('hidden', Boolean(previewImage.dataset.originalSrc));
                    error.textContent = 'Pilih format dan ukuran foto sesuai ketentuan.';
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);
                previewImage.src = previewUrl;
                fileName.textContent = file.name;
                preview.classList.remove('hidden');
                emptyState.classList.add('hidden');
                error.textContent = '';
            };

            input.addEventListener('change', () => showImage(input.files[0]));
            dropZone.addEventListener('dragover', (event) => event.preventDefault());
            dropZone.addEventListener('drop', (event) => {
                event.preventDefault();

                const file = event.dataTransfer.files[0];

                if (!file) {
                    return;
                }

                const transfer = new DataTransfer();
                transfer.items.add(file);
                input.files = transfer.files;
                showImage(file);
            });
        });
    </script>
@endPushOnce
