@extends('layouts.app')

@section('title', 'Terangin — Penerangan Energi Angin Pesisir | KRM Surabaya')
@php($active = 'program')

@section('content')

    @if (session('success'))
        <div class="container pt-3">
            <div class="alert alert-success mb-0" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container pt-3">
            <div class="alert alert-danger mb-0" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>{{ $errors->first() }}
            </div>
        </div>
    @endif

    <x-hero
        image="assets/terangin-hero.jpg"
        title="Terangin: Penerangan Energi Angin Pesisir"
        description="Inovasi pembangkit listrik tenaga angin mandiri yang memanfaatkan hembusan angin pesisir pantai utara Surabaya untuk mendukung penerangan dan operasional kawasan secara ramah lingkungan."
        primaryLabel="Lihat Fasilitas"
        primaryUrl="#fasilitas"
    />

    <section id="fasilitas" style="padding-top: 64px;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                <h2 class="krm-section-title krm-mb-0">Modul &amp; Fasilitas Terangin</h2>
                <a href="{{ route('program') }}" class="krm-program-card__link">Lihat Semua Program <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="row g-4">
                {{-- Modul 1 --}}
                <div class="col-md-6">
                    <div class="krm-card-plain h-100 p-0" style="overflow:hidden;">
                        <div style="position:relative;">
                            <img src="{{ asset('assets/terangin-1.jpg') }}" alt="Modul anatomi dan fisiologi mangrove" loading="lazy" style="width:100%;height:220px;object-fit:cover;display:block;">
                            <span class="badge-soft" style="position:absolute;top:16px;left:16px;background:#fff;border-radius:6px;padding:4px 10px;">Dasar</span>
                        </div>
                        <div class="p-4">
                            <h3 class="h6 fw-bold" style="color:var(--krm-forest);">Anatomi &amp; Fisiologi Mangrove</h3>
                            <p class="krm-muted small">Pelajari struktur unik akar napas dan adaptasi luar biasa mangrove.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="krm-muted small"><i class="fa-regular fa-clock"></i> 45 Menit</span>
                                <a href="#" class="fw-bold" style="color:var(--krm-emerald);text-decoration:none;">Mulai</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modul 2 --}}
                <div class="col-md-6">
                    <div class="krm-card-plain h-100 p-0" style="overflow:hidden;">
                        <div style="position:relative;">
                            <img src="{{ asset('assets/terangin-2.jpg') }}" alt="Penerangan Energi Angin Pesisir Terangin" loading="lazy" style="width:100%;height:220px;object-fit:cover;display:block;">
                            <span class="badge-soft" style="position:absolute;top:16px;left:16px;background:#fff;border-radius:6px;padding:4px 10px;">Menengah</span>
                        </div>
                        <div class="p-4">
                            <h3 class="h6 fw-bold" style="color:var(--krm-forest);">Penerangan Energi Angin Pesisir</h3>
                            <p class="krm-muted small">Eksplorasi pemanfaatan kincir angin terpadu untuk penerangan kawasan konservasi.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="krm-muted small"><i class="fa-regular fa-clock"></i> 60 Menit</span>
                                <a href="#" class="fw-bold" style="color:var(--krm-emerald);text-decoration:none;">Mulai</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="krm-card-plain" data-animate="fade-up">
                <h2 class="h5 fw-bold mb-3" style="color:var(--krm-forest);"><i class="fa-regular fa-calendar me-2"></i>Jadwal Kegiatan</h2>

                @forelse($events as $event)
                    <div class="krm-timeline-item">
                        <div>
                            <strong style="display:block;color:var(--krm-forest);">{{ $event->judul }}</strong>
                            <span class="krm-muted small">
                                {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }} &bull;
                                {{ $event->waktu }} &bull; {{ $event->lokasi }}
                            </span>
                            <span class="badge-soft">{{ $event->tipe }}</span> &nbsp;
                            <span class="badge-soft" style="background:var(--krm-emerald);color:#fff;">Sisa: {{ $event->kuota }}</span>
                        </div>
                        <button type="button" class="btn krm-btn krm-btn--primary" style="font-size:0.85rem;" data-bs-toggle="modal" data-bs-target="#daftarEdukasiModal" onclick="document.getElementById('edukasi_event_id').value='{{ $event->id }}'; document.getElementById('edukasi_event_title').innerText='{{ $event->judul }}';">
                            Daftar Kegiatan
                        </button>
                    </div>
                @empty
                    <div class="krm-timeline-item krm-mb-0">
                        <div>
                            <span class="krm-muted small">Belum ada jadwal kegiatan edukasi.</span>
                        </div>
                    </div>
                @endforelse

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 p-3" style="background:var(--krm-off-white);border-radius:var(--krm-radius-sm);">
                    <div>
                        <strong style="color:var(--krm-forest);">Rencanakan Kunjungan Edukasi</strong>
                        <p class="krm-muted small mb-0">Booking sesi khusus untuk institusi pendidikan Anda.</p>
                    </div>
                    <a href="{{ route('hubungi-kami') }}" class="btn krm-btn krm-btn--primary" style="background-color:var(--krm-forest);">Reservasi Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Pendaftaran Edukasi --}}
    <div class="modal fade" id="daftarEdukasiModal" tabindex="-1" aria-labelledby="daftarEdukasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background:var(--krm-forest);color:#fff;">
                    <h5 class="modal-title" id="daftarEdukasiModalLabel"><i class="fa-solid fa-user-plus me-2"></i>Daftar Kegiatan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('edukasi.register') }}" method="POST">
                    @csrf
                    <input type="hidden" name="event_id" id="edukasi_event_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kegiatan</label>
                            <input type="text" class="form-control" id="edukasi_event_title" readonly style="background:#f8f9fa;">
                        </div>
                        <div class="mb-3">
                            <label for="nama_penanggung_jawab" class="form-label">Nama Penanggung Jawab <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_penanggung_jawab" name="nama_penanggung_jawab" required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label for="instansi" class="form-label">Instansi / Sekolah <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="instansi" name="instansi" required maxlength="150">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label for="no_whatsapp" class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_whatsapp" name="no_whatsapp" required maxlength="20" placeholder="08xx-xxxx-xxxx">
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_peserta" class="form-label">Jumlah Peserta <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="jumlah_peserta" name="jumlah_peserta" required min="1" max="200">
                        </div>
                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" maxlength="500"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn krm-btn krm-btn--primary" style="background-color:var(--krm-forest);">Kirim Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Mitra Pendidikan --}}
    <section class="text-center">
        <div class="container">
            <div class="krm-card-plain mx-auto" style="max-width:760px;background:var(--krm-off-white);">
                <h2 class="h5 fw-bold" style="color:var(--krm-forest);">Mitra Pendidikan Kami</h2>
                <p class="krm-muted">Bergabunglah dengan puluhan institusi yang telah menjadikan Kebun Raya Mangrove sebagai laboratorium alam terbuka untuk kurikulum mereka.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
                    @for ($i = 0; $i < 4; $i++)
                        <span style="width:60px;height:60px;border-radius:10px;background:#fff;border:1px solid var(--krm-border);display:flex;align-items:center;justify-content:center;">
                            <i class="fa-solid fa-graduation-cap krm-muted"></i>
                        </span>
                    @endfor
                </div>
            </div>
        </div>
    </section>

@endsection