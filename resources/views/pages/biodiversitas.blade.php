@extends('layouts.app')

@php($active = 'biodiversitas')

@section('title', ($program?->judul ?? 'Kekayaan Ekosistem Mangrove') . ' — KRM Surabaya')

@section('content')

    <x-hero
        :image="'assets/' . ($program?->gambar_utama ?? 'biodiversitas-hero.jpg')"
        :title="$program?->judul ?? 'Kekayaan Ekosistem Mangrove'"
        :description="$program?->deskripsi ?? 'Jelajahi keanekaragaman flora dan fauna yang hidup dan berkembang di kawasan Kebun Raya Mangrove Surabaya.'"
        primaryLabel="Lihat Program Kami"
        :primaryUrl="route('program')"
        secondaryLabel="Produk Olahan"
        :secondaryUrl="route('produk-olahan')"
    />

    <x-info-bar :items="[
        ['label' => 'TOTAL SPESIES FLORA', 'value' => '42+'],
        ['label' => 'AREA KONSERVASI INTI', 'value' => '156 Ha'],
        ['label' => 'INDEKS KEANEKARAGAMAN', 'value' => '2,84'],
        ['label' => 'SPESIES FAUNA TERCATAT', 'value' => '68+'],
    ]" />

    <section style="padding-top: 96px;">
        <div class="container">
            {{-- Pencarian & Filter --}}
            <div class="krm-card-plain mb-4" data-animate="fade-up">
                <form action="{{ route('biodiversitas') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    <div class="flex-grow-1" style="min-width: 220px;">
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari nama spesies atau nama ilmiah..."
                               class="form-control"
                               style="border-radius:999px;padding:12px 20px;border:1px solid var(--krm-border);">
                    </div>
                    @if ($kategoriAktif)
                        <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                    @endif
                    <button type="submit" class="btn krm-btn krm-btn--primary" style="background:var(--krm-forest);">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari
                    </button>
                    @if (request('q') || $kategoriAktif)
                        <a href="{{ route('biodiversitas') }}" class="btn krm-btn"
                           style="border:1px solid var(--krm-border);color:var(--krm-forest);">
                            Reset
                        </a>
                    @endif
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                    @foreach ($pills as $key => $label)
                        <a href="{{ route('biodiversitas', array_filter(['q' => request('q'), 'kategori' => $key ?: null])) }}"
                           class="btn krm-btn"
                           style="padding:8px 18px;font-size:0.85rem;{{ $kategoriAktif === $key ? 'background:var(--krm-forest);color:#fff;' : 'background:#fff;border:1px solid var(--krm-border);color:var(--krm-forest);' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <p class="krm-muted small mb-3">
                Menampilkan {{ $contents->total() }} spesies
                @if (request('q'))
                    untuk pencarian &ldquo;{{ request('q') }}&rdquo;
                @endif
            </p>

            <div class="d-flex flex-column gap-5">
                @forelse($contents as $content)
                    <div class="krm-split" data-animate="fade-up">
                        <div class="krm-split__image krm-card-plain p-0 {{ $loop->even ? 'order-1 order-md-2' : '' }}" style="overflow:hidden;">
                            <img src="{{ asset('assets/' . ($content->gambar ?: 'biodiversitas-hero.jpg')) }}"
                                 alt="{{ $content->judul }}"
                                 loading="lazy"
                                 style="width:100%;height:320px;object-fit:cover;display:block;">
                        </div>
                        <div class="{{ $loop->even ? 'order-2 order-md-1' : '' }}">
                            <h2 class="krm-section-title">{{ $content->judul }}</h2>
                            @if ($content->nama_ilmiah)
                                <p class="krm-muted fst-italic mb-1">{{ $content->nama_ilmiah }}</p>
                            @endif
                            @if ($content->kategori && $content->kategori !== 'umum')
                                <span class="badge-soft mb-2 d-inline-block"
                                      style="background:var(--krm-off-white);color:var(--krm-forest);padding:4px 12px;border-radius:999px;font-size:0.75rem;font-weight:600;">
                                    {{ $content->kategori === 'flora' ? 'Flora Mangrove' : 'Fauna Pesisir' }}
                                </span>
                            @endif
                            <p class="krm-muted">{{ $content->deskripsi }}</p>
                        </div>
                    </div>
                @empty
                    <div class="krm-card-plain text-center py-5">
                        <p class="krm-muted mb-0">Tidak ada spesies yang cocok dengan pencarian atau filter.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $contents->links() }}
            </div>
        </div>
    </section>

    <x-about-strip
        image="assets/home2.jpg"
        :related="[
            ['icon' => 'fa-fish', 'title' => 'Silvo Fishery', 'desc' => 'Budidaya tambak yang tetap menjaga sabuk mangrove hidup.', 'url' => route('silvo-fishery')],
            ['icon' => 'fa-basket-shopping', 'title' => 'Produk Olahan Mangrove', 'desc' => 'Hasil olahan komunitas dari buah dan daun mangrove.', 'url' => route('produk-olahan')],
        ]"
    />

@endsection
