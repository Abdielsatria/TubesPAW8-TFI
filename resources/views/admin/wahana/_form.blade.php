@php
    $isEditing = isset($attraction);
    $tags = old('tags', $isEditing ? $attraction->tags : ['']);

    if ($tags === []) {
        $tags = [''];
    }
@endphp

<form
    method="POST"
    action="{{ $isEditing ? route('admin.wahana.update', $attraction) : route('admin.wahana.store') }}"
    enctype="multipart/form-data"
    class="space-y-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-8"
>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    @include('admin.components.image-upload', [
        'inputId' => 'attraction-image',
        'inputLabel' => 'Foto Utama Wahana',
        'uploadHint' => 'Format WEBP/JPG maksimal 1.2MB (rekomendasi 800x600 px)',
        'accept' => '.jpg,.jpeg,.webp,image/jpeg,image/webp',
        'allowedTypes' => 'image/jpeg,image/webp',
        'maxBytes' => 1258496,
        'required' => ! $isEditing,
        'imageUrl' => $isEditing ? $attraction->imageUrl() : null,
    ])

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="attraction-title" class="mb-2 block text-sm font-semibold text-slate-800">Judul Wahana</label>
            <input id="attraction-title" name="title" type="text" value="{{ old('title', $attraction->title ?? '') }}" placeholder="Contoh: Air Pegunungan Alami" required maxlength="255" class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">
            @error('title')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="attraction-tagline" class="mb-2 block text-sm font-semibold text-slate-800">Tagline Highlight</label>
            <input id="attraction-tagline" name="tagline" type="text" value="{{ old('tagline', $attraction->tagline ?? '') }}" placeholder="Contoh: SEGAR &amp; MENENANGKAN" required maxlength="150" class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">
            @error('tagline')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="attraction-description" class="mb-2 block text-sm font-semibold text-slate-800">Deskripsi Singkat</label>
        <textarea id="attraction-description" name="description" rows="4" required maxlength="1000" placeholder="Tuliskan narasi singkat daya tarik wahana..." class="w-full resize-y rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">{{ old('description', $attraction->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <div class="mb-2 flex items-center justify-between gap-3">
            <label class="block text-sm font-semibold text-slate-800">Tag Fasilitas Sekitar</label>
            <span class="text-[10px] text-slate-400">Maksimal 12 tag</span>
        </div>
        <div data-tag-list class="space-y-2 rounded-xl bg-[#f1f3f1] p-3">
            @foreach ($tags as $tag)
                <div data-tag-row class="flex items-center gap-2">
                    <input name="tags[]" type="text" value="{{ $tag }}" placeholder="Contoh: Air Dingin Alami" maxlength="50" required class="min-w-0 flex-1 rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-800 outline-none focus:ring-2 focus:ring-emerald-700">
                    <button type="button" data-remove-tag aria-label="Hapus tag" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600">
                        <span aria-hidden="true">x</span>
                    </button>
                </div>
            @endforeach
            <template data-tag-template>
                <div data-tag-row class="flex items-center gap-2">
                    <input name="tags[]" type="text" placeholder="Contoh: Air Dingin Alami" maxlength="50" required class="min-w-0 flex-1 rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-800 outline-none focus:ring-2 focus:ring-emerald-700">
                    <button type="button" data-remove-tag aria-label="Hapus tag" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600">
                        <span aria-hidden="true">x</span>
                    </button>
                </div>
            </template>
            <button type="button" data-add-tag class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-200">
                <span aria-hidden="true">+</span> Tambah Tag
            </button>
        </div>
        @if ($errors->has('tags') || $errors->has('tags.*'))
            <p role="alert" class="mt-1.5 text-xs font-medium text-red-600">{{ $errors->first('tags') ?: $errors->first('tags.*') }}</p>
        @endif
    </div>

    <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.wahana') }}" class="inline-flex items-center justify-center rounded-full bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#153B2B] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d503b]">
            {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Wahana' }}
        </button>
    </div>
</form>

@pushOnce('scripts')
    <script>
        document.querySelectorAll('[data-tag-list]').forEach((tagList) => {
            const addButton = tagList.querySelector('[data-add-tag]');
            const template = tagList.querySelector('[data-tag-template]');

            addButton.addEventListener('click', () => {
                if (tagList.querySelectorAll('[data-tag-row]').length >= 12) {
                    return;
                }

                const row = template.content.cloneNode(true);
                tagList.insertBefore(row, template);
                tagList.querySelector('[data-tag-row]:last-of-type input').focus();
            });

            tagList.addEventListener('click', (event) => {
                const removeButton = event.target.closest('[data-remove-tag]');

                if (!removeButton) {
                    return;
                }

                const rows = tagList.querySelectorAll('[data-tag-row]');

                if (rows.length === 1) {
                    rows[0].querySelector('input').value = '';
                    return;
                }

                removeButton.closest('[data-tag-row]').remove();
            });
        });
    </script>
@endPushOnce
