<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('guests are redirected to login on all admin routes', function (string $uri) {
    $this->get($uri)->assertRedirect('/login');
})->with([
    '/admin-dashboard',
    '/tambah-program',
    '/admin/program',
    '/admin/csr',
    '/admin/pesan',
    '/admin/aktivitas',
    '/admin/manajemen',
]);

test('inactive user cannot log in', function () {
    $user = User::factory()->inactive()->create();

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();
    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('status');
});

test('active user login updates last_seen timestamp', function () {
    $user = User::factory()->create(['last_seen' => null]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard', absolute: false));

    expect($user->fresh()->last_seen)->not->toBeNull();
});

test('authenticated user deactivated mid-session is logged out on admin route', function () {
    $user = User::factory()->inactive()->create();

    $response = $this->actingAs($user)->get('/admin-dashboard');

    $this->assertGuest();
    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('status');
});

test('admin can update own profile via modal route', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from('/admin-dashboard')
        ->put(route('admin.profile.update'), [
            'name' => 'Admin Updated',
            'email' => 'updated@krm.id',
            'password' => 'newpassword123',
        ]);

    $response->assertRedirect('/admin-dashboard');
    $response->assertSessionHas('success');

    $user->refresh();
    expect($user->name)->toBe('Admin Updated')
        ->and($user->email)->toBe('updated@krm.id')
        ->and(Hash::check('newpassword123', $user->password))->toBeTrue();
});

test('public contact form is rate limited', function () {
    $payload = [
        'nama' => 'Pengunjung',
        'email' => 'pengunjung@example.com',
        'telepon' => '08123456789',
        'topik' => 'Kunjungan & Edukasi',
        'pesan' => 'Halo KRM Surabaya',
    ];

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('hubungi-kami.store'), $payload)->assertRedirect(route('hubungi-kami'));
    }

    $this->post(route('hubungi-kami.store'), $payload)->assertStatus(429);
});

test('public csr submission form is rate limited', function () {
    $payload = [
        'nama' => 'Budi',
        'perusahaan' => 'PT Hijau',
        'email' => 'budi@hijau.co.id',
        'kategori' => 'bibit',
        'pesan' => 'Ingin kerja sama penanaman bibit.',
    ];

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('csr.pengajuan.store'), $payload)->assertRedirect();
    }

    $this->post(route('csr.pengajuan.store'), $payload)->assertStatus(429);
});

test('unused program_content resource route is removed', function () {
    $this->get('/program_content')->assertNotFound();
});
