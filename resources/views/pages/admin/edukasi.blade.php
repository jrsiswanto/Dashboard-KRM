@extends('layouts.admin')

@section('title', 'Kegiatan Edukasi')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-on-surface">Kegiatan Edukasi</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola jadwal kegiatan edukasi dan pendaftar.</p>
        </div>

        <a href="{{ route('admin.edukasi.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-on-primary shadow-sm transition-colors hover:bg-primary-container">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Tambah Jadwal
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-2 rounded-xl bg-primary/10 p-4 text-primary">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl bg-surface-container-lowest shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-xs font-medium uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Judul Kegiatan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Kuota</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-on-surface">
                    @forelse ($events as $event)
                        <tr class="border-t border-outline-variant">
                            <td class="px-4 py-3 font-medium">{{ $event->judul }}</td>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $event->waktu }}</td>
                            <td class="px-4 py-3">{{ $event->lokasi }}</td>
                            <td class="px-4 py-3">{{ $event->tipe }}</td>
                            <td class="px-4 py-3">{{ $event->kuota }}</td>
                            <td class="px-4 py-3">{{ $event->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.edukasi.pendaftar', $event) }}" class="rounded-lg bg-primary/10 px-3 py-1.5 text-xs font-semibold text-primary hover:bg-primary/20">Pendaftar</a>
                                    <a href="{{ route('admin.edukasi.edit', $event) }}" class="rounded-lg bg-surface-container-low px-3 py-1.5 text-xs font-semibold text-on-surface hover:bg-surface-container">Edit</a>
                                    <form action="{{ route('admin.edukasi.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus jadwal kegiatan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-error/10 px-3 py-1.5 text-xs font-semibold text-error hover:bg-error/20">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-outline-variant">
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-on-surface-variant">Belum ada jadwal kegiatan edukasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($events->hasPages())
            <div class="border-t border-outline-variant bg-surface-container-low px-4 py-3">
                {{ $events->links() }}
            </div>
        @endif
    </div>

@endsection