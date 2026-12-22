<?php

use App\Models\EducationEvent;
use App\Models\EducationRegistration;
use App\Models\User;

function makeEducationEvent(array $overrides = []): EducationEvent
{
    return EducationEvent::create(array_merge([
        'judul' => 'Eksplorasi Jalur Kayu',
        'deskripsi' => 'Menelusuri jalur kayu kawasan mangrove.',
        'tanggal' => '2026-10-24',
        'waktu' => '08:00 – 11:00 WIB',
        'lokasi' => 'Zona Utara',
        'tipe' => 'Tur Sekolah',
        'kuota' => 10,
        'is_active' => true,
    ], $overrides));
}

test('halaman terangin menampilkan jadwal edukasi aktif', function () {
    makeEducationEvent(['judul' => 'Pembibitan Mangrove']);

    $this->get('/terangin')
        ->assertOk()
        ->assertSee('Pembibitan Mangrove')
        ->assertSee('Daftar Kegiatan');
});

test('pengunjung dapat mendaftar kegiatan edukasi', function () {
    $event = makeEducationEvent();

    $response = $this->from('/terangin')->post(route('edukasi.register'), [
        'event_id' => $event->id,
        'nama_penanggung_jawab' => 'Budi Santoso',
        'instansi' => 'SD Negeri Surabaya 1',
        'email' => 'budi@example.com',
        'no_whatsapp' => '081234567890',
        'jumlah_peserta' => 5,
        'catatan' => 'Rombongan siswa kelas 5',
    ]);

    $response->assertRedirect('/terangin');
    $response->assertSessionHas('success');

    $registration = EducationRegistration::first();
    expect($registration)->not->toBeNull()
        ->and($registration->education_event_id)->toBe($event->id)
        ->and($registration->nama_penanggung_jawab)->toBe('Budi Santoso')
        ->and($registration->status)->toBe('menunggu')
        ->and($registration->kode_pendaftaran)->toStartWith('EDK-');
});

test('pendaftaran melebihi sisa kuota ditolak', function () {
    $event = makeEducationEvent(['kuota' => 10]);

    EducationRegistration::create([
        'education_event_id' => $event->id,
        'kode_pendaftaran' => 'EDK-EXIST01',
        'nama_penanggung_jawab' => 'Pendaftar Lama',
        'instansi' => 'SMP Negeri 2',
        'email' => 'lama@example.com',
        'no_whatsapp' => '081111111111',
        'jumlah_peserta' => 8,
        'status' => 'disetujui',
    ]);

    $response = $this->from('/terangin')->post(route('edukasi.register'), [
        'event_id' => $event->id,
        'nama_penanggung_jawab' => 'Pendaftar Baru',
        'instansi' => 'SMA Negeri 3',
        'email' => 'baru@example.com',
        'no_whatsapp' => '082222222222',
        'jumlah_peserta' => 5,
    ]);

    $response->assertRedirect('/terangin');
    $response->assertSessionHasErrors('jumlah_peserta');
    expect(EducationRegistration::count())->toBe(1);
});

test('admin dapat membuat jadwal edukasi', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)->post(route('admin.edukasi.store'), [
        'judul' => 'Workshop Baru',
        'deskripsi' => 'Deskripsi workshop',
        'tanggal' => '2026-12-01',
        'waktu' => '09:00 – 12:00 WIB',
        'lokasi' => 'Pusat Konservasi',
        'tipe' => 'Workshop',
        'kuota' => 20,
    ]);

    $response->assertSessionHas('success');
    expect(EducationEvent::where('judul', 'Workshop Baru')->exists())->toBeTrue();
});

test('admin dapat menyetujui atau menolak pendaftar', function () {
    $admin = User::factory()->create();
    $event = makeEducationEvent();

    $registration = EducationRegistration::create([
        'education_event_id' => $event->id,
        'kode_pendaftaran' => 'EDK-TEST01',
        'nama_penanggung_jawab' => 'Peserta',
        'instansi' => 'Instansi',
        'email' => 'peserta@example.com',
        'no_whatsapp' => '08123456789',
        'jumlah_peserta' => 2,
        'status' => 'menunggu',
    ]);

    $this->actingAs($admin)
        ->put(route('admin.edukasi.pendaftar.status', $registration->id), ['status' => 'disetujui'])
        ->assertSessionHas('success');

    expect($registration->fresh()->status)->toBe('disetujui');
});
