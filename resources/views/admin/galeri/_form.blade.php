@php
    $isEditing = isset($gallery);
@endphp

<form
    method="POST"
    action="{{ $isEditing ? route('admin.galeri.update', $gallery['id']) : route('admin.galeri.store') }}"
    enctype="multipart/form-data"
    class="mt-5 space-y-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-8"
>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div>
        <label for="gallery-image" class="mb-2 block text-sm font-semibold text-slate-800">{{ $isEditing ? 'Ganti Foto (Opsional)' : 'Tambah Foto' }}</label>
        <label
            for="gallery-image"
            data-drop-zone
            class="relative flex min-h-52 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-[#f1f3f1] px-5 py-7 text-center transition hover:border-emerald-400 hover:bg-emerald-50/40"
        >
            <input id="gallery-image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only" data-gallery-file @if (! $isEditing) required @endif>
            <div data-empty-state @class(['flex flex-col items-center', 'hidden' => $isEditing])>
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-[#153B2B]">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" aria-hidden="true">
                        <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v11a.5.5 0 0 1-.5.5h-15a.5.5 0 0 1-.5-.5v-11Z" stroke="currentColor" stroke-width="1.7"/>
                        <circle cx="9" cy="10" r="1.5" stroke="currentColor" stroke-width="1.7"/>
                        <path d="m5 17 4-4 3 3 3-4 4 5M17 3v4m-2-2h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mt-3 text-sm font-medium text-slate-800">Tarik &amp; lepas foto ke sini atau klik untuk memilih file</span>
                <span class="mt-1.5 text-xs text-slate-500">Format yang didukung: JPG, PNG, atau WEBP (Maks. 5MB)</span>
                <span class="mt-4 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#153B2B] shadow-sm">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                        <path d="M12 16V4m0 0L8 8m4-4 4 4M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Pilih File Foto
                </span>
            </div>

            <div data-gallery-preview @class(['absolute inset-0', 'hidden' => ! $isEditing])>
                <img
                    data-gallery-preview-image
                    src="{{ $isEditing ? $gallery->imageUrl() : '' }}"
                    data-original-src="{{ $isEditing ? $gallery->imageUrl() : '' }}"
                    alt="{{ $isEditing ? 'Pratinjau '.$gallery->title : 'Pratinjau foto yang dipilih' }}"
                    class="h-full w-full object-cover"
                >
                <div class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-3 bg-gradient-to-t from-slate-950/80 to-transparent px-4 pb-4 pt-10 text-left text-xs font-medium text-white">
                    <span data-gallery-file-name data-original-name="{{ $isEditing ? 'Foto saat ini: '.$gallery->title : '' }}">{{ $isEditing ? 'Foto saat ini: '.$gallery->title : '' }}</span>
                    <span class="shrink-0 rounded-full bg-white/90 px-3 py-1.5 font-semibold text-[#153B2B]">Pilih foto lain</span>
                </div>
            </div>
        </label>
        <p data-gallery-file-error role="alert" class="mt-2 text-xs font-medium text-red-600">@error('image'){{ $message }}@enderror</p>
    </div>

    <div>
        <label for="title" class="mb-2 block text-sm font-semibold text-slate-800">Judul Foto</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $isEditing ? $gallery->title : '') }}"
            placeholder="Contoh: Kolam Anak, Outdoor Luas..."
            required
            maxlength="255"
            class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700"
        >
        @error('title')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-semibold text-slate-800">Deskripsi</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="1000"
            placeholder="Tuliskan deskripsi singkat foto..."
            class="w-full resize-y rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700"
        >{{ old('description', $isEditing ? $gallery->caption : '') }}</textarea>
        @error('description')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.galeri.index') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#153B2B] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d503b]">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                <path d="M7.5 18a4.5 4.5 0 1 1 .8-8.9A5.5 5.5 0 0 1 19 10.5a3.75 3.75 0 0 1-.75 7.5H7.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                <path d="M12 15V9m0 0L9.5 11.5M12 9l2.5 2.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ $isEditing ? 'Simpan & Edit Foto' : 'Simpan & Unggah Foto' }}
        </button>
    </div>
</form>

@push('scripts')
    <script>
        const galleryFileInput = document.querySelector('[data-gallery-file]');
        const galleryDropZone = document.querySelector('[data-drop-zone]');
        const galleryPreview = document.querySelector('[data-gallery-preview]');
        const galleryPreviewImage = document.querySelector('[data-gallery-preview-image]');
        const galleryFileName = document.querySelector('[data-gallery-file-name]');
        const galleryEmptyState = document.querySelector('[data-empty-state]');
        const galleryFileError = document.querySelector('[data-gallery-file-error]');
        let galleryPreviewUrl;

        const showGalleryFile = (file) => {
            if (!file) {
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type) || file.size > 5 * 1024 * 1024) {
                galleryFileInput.value = '';
                galleryPreviewImage.src = galleryPreviewImage.dataset.originalSrc;
                galleryFileName.textContent = galleryFileName.dataset.originalName;
                galleryPreview.classList.toggle('hidden', !galleryPreviewImage.dataset.originalSrc);
                galleryEmptyState.classList.toggle('hidden', Boolean(galleryPreviewImage.dataset.originalSrc));
                galleryFileError.textContent = 'Pilih file JPG, PNG, atau WEBP dengan ukuran maksimal 5MB.';
                return;
            }

            if (galleryPreviewUrl) {
                URL.revokeObjectURL(galleryPreviewUrl);
            }

            galleryPreviewUrl = URL.createObjectURL(file);
            galleryPreviewImage.src = galleryPreviewUrl;
            galleryFileName.textContent = file.name;
            galleryPreview.classList.remove('hidden');
            galleryEmptyState.classList.add('hidden');
            galleryFileError.textContent = '';
        };

        galleryFileInput.addEventListener('change', () => showGalleryFile(galleryFileInput.files[0]));

        galleryDropZone.addEventListener('dragover', (event) => {
            event.preventDefault();
        });

        galleryDropZone.addEventListener('drop', (event) => {
            event.preventDefault();

            const file = event.dataTransfer.files[0];

            if (!file) {
                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(file);
            galleryFileInput.files = transfer.files;
            showGalleryFile(file);
        });
    </script>
@endpush
