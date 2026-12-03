@php
    $isEditing = isset($offer);
@endphp

<form
    method="POST"
    action="{{ $isEditing ? route('admin.tiket-promo.update', $offer) : route('admin.tiket-promo.store') }}"
    enctype="multipart/form-data"
    class="space-y-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-8"
>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    @include('admin.components.image-upload', [
        'inputId' => 'offer-image',
        'inputLabel' => 'Foto Banner Paket',
        'uploadHint' => 'Format yang didukung: JPG, PNG, atau WEBP (Maks. 5MB)',
        'accept' => '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp',
        'allowedTypes' => 'image/jpeg,image/png,image/webp',
        'maxBytes' => 5242880,
        'required' => ! $isEditing,
        'imageUrl' => $isEditing ? $offer->imageUrl() : null,
    ])

    <div>
        <label for="offer-title" class="mb-2 block text-sm font-semibold text-slate-800">Nama Tampilan Paket / Judul Promo</label>
        <input id="offer-title" name="title" type="text" value="{{ old('title', $offer->title ?? '') }}" placeholder="Contoh: Weekdays & Weekend Pass / Diskon Spesial Rombongan" required maxlength="255" class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">
        @error('title')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="offer-subtitle" class="mb-2 block text-sm font-semibold text-slate-800">Sub-judul / Label Singkat</label>
        <input id="offer-subtitle" name="subtitle" type="text" value="{{ old('subtitle', $offer->subtitle ?? '') }}" placeholder="Contoh: Pass Masuk Wisatawan / Khusus Rombongan & Komunitas" required maxlength="150" class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">
        @error('subtitle')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="offer-price" class="mb-2 block text-sm font-semibold text-slate-800">Tarif / Harga</label>
            <input id="offer-price" name="price" type="text" value="{{ old('price', $offer->price ?? '') }}" placeholder="Contoh: Rp 15.000 atau Diskon s/d 25%" required maxlength="120" class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">
            @error('price')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="offer-unit" class="mb-2 block text-sm font-semibold text-slate-800">Satuan / Durasi</label>
            <input id="offer-unit" name="unit" type="text" value="{{ old('unit', $offer->unit ?? '') }}" placeholder="Contoh: /org, / 4 Jam, / paket" maxlength="80" class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">
            @error('unit')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="offer-expiry-date" class="mb-2 block text-sm font-semibold text-slate-800">Batas Berlaku Promo (Opsional)</label>
        <input id="offer-expiry-date" name="expiry_date" type="date" value="{{ old('expiry_date', $isEditing ? $offer->expiry_date?->format('Y-m-d') : '') }}" class="w-full rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition focus:ring-2 focus:ring-emerald-700">
        @error('expiry_date')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <div class="mb-2 flex items-center justify-between gap-3">
            <label for="offer-details" class="block text-sm font-semibold text-slate-800">Rincian Fasilitas / Syarat &amp; Ketentuan</label>
            <span class="text-[10px] text-slate-400">Tuliskan satu poin per baris</span>
        </div>
        <textarea id="offer-details" name="details" rows="4" required maxlength="2000" placeholder="Contoh:&#10;Berenang di 7 kolam mata air alami pegunungan&#10;Akses Waterpark anak dengan seluncuran &amp; ember tumpah&#10;Gratis saung gazebo santai &amp; spot foto taman dinosaurus" class="w-full resize-y rounded-xl border-0 bg-[#f1f3f1] px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-700">{{ old('details', $offer->details ?? '') }}</textarea>
        @error('details')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.tiket-promo') }}" class="inline-flex items-center justify-center rounded-full bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#153B2B] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d503b]">
            {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Paket' }}
        </button>
    </div>
</form>
