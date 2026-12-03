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
        <div class="container d-flex flex-column gap-5">
            @forelse($program?->contents ?? [] as $content)
                <div class="krm-split" data-animate="fade-up">
                    <div class="krm-split__image krm-card-plain p-0 {{ $loop->even ? 'order-1 order-md-2' : '' }}" style="overflow:hidden;">
                        <img src="{{ asset('assets/' . ($content->gambar ?: 'biodiversitas-hero.jpg')) }}"
                             alt="{{ $content->judul }}"
                             loading="lazy"
                             style="width:100%;height:320px;object-fit:cover;display:block;">
                    </div>
                    <div class="{{ $loop->even ? 'order-2 order-md-1' : '' }}">
                        <h2 class="krm-section-title">{{ $content->judul }}</h2>
                        <p class="krm-muted">{{ $content->deskripsi }}</p>
                    </div>
                </div>
            @empty
                <div class="krm-card-plain text-center py-5">
                    <p class="krm-muted mb-0">Data koleksi biodiversitas belum tersedia.</p>
                </div>
            @endforelse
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
