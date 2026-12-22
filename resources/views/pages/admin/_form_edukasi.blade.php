@php
    $current = $event ?? null;
@endphp

@if ($errors->any())
    <div class="mb-6 rounded-xl bg-error/10 p-4 text-sm text-error">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div>
        <label for="judul" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Judul Kegiatan <span class="text-error">*</span></label>
        <input id="judul" name="judul" type="text" value="{{ old('judul', $current->judul ?? '') }}" required maxlength="255"
               class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div>
        <label for="judul_en" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Judul (EN)</label>
        <input id="judul_en" name="judul_en" type="text" value="{{ old('judul_en', $current->judul_en ?? '') }}" maxlength="255"
               class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Deskripsi <span class="text-error">*</span></label>
        <textarea id="deskripsi" name="deskripsi" rows="3" required
                  class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('deskripsi', $current->deskripsi ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi_en" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Deskripsi (EN)</label>
        <textarea id="deskripsi_en" name="deskripsi_en" rows="3"
                  class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('deskripsi_en', $current->deskripsi_en ?? '') }}</textarea>
    </div>

    <div>
        <label for="tanggal" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Tanggal <span class="text-error">*</span></label>
        <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', isset($current) ? \Carbon\Carbon::parse($current->tanggal)->format('Y-m-d') : '') }}" required
               class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div>
        <label for="waktu" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Waktu <span class="text-error">*</span></label>
        <input id="waktu" name="waktu" type="text" value="{{ old('waktu', $current->waktu ?? '') }}" placeholder="08:00 – 11:00 WIB" required maxlength="100"
               class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div>
        <label for="lokasi" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Lokasi <span class="text-error">*</span></label>
        <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi', $current->lokasi ?? '') }}" required maxlength="255"
               class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div>
        <label for="tipe" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Tipe Kegiatan <span class="text-error">*</span></label>
        <select id="tipe" name="tipe" required
                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            @foreach (['Tur Sekolah', 'Workshop', 'Penanaman', 'Webinar'] as $tipe)
                <option value="{{ $tipe }}" {{ old('tipe', $current->tipe ?? '') === $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="kuota" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-on-surface">Kuota (orang) <span class="text-error">*</span></label>
        <input id="kuota" name="kuota" type="number" min="1" value="{{ old('kuota', $current->kuota ?? 30) }}" required
               class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>
</div>

<div class="mt-8 flex items-center justify-end gap-3">
    <a href="{{ route('admin.edukasi') }}" class="rounded-xl border border-outline-variant px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-on-surface-variant hover:bg-surface-container">Batal</a>
    <button type="submit" class="rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-on-primary shadow-sm hover:bg-primary-container">Simpan</button>
</div>
