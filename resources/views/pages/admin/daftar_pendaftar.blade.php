@extends('layouts.admin')

@section('title', 'Pendaftar Kegiatan Edukasi')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-on-surface">Pendaftar: {{ $event->judul }}</h1>
            <p class="mt-1 text-sm text-on-surface-variant">
                {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }} &bull; {{ $event->waktu }} &bull; {{ $event->lokasi }}
            </p>
        </div>
        <a href="{{ route('admin.edukasi') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-outline-variant px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-on-surface-variant hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Jadwal
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-2 rounded-xl bg-primary/10 p-4 text-primary">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-outline-variant bg-surface-container p-4">
            <p class="text-xs uppercase tracking-wider text-on-surface-variant">Kuota</p>
            <p class="mt-1 text-2xl font-bold text-on-surface">{{ $event->kuota }}</p>
        </div>
        <div class="rounded-xl border border-outline-variant bg-surface-container p-4">
            <p class="text-xs uppercase tracking-wider text-on-surface-variant">Terdaftar (Menunggu + Disetujui)</p>
            <p class="mt-1 text-2xl font-bold text-on-surface">{{ $terdaftar }}</p>
        </div>
        <div class="rounded-xl border border-outline-variant bg-surface-container p-4">
            <p class="text-xs uppercase tracking-wider text-on-surface-variant">Sisa Kuota</p>
            <p class="mt-1 text-2xl font-bold text-primary">{{ $sisaKuota }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl bg-surface-container-lowest shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-xs font-medium uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Penanggung Jawab</th>
                        <th class="px-4 py-3">Instansi</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3">Jumlah Peserta</th>
                        <th class="px-4 py-3">Catatan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-on-surface">
                    @forelse ($pendaftar as $item)
                        <tr class="border-t border-outline-variant align-top">
                            <td class="px-4 py-3 font-mono text-xs">{{ $item->kode_pendaftaran }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item->nama_penanggung_jawab }}</td>
                            <td class="px-4 py-3">{{ $item->instansi }}</td>
                            <td class="px-4 py-3">
                                <span class="block">{{ $item->email }}</span>
                                <span class="block text-xs text-on-surface-variant">{{ $item->no_whatsapp }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $item->jumlah_peserta }}</td>
                            <td class="px-4 py-3 max-w-[220px] text-xs">{{ $item->catatan ?: '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($item->status === 'disetujui')
                                    <span class="rounded-full bg-primary/15 px-2.5 py-1 text-xs font-semibold text-primary">Disetujui</span>
                                @elseif ($item->status === 'ditolak')
                                    <span class="rounded-full bg-error/10 px-2.5 py-1 text-xs font-semibold text-error">Ditolak</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    @if ($item->status !== 'disetujui')
                                        <form action="{{ route('admin.edukasi.pendaftar.status', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="rounded-lg bg-primary/10 px-3 py-1.5 text-xs font-semibold text-primary hover:bg-primary/20">Setujui</button>
                                        </form>
                                    @endif
                                    @if ($item->status !== 'ditolak')
                                        <form action="{{ route('admin.edukasi.pendaftar.status', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="ditolak">
                                            <button type="submit" class="rounded-lg bg-error/10 px-3 py-1.5 text-xs font-semibold text-error hover:bg-error/20">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-outline-variant">
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-on-surface-variant">Belum ada pendaftar untuk kegiatan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pendaftar->hasPages())
            <div class="border-t border-outline-variant bg-surface-container-low px-4 py-3">
                {{ $pendaftar->links() }}
            </div>
        @endif
    </div>

@endsection