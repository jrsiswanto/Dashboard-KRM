<?php

use App\Models\Program;
use App\Models\ProgramContent;
use App\Models\User;

function createBiodiversitasProgram(): Program
{
    return Program::create([
        'nama' => 'biodiversitas',
        'judul' => 'Kekayaan Ekosistem Mangrove',
        'deskripsi' => 'Jelajahi keanekaragaman flora dan fauna.',
        'gambar_utama' => 'biodiversitas-hero.jpg',
        'status' => true,
    ]);
}

function createSpeciesContent(Program $program, array $attributes): ProgramContent
{
    return ProgramContent::create(array_merge([
        'program_id' => $program->id,
        'deskripsi' => 'Deskripsi spesies.',
        'gambar' => 'biodiversitas-1.jpg',
    ], $attributes));
}

test('halaman biodiversitas menampilkan daftar spesies', function () {
    $program = createBiodiversitasProgram();
    createSpeciesContent($program, [
        'judul' => 'Rhizophora mucronata (Bakau Kurap)',
        'kategori' => 'flora',
        'nama_ilmiah' => 'Rhizophora mucronata',
    ]);

    $this->get('/biodiversitas')
        ->assertOk()
        ->assertSee('Rhizophora mucronata')
        ->assertSee('Flora Mangrove');
});

test('filter kategori flora hanya menampilkan spesies flora', function () {
    $program = createBiodiversitasProgram();
    createSpeciesContent($program, [
        'judul' => 'Rhizophora mucronata (Bakau Kurap)',
        'kategori' => 'flora',
        'nama_ilmiah' => 'Rhizophora mucronata',
    ]);
    createSpeciesContent($program, [
        'judul' => 'Kepiting Bakau (Scylla serrata)',
        'kategori' => 'fauna',
        'nama_ilmiah' => 'Scylla serrata',
    ]);

    $this->get('/biodiversitas?kategori=flora')
        ->assertOk()
        ->assertSee('Rhizophora mucronata')
        ->assertDontSee('Kepiting Bakau');
});

test('pencarian berdasarkan nama ilmiah menyaring hasil', function () {
    $program = createBiodiversitasProgram();
    createSpeciesContent($program, [
        'judul' => 'Rhizophora mucronata (Bakau Kurap)',
        'kategori' => 'flora',
        'nama_ilmiah' => 'Rhizophora mucronata',
    ]);
    createSpeciesContent($program, [
        'judul' => 'Avicennia marina (Api-Api Putih)',
        'kategori' => 'flora',
        'nama_ilmiah' => 'Avicennia marina',
    ]);

    $this->get('/biodiversitas?q=Rhizophora')
        ->assertOk()
        ->assertSee('Rhizophora mucronata (Bakau Kurap)')
        ->assertDontSee('Avicennia marina (Api-Api Putih)');
});

test('admin dapat menyimpan konten dengan kategori dan nama ilmiah', function () {
    $program = createBiodiversitasProgram();
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)->post(route('admin.program.save'), [
        'program_id' => $program->id,
        'nama' => 'biodiversitas',
        'judul' => 'Kekayaan Ekosistem Mangrove',
        'deskripsi' => 'Jelajahi keanekaragaman flora dan fauna.',
        'status' => 1,
        'contents' => [
            [
                'judul' => 'Avicennia marina (Api-Api Putih)',
                'kategori' => 'flora',
                'nama_ilmiah' => 'Avicennia marina',
                'deskripsi' => 'Spesies pelopor.',
            ],
        ],
    ]);

    $response->assertSessionHas('success');

    $content = ProgramContent::where('program_id', $program->id)->first();
    expect($content)->not->toBeNull()
        ->and($content->kategori)->toBe('flora')
        ->and($content->nama_ilmiah)->toBe('Avicennia marina');
});
