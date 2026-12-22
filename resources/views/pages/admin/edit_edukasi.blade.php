@extends('layouts.admin')

@section('title', 'Edit Jadwal Edukasi')

@section('content')

    <div class="mb-8 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-on-surface">Edit Jadwal Edukasi</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Perbarui informasi jadwal kegiatan edukasi.</p>
        </div>
        <a href="{{ route('admin.edukasi') }}" class="rounded-xl border border-outline-variant px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-on-surface-variant hover:bg-surface-container">Kembali</a>
    </div>

    <form action="{{ route('admin.edukasi.update', $event) }}" method="POST" class="rounded-xl border border-outline-variant bg-surface-container p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('pages.admin._form_edukasi', ['event' => $event])
    </form>

@endsection