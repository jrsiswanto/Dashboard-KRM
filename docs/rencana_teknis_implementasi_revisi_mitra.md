# Blueprint & Rencana Teknis Implementasi Revisi Mitra (Dashboard-KRM)

Dokumen ini adalah panduan teknis **to-the-point** untuk mengeksekusi **10 poin revisi mitra** sekaligus menutup **bug & celah keamanan eksisting** pada aplikasi **Dashboard-KRM (Laravel 12)**. Setiap bagian disusun dengan pola: **Konsep & Logika → Perubahan Database → Kode yang Diganti (Before/After) → Kode Baru yang Ditulis**.

---

## Ringkasan Keputusan Arsitektur & Dependensi Baru

| Aspek | Keputusan Teknis |
| :--- | :--- |
| **RBAC & User CRUD** | `spatie/laravel-permission` (granular permission per modul yang bisa dicentang per role/user) + middleware status `aktif` (`EnsureUserIsActive`) |
| **Toko Online Produk** | Tabel `products`, `orders`, `order_items` terpisah + Keranjang via Session + Payment Gateway **Midtrans Snap** (`midtrans/midtrans-php`) + Webhook verifikasi SHA-512 |
| **Pendaftaran Edukasi** | Tabel `education_events` (CRUD jadwal & kuota) + `education_registrations` (cek sisa kuota atomic `lockForUpdate`) |
| **Multi-bahasa (ID/EN)** | **Full Bilingual** seluruh halaman publik: kamus `lang/id/` & `lang/en/` untuk teks statis + kolom `_en` di DB + Trait `HasLocalizedAttributes` |
| **Galeri & Peta** | Foto upload ke `public/assets/galeri/` + Video via **embed URL YouTube/sosmed**; Peta Google Maps `<iframe>` titik resmi **Kebun Raya Mangrove Surabaya (Gunung Anyar)** |
| **Laporan PDF** | Tabel `reports` + upload PDF ke `public/assets/laporan/` + tracking `download_count` |

### Paket Composer Baru yang Dipasang
```bash
composer require spatie/laravel-permission
composer require midtrans/midtrans-php
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

### ERD Baru & Modifikasi Skema Database

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "disinkronkan dengan Spatie Role"
        string status "aktif / nonaktif"
        timestamp last_seen
    }

    ROLES_PERMISSIONS_SPATIE {
        bigint id PK
        string name "roles, permissions, model_has_roles, model_has_permissions, role_has_permissions"
    }
    USERS }o--o{ ROLES_PERMISSIONS_SPATIE : "Spatie HasRoles"

    PROGRAMS ||--o{ PROGRAM_CONTENTS : "hasMany"
    PROGRAMS {
        bigint id PK
        string nama
        string judul
        string judul_en "BARU"
        text deskripsi
        text deskripsi_en "BARU"
        string gambar_utama
        boolean status
    }

    PROGRAM_CONTENTS {
        bigint id PK
        bigint program_id FK
        string kategori "BARU: flora / fauna / umum"
        string nama_ilmiah "BARU: nullable"
        string judul
        string judul_en "BARU"
        text deskripsi
        text deskripsi_en "BARU"
        string gambar
    }

    EDUCATION_EVENTS ||--o{ EDUCATION_REGISTRATIONS : "hasMany"
    EDUCATION_EVENTS {
        bigint id PK
        string judul
        string judul_en
        text deskripsi
        text deskripsi_en
        date tanggal
        string waktu "08:00 - 11:00 WIB"
        string lokasi
        string tipe "Tur Sekolah / Workshop / Webinar"
        int kuota
        boolean is_active
    }

    EDUCATION_REGISTRATIONS {
        bigint id PK
        bigint education_event_id FK
        string kode_pendaftaran UK
        string nama_penanggung_jawab
        string instansi
        string email
        string no_whatsapp
        int jumlah_peserta
        text catatan
        string status "menunggu / disetujui / ditolak"
    }

    PRODUCTS ||--o{ ORDER_ITEMS : "hasMany"
    PRODUCTS {
        bigint id PK
        string nama
        string nama_en
        string slug UK
        text deskripsi
        text deskripsi_en
        unsignedBigInteger harga
        int stok
        string satuan "botol / pack / pcs"
        string gambar
        boolean is_featured
        boolean is_active
    }

    ORDERS ||--o{ ORDER_ITEMS : "hasMany"
    ORDERS {
        bigint id PK
        string order_code UK
        string customer_name
        string customer_email
        string customer_phone
        text shipping_address
        unsignedBigInteger total_amount
        string payment_status "pending / paid / expired / cancelled / failed"
        string order_status "menunggu_bayar / diproses / dikirim / selesai / dibatalkan"
        string snap_token "nullable"
        string midtrans_transaction_id "nullable"
        string payment_type "nullable"
        timestamp paid_at "nullable"
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name
        unsignedBigInteger price
        int quantity
        unsignedBigInteger subtotal
    }

    GALLERIES {
        bigint id PK
        string judul
        string judul_en
        text deskripsi
        text deskripsi_en
        string tipe "foto / video"
        string file_path "nullable"
        string video_url "nullable"
        string kategori "konservasi / edukasi / csr / produk"
        date tanggal
        boolean is_active
    }

    MITRAS {
        bigint id PK
        string nama_instansi "RENAME dari nama_perusahaan/instansi"
        string kategori_mitra "BARU: csr / pendidikan"
        string logo "BARU: nullable"
        string jenis_kontribusi
        string jumlah
        string tahun
        string status "AKTIF / SELESAI"
    }

    REPORTS {
        bigint id PK
        string judul
        string judul_en
        string kategori "csr / karbon-trading / produk-olahan / tahunan"
        string tahun
        string file_path
        unsignedInteger download_count
        boolean is_active
    }
```

---

## Bagian 0: Audit Bug Eksisting & Security Hardening (Wajib Dikerjakan Pertama)

Sebelum menambah fitur baru, audit kode asli menemukan **8 bug & celah keamanan kritis** yang harus dibenahi agar fitur baru berjalan di fondasi yang aman.

| # | Temuan di Kode Asli | Lokasi File | Risiko / Dampak | Solusi Teknis |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Rute `/admin/csr`, `/admin/pesan`, `/admin/aktivitas`, `/admin/program`, `/tambah-program`, `program_content` berada **di luar** `middleware('auth')` | `routes/web.php` (L28-59, L82-97) | Siapa pun tanpa login bisa akses & hapus data CMS lewat URL langsung | Pindahkan semua rute admin ke grup `middleware(['auth', 'active'])` + `permission:...` |
| 2 | Mismatch nama kolom tabel `mitras`: migrasi & seeder pakai `nama_perusahaan/instansi`, `jenis_kontribusi`, `jumlah`, `tahun`, sedangkan `Mitra.php` & `MitraController.php` pakai `nama_perusahaan`, `program_krm`, `dukungan`, `periode` | `app/Models/Mitra.php`, `app/Http/Controllers/MitraController.php` | CRUD Tambah/Edit Mitra gagal/error SQL | Buat migrasi `renameColumn('nama_perusahaan/instansi', 'nama_instansi')` lalu samakan Model, Controller, Seeder, dan Blade |
| 3 | Kolom `last_seen` tidak pernah di-update & salah nama di view (`$user->last_active`) | `resources/views/pages/admin/manajemen.blade.php` (L176) | Kolom "Terakhir Aktif" selalu menampilkan *"Belum pernah login"* | Update `last_seen` saat login & di middleware; ganti view menjadi `$user->last_seen?->diffForHumans()` |
| 4 | Form modal Edit Profil di sidebar mengarah ke `PUT /admin/profile/{id}` yang **belum ada** di `routes/web.php` | `resources/views/layouts/admin.blade.php` (L318) | Submit profil di admin menghasilkan 404 | Arahkan ke rute `profile.admin.update` (`PUT /admin/profile`) dan hanya izinkan update `auth()->user()` sendiri |
| 5 | Bug highlight sidebar `request()->routeIs('admin-csr')` (seharusnya `admin.csr`) | `resources/views/layouts/admin.blade.php` (L162) | Menu aktif Pelaporan CSR tidak tersorot | Ganti ke `request()->routeIs('admin.csr*')` |
| 6 | Hapus gambar lama di `ProgramAdminController` pakai `Storage::disk('public')` padahal upload pakai `public_path('assets')` | `app/Http/Controllers/ProgramAdminController.php` (L50-55) | File lama tidak pernah terhapus (orphan files) | Ganti pakai `File::exists(public_path('assets/' . $file))` & `File::delete(...)` |
| 7 | Duplikasi: rute `GET /hubungi-kami` dobel; method `manajemen*` dobel di `AdminController` & `UserController` | `routes/web.php` (L24 & L36), `AdminController.php` (L93-180) | Dead code & rawan konflik | Hapus `hubungiKami` dari `PageController` dan hapus method `manajemen*` dari `AdminController` |
| 8 | Mojibake `'PERTAMΙΝΑ'` di `MitraSeeder.php` (L19) & akun `admin@krm.com` tidak diberi role `super-admin`; file arsip sampah (`program.blade.zip`, `admin.zip`, `PengajuanCsr.php` kosong) | `database/seeders/MitraSeeder.php`, `DatabaseSeeder.php` | Data mitra rusak & akun default gagal masuk halaman `super-admin` | Perbaiki string `'PERTAMINA'`, assign role Spatie di seeder, hapus file sampah |

### Kode yang Diganti (Before → After) untuk Bug Kritis

#### 1. `app/Http/Controllers/ProgramAdminController.php` (Sinkronisasi hapus file gambar)
```php
// BEFORE (L48-57)
if ($request->hasFile('gambar_utama')) {
    if ($program->gambar_utama && Storage::disk('public')->exists('assets/'.$program->gambar_utama)) {
        Storage::disk('public')->delete('assets/'.$program->gambar_utama);
    }
    $file = $request->file('gambar_utama');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('assets'), $filename);
    $program->gambar_utama = $filename;
}

// AFTER
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

if ($request->hasFile('gambar_utama')) {
    $oldPath = public_path('assets/' . $program->gambar_utama);
    if ($program->gambar_utama && File::exists($oldPath)) {
        File::delete($oldPath);
    }
    $file = $request->file('gambar_utama');
    $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('assets'), $filename);
    $program->gambar_utama = $filename;
}
```

#### 2. `resources/views/layouts/admin.blade.php` (Fix modal profil & sidebar active state)
```blade
{{-- BEFORE (L162) --}}
{{ request()->routeIs('admin-csr') ? 'bg-primary text-on-primary' : '...' }}

{{-- AFTER --}}
{{ request()->routeIs('admin.csr*') ? 'bg-primary text-on-primary' : '...' }}

{{-- BEFORE (L318) --}}
<form action="{{ url('/admin/profile/' . auth()->id()) }}" method="POST" class="flex flex-col gap-4">

{{-- AFTER --}}
<form action="{{ route('admin.profile.update') }}" method="POST" class="flex flex-col gap-4">
```

---

## Poin 1: Penghapusan Fitur Registrasi Publik

### Konsep & Alur Logika
- Pintu registrasi mandiri (`/register`) dimatikan di level routing dan UI agar tidak ada pengunjung luar yang bisa mendaftar dan masuk CMS.
- Semua akun internal hanya dibuat oleh admin berwenang melalui modul **Manajemen Pengguna**.

### Kode yang Diganti (Before → After)

#### 1. `routes/auth.php` (L14-19)
```php
// BEFORE
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', ...);

// AFTER (hapus route register & import RegisteredUserController)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    // ... forgot-password & reset-password tetap dipertahankan
```

#### 2. `resources/views/auth/login.blade.php` (L70-74)
```blade
{{-- BEFORE --}}
<!-- Link ke Halaman Register -->
<div class="text-center mt-4">
    <span class="text-sm text-on-surface-variant">Belum Punya Akun?</span>
    <a href="{{ route('register') }}" class="text-sm font-semibold text-primary hover:text-primary-container transition ml-1">Daftar di sini</a>
</div>

{{-- AFTER --}}
{{-- Blok link registrasi dihapus sepenuhnya --}}
```

> Opsional kebersihan kode: hapus `app/Http/Controllers/Auth/RegisteredUserController.php` dan `resources/views/auth/register.blade.php` setelah memastikan test Breeze yang memanggil `route('register')` disesuaikan/dihapus.

---

## Poin 2: User CRUD + Granular RBAC (`spatie/laravel-permission`)

### Konsep & Alur Logika
1. **Autentikasi + Cek Status Aktif:**
   - Saat login (`LoginRequest::authenticate()`), cek apakah `user->status === 'aktif'`. Jika `nonaktif`, langsung `Auth::logout()` dan lempar `ValidationException`.
   - Middleware `EnsureUserIsActive` mengecek di setiap request admin — jika akun dinonaktifkan saat sedang login, sesi langsung diputus otomatis + mencatat `last_seen` (dibatasi tiap 5 menit agar tidak membebani DB).
2. **RBAC Granular via Spatie Laravel Permission:**
   - Setiap modul admin memiliki permission spesifik sehingga saat membuat/mengedit user di **Manajemen Pengguna**, Super Admin bisa memilih **Role preset** (`super-admin`, `operator-field`, `admin-toko`, `custom`) **sekaligus mencentang permission khusus per akun** (`syncPermissions()`):
     - `dashboard.view`
     - `programs.manage` (CRUD Program & Spesies Biodiversitas)
     - `activities.manage` (CRUD Aktivitas Lapangan)
     - `education.manage` (CRUD Jadwal Edukasi & Approval Pendaftar)
     - `products.manage` (CRUD Produk Olahan)
     - `orders.manage` (Lihat & Proses Pesanan Toko Online)
     - `galleries.manage` (CRUD Galeri Foto/Video)
     - `csr.manage` (CRUD Mitra & Review Pengajuan CSR)
     - `reports.manage` (CRUD Laporan PDF)
     - `contacts.manage` (Kelola Kotak Masuk Hubungi Kami)
     - `users.manage` (CRUD Pengguna & Pengaturan Hak Akses)
   - Di `AppServiceProvider::boot()`, pasang `Gate::before` agar role `super-admin` otomatis memiliki seluruh akses tanpa perlu dicek satu-satu.
   - Di sidebar `layouts/admin.blade.php`, bungkus tiap menu dengan `@can('...')` agar akun hanya melihat menu yang memang menjadi hak aksesnya.
   - Cegah admin menghapus atau menonaktifkan akun dirinya sendiri di `UserController`.

### Kode yang Diganti (Before → After)

#### 1. `app/Models/User.php`
```php
// BEFORE
class User extends Authenticatable
{
    use HasFactory, Notifiable;

// AFTER
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen' => 'datetime', // TAMBAHAN agar ->diffForHumans() bekerja
        ];
    }
```

#### 2. `app/Http/Requests/Auth/LoginRequest.php` (L41-54)
```php
// AFTER
public function authenticate(): void
{
    $this->ensureIsNotRateLimited();

    if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    $user = Auth::user();
    if (strtolower((string) $user->status) !== 'aktif') {
        Auth::logout();
        throw ValidationException::withMessages([
            'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin KRM.',
        ]);
    }

    $user->forceFill(['last_seen' => now()])->save();
    RateLimiter::clear($this->throttleKey());
}
```

#### 3. `bootstrap/app.php` (Registrasi Middleware Spatie, Active, Locale, & CSRF Exception Midtrans)
```php
// BEFORE (L13-15)
->withMiddleware(function (Middleware $middleware): void {
    //
})

// AFTER
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetLocale;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        SetLocale::class,
    ]);

    $middleware->alias([
        'active' => EnsureUserIsActive::class,
        'role' => RoleMiddleware::class,
        'permission' => PermissionMiddleware::class,
        'role_or_permission' => RoleOrPermissionMiddleware::class,
    ]);

    // Penting untuk Poin 4: Webhook Midtrans tidak mengirim CSRF token
    $middleware->validateCsrfTokens(except: [
        'midtrans/webhook',
    ]);
})
```

#### 4. `app/Http/Controllers/UserController.php` (Upgrade CRUD + Checkbox Permission)
```php
// AFTER (inti perubahan pada index, store, update, destroy)
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

public function index(Request $request)
{
    $query = User::with(['roles', 'permissions']);
    // ... filter search, role, status tetap sama
    $users = $query->latest()->paginate(10)->withQueryString();
    $totalUsers = User::count();
    $roles = Role::with('permissions')->get();
    $permissions = Permission::orderBy('name')->get();

    return view('pages.admin.manajemen', compact('users', 'totalUsers', 'roles', 'permissions'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|unique:users,email',
        'password'      => 'required|string|min:8',
        'role'          => 'required|exists:roles,name',
        'status'        => 'required|in:aktif,nonaktif',
        'permissions'   => 'nullable|array',
        'permissions.*' => 'exists:permissions,name',
    ]);

    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role'     => $validated['role'],
        'status'   => $validated['status'],
    ]);

    $user->syncRoles([$validated['role']]);
    // Jika bukan super-admin, sinkronkan permission granular yang dicentang
    $user->syncPermissions($validated['role'] === 'super-admin' ? [] : ($validated['permissions'] ?? []));

    return redirect()->route('manajemen')->with('success', 'Pengguna berhasil ditambahkan.');
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    // ... validasi sama seperti store (password nullable, email ignore($user->id))
    if ($user->id === auth()->id() && $request->status === 'nonaktif') {
        return back()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
    }
    // ... update user, $user->syncRoles([$validated['role']]), $user->syncPermissions(...)
}

public function destroy($id)
{
    $user = User::findOrFail($id);
    if ($user->id === auth()->id()) {
        return back()->withErrors(['delete' => 'Anda tidak dapat menghapus akun sendiri.']);
    }
    $user->delete();
    return redirect()->route('manajemen')->with('success', 'Pengguna berhasil dihapus.');
}
```

### Kode Baru yang Ditulis

#### 1. `app/Http/Middleware/EnsureUserIsActive.php`
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || strtolower((string) $user->status) !== 'aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi dihentikan karena akun Anda tidak aktif.']);
        }

        // Update last_seen maksimal 1x setiap 5 menit
        if (! $user->last_seen || $user->last_seen->lt(now()->subMinutes(5))) {
            $user->forceFill(['last_seen' => now()])->saveQuietly();
        }

        return $next($request);
    }
}
```

#### 2. `database/seeders/RolePermissionSeeder.php`
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view', 'programs.manage', 'activities.manage',
            'education.manage', 'products.manage', 'orders.manage',
            'galleries.manage', 'csr.manage', 'reports.manage',
            'contacts.manage', 'users.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->syncPermissions($permissions);

        $operator = Role::firstOrCreate(['name' => 'operator-field']);
        $operator->syncPermissions([
            'dashboard.view', 'programs.manage', 'activities.manage',
            'education.manage', 'galleries.manage',
        ]);

        $adminToko = Role::firstOrCreate(['name' => 'admin-toko']);
        $adminToko->syncPermissions([
            'dashboard.view', 'products.manage', 'orders.manage',
        ]);
    }
}
```

#### 3. `app/Providers/AppServiceProvider.php` (Super Admin Bypass)
```php
use Illuminate\Support\Facades\Gate;

public function boot(): void
{
    Gate::before(fn ($user, $ability) => $user->hasRole('super-admin') ? true : null);
}
```

#### 4. Struktur Rute Admin Terproteksi (`routes/web.php`)
```php
Route::middleware(['auth', 'active'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'Dasboard'])
        ->middleware('permission:dashboard.view')->name('admin.dashboard');

    Route::put('/profile', [ProfileController::class, 'updateAdminProfile'])
        ->name('admin.profile.update');

    Route::middleware('permission:users.manage')->prefix('manajemen')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('manajemen');
        Route::post('/', 'store')->name('manajemen.store');
        Route::put('/{id}', 'update')->name('manajemen.update');
        Route::delete('/{id}', 'destroy')->name('manajemen.destroy');
    });

    Route::middleware('permission:programs.manage')->prefix('program')->controller(ProgramAdminController::class)->group(function () {
        Route::get('/', 'index')->name('admin.program');
        Route::get('/api/{id}', 'getProgramData');
        Route::post('/save', 'save')->name('admin.program.save');
        Route::delete('/{id}', 'destroy')->name('admin.program.destroy');
    });

    Route::middleware('permission:activities.manage')->prefix('aktivitas')->as('activity.')->controller(AdminController::class)->group(function () {
        Route::get('/', 'activityIndex')->name('index');
        Route::post('/', 'activityStore')->name('store');
        Route::put('/{id}', 'activityUpdate')->name('update');
        Route::delete('/{id}', 'activityDestroy')->name('destroy');
    });

    Route::middleware('permission:csr.manage')->prefix('csr')->controller(MitraController::class)->group(function () {
        Route::get('/', 'index')->name('admin.csr');
        Route::post('/', 'store')->name('admin.csr.store');
        Route::put('/{id}', 'update')->name('admin.csr.update');
        Route::delete('/{id}', 'destroy')->name('admin.csr.destroy');
        Route::put('/pengajuan/{id}/read', 'readPengajuan')->name('admin.csr.pengajuan.read');
        Route::delete('/pengajuan/{id}', 'destroyPengajuan')->name('admin.csr.pengajuan.destroy');
    });

    Route::middleware('permission:contacts.manage')->prefix('pesan')->controller(ContactController::class)->group(function () {
        Route::get('/', 'adminIndex')->name('admin.contact');
        Route::patch('/{contact}/dibaca', 'markAsRead')->name('admin.contact.read');
        Route::delete('/{contact}', 'destroy')->name('admin.contact.destroy');
    });

    // Modul baru: education.manage, products.manage, orders.manage, galleries.manage, reports.manage
});
```

---

## Poin 3: Pendaftaran Kegiatan Edukasi (Dinamis + Validasi Kuota)

### Konsep & Alur Logika
- Jadwal kegiatan yang sebelumnya hardcoded di `resources/views/pages/terangin.blade.php` (L68-88) dipindah ke tabel `education_events` agar admin bisa CRUD jadwal, jam, lokasi, tipe, dan kuota.
- Setiap item jadwal di halaman publik menampilkan **sisa kuota** (`kuota - total peserta status menunggu/disetujui`) dan tombol **"Daftar Kegiatan"** (disabled jika penuh).
- Saat pengunjung submit modal pendaftaran, `EducationRegistrationController@store` menggunakan **`DB::transaction()` + `lockForUpdate()`** pada baris `education_events` agar tidak terjadi *overbooking* saat banyak orang mendaftar bersamaan.
- Admin mengelola jadwal & menyetujui/menolak pendaftar di menu baru **Kegiatan Edukasi** (`permission:education.manage`).

### Perubahan Database (2 Migrasi Baru)
```php
// 1) database/migrations/xxxx_create_education_events_table.php
Schema::create('education_events', function (Blueprint $table) {
    $table->id();
    $table->string('judul', 200);
    $table->string('judul_en', 200)->nullable();
    $table->text('deskripsi')->nullable();
    $table->text('deskripsi_en')->nullable();
    $table->date('tanggal');
    $table->string('waktu', 80);          // contoh: "08:00 – 11:00 WIB"
    $table->string('lokasi', 150);        // contoh: "Zona Utara"
    $table->string('tipe', 60);           // Tur Sekolah, Workshop, Webinar
    $table->unsignedInteger('kuota')->default(30);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

// 2) database/migrations/xxxx_create_education_registrations_table.php
Schema::create('education_registrations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('education_event_id')->constrained('education_events')->cascadeOnDelete();
    $table->string('kode_pendaftaran', 30)->unique();
    $table->string('nama_penanggung_jawab', 150);
    $table->string('instansi', 150);
    $table->string('email', 150);
    $table->string('no_whatsapp', 30);
    $table->unsignedInteger('jumlah_peserta');
    $table->text('catatan')->nullable();
    $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
    $table->timestamps();
});
```

### Kode yang Diganti (Before → After)
- **`app/Http/Controllers/PageController.php` (`terangin()`):**
```php
// BEFORE
public function terangin() { return view('pages.terangin'); }

// AFTER
public function terangin()
{
    $events = EducationEvent::where('is_active', true)
        ->whereDate('tanggal', '>=', today())
        ->withSum(['registrations as peserta_terdaftar' => fn ($q) => $q->whereIn('status', ['menunggu', 'disetujui'])], 'jumlah_peserta')
        ->orderBy('tanggal')
        ->get();

    $mitraPendidikan = Mitra::where('kategori_mitra', 'pendidikan')
        ->where('status', 'AKTIF')
        ->get()
        ->unique('nama_instansi');

    return view('pages.terangin', compact('events', 'mitraPendidikan'));
}
```
- **`resources/views/pages/terangin.blade.php` (L68-96):** Ganti 3 blok statis `.krm-timeline-item` menjadi `@forelse($events as $event)` + badge sisa kuota + tombol `data-bs-toggle="modal" data-bs-target="#daftarEdukasiModal"` yang mengisi `event_id`, `event_title`, dan `max` input `jumlah_peserta`.

### Kode Baru yang Ditulis
- **`app/Models/EducationEvent.php`** (pakai trait `HasLocalizedAttributes`, relasi `registrations()`, accessor `sisa_kuota`).
- **`app/Models/EducationRegistration.php`** (relasi `event()`).
- **`app/Http/Controllers/EducationController.php`**:
```php
public function register(Request $request)
{
    $data = $request->validate([
        'education_event_id'    => 'required|exists:education_events,id',
        'nama_penanggung_jawab' => 'required|string|max:150',
        'instansi'              => 'required|string|max:150',
        'email'                 => 'required|email|max:150',
        'no_whatsapp'           => 'required|string|max:30',
        'jumlah_peserta'        => 'required|integer|min:1|max:200',
        'catatan'               => 'nullable|string|max:1000',
    ]);

    return DB::transaction(function () use ($data) {
        $event = EducationEvent::whereKey($data['education_event_id'])
            ->where('is_active', true)
            ->lockForUpdate()
            ->firstOrFail();

        $terpakai = $event->registrations()
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->sum('jumlah_peserta');

        $sisa = max(0, $event->kuota - $terpakai);
        if ($data['jumlah_peserta'] > $sisa) {
            return back()->withInput()->withErrors([
                'jumlah_peserta' => "Kuota tidak mencukupi. Sisa kuota saat ini: {$sisa} peserta.",
            ]);
        }

        $reg = EducationRegistration::create([
            ...$data,
            'kode_pendaftaran' => 'EDU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'status'           => 'menunggu',
        ]);

        return back()->with('success', "Pendaftaran berhasil! Kode Anda: {$reg->kode_pendaftaran}. Menunggu konfirmasi admin.");
    });
}
```
- **Route publik:** `POST /edukasi/daftar` (`education.register`).
- **Route admin (`permission:education.manage`):** CRUD `/admin/edukasi/events` + `PATCH /admin/edukasi/pendaftar/{registration}/status`.
- **View admin baru:** `resources/views/pages/admin/edukasi.blade.php` (2 tab: *Jadwal Kegiatan* & *Daftar Pendaftar*).

---

## Poin 4: Toko Online Produk Olahan + Keranjang Session + Midtrans Snap

### Konsep & Alur Logika
1. **Katalog Produk Dinamis:** Memisahkan produk ke tabel `products` tersendiri (tidak menumpang `program_contents`) agar punya `harga`, `stok`, `satuan`, `slug`, `is_active`, dan terjemahan `_en`.
2. **Keranjang Belanja Tanpa Login (Session Cart):**
   - Struktur session `cart`: `[product_id => ['qty' => int]]`.
   - Harga & stok **selalu diambil ulang dari database** saat kalkulasi total/checkout (tidak percaya harga dari input client).
   - Ikon keranjang + badge jumlah item dipasang di `components/navbar.blade.php`.
3. **Checkout + Midtrans Snap + Atomic Stock Locking:**
   - Saat klik **Bayar Sekarang**, sistem dalam `DB::transaction()`:
     1. Lock semua produk terkait (`Product::whereIn(...)->lockForUpdate()->get()`).
     2. Validasi stok cukup untuk setiap item.
     3. Kurangi stok sementara (`decrement('stok', $qty)`) agar tidak dibeli ganda saat menunggu pembayaran.
     4. Simpan `orders` (`payment_status = 'pending'`) & `order_items`.
     5. Request **Snap Token** ke Midtrans API (`\Midtrans\Snap::getSnapToken($params)`) dan simpan ke `orders.snap_token`.
     6. Kosongkan session `cart` dan arahkan ke halaman pembayaran (`orders.pay`) yang membuka popup Midtrans Snap (`window.snap.pay(snapToken)`).
4. **Webhook Midtrans (`POST /midtrans/webhook`) — Verifikasi & Idempotensi:**
   - Validasi signature SHA-512: `hash('sha512', $order_id . $status_code . $gross_amount . config('services.midtrans.server_key'))`.
   - Lock record `Order` (`lockForUpdate()`) agar callback ganda tidak dieksekusi 2 kali:
     - `capture` (accept) / `settlement` → `payment_status = 'paid'`, `order_status = 'diproses'`, `paid_at = now()`.
     - `expire` / `cancel` / `deny` → jika sebelumnya `pending`, ubah ke `expired`/`cancelled`, `order_status = 'dibatalkan'`, dan **kembalikan stok** (`increment('stok', $item->quantity)`).

### Konfigurasi Environment & Services
Tambahkan di `.env` dan `config/services.php`:
```env
MIDTRANS_MERCHANT_ID=
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_IS_PRODUCTION=false
```
```php
// config/services.php
'midtrans' => [
    'merchant_id'   => env('MIDTRANS_MERCHANT_ID'),
    'client_key'    => env('MIDTRANS_CLIENT_KEY'),
    'server_key'    => env('MIDTRANS_SERVER_KEY'),
    'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
],
```

### Perubahan Database (3 Migrasi Baru)
```php
// 1) create_products_table.php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('nama', 180);
    $table->string('nama_en', 180)->nullable();
    $table->string('slug', 200)->unique();
    $table->text('deskripsi');
    $table->text('deskripsi_en')->nullable();
    $table->unsignedBigInteger('harga');
    $table->unsignedInteger('stok')->default(0);
    $table->string('satuan', 50)->default('pcs');
    $table->string('gambar', 255)->nullable();
    $table->boolean('is_featured')->default(false);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

// 2) create_orders_table.php
Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->string('order_code', 40)->unique();
    $table->string('customer_name', 150);
    $table->string('customer_email', 150);
    $table->string('customer_phone', 30);
    $table->text('shipping_address');
    $table->unsignedBigInteger('total_amount');
    $table->enum('payment_status', ['pending', 'paid', 'expired', 'cancelled', 'failed'])->default('pending');
    $table->enum('order_status', ['menunggu_bayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu_bayar');
    $table->string('snap_token', 255)->nullable();
    $table->string('midtrans_transaction_id', 100)->nullable();
    $table->string('payment_type', 50)->nullable();
    $table->timestamp('paid_at')->nullable();
    $table->timestamps();
});

// 3) create_order_items_table.php
Schema::create('order_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
    $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
    $table->string('product_name', 180);
    $table->unsignedBigInteger('price');
    $table->unsignedInteger('quantity');
    $table->unsignedBigInteger('subtotal');
    $table->timestamps();
});
```

### Kode yang Diganti (Before → After)
- **`app/Http/Controllers/PageController.php` (`produkOlahan()`):**
  - Query `Product::where('is_active', true)->orderByDesc('is_featured')->get()` dan `Report::where('kategori', 'produk-olahan')->where('is_active', true)->latest('tahun')->first()`.
- **`resources/views/pages/produk-olahan.blade.php` (L19-48):**
  - Ganti 2 kartu produk hardcoded menjadi `@foreach($products as $product)`.
  - Ganti `<a href="{{ route('hubungi-kami') }}">Beli Sekarang</a>` menjadi form `POST route('cart.add')` dengan input kuantitas (`min="1" max="{{ $product->stok }}"`) dan tombol **"Tambah ke Keranjang"** (tampilkan badge *"Stok Habis"* jika `$product->stok <= 0`).
- **`resources/views/components/navbar.blade.php`:**
  - Tambahkan ikon keranjang belanja menuju `route('cart.index')` dengan badge `collect(session('cart', []))->sum('qty')`.

### Kode Baru yang Ditulis

#### 1. `app/Http/Controllers/CartController.php`
- `index()`: Load produk dari DB berdasarkan key `session('cart')`, hitung subtotal & grand total.
- `add(Request $request)`: Validasi `product_id`, `quantity >= 1`, pastikan total di cart tidak melebihi `product->stok`, simpan ke session `cart`.
- `update(Request $request, Product $product)` & `remove(Product $product)`.

#### 2. `app/Http/Controllers/CheckoutController.php` (Snap Token & Midtrans Webhook)
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'customer_name'    => 'required|string|max:150',
        'customer_email'   => 'required|email|max:150',
        'customer_phone'   => 'required|string|max:30',
        'shipping_address' => 'required|string|max:1000',
    ]);

    $cart = session('cart', []);
    if (empty($cart)) {
        return redirect()->route('produk-olahan')->withErrors(['cart' => 'Keranjang belanja kosong.']);
    }

    $order = DB::transaction(function () use ($validated, $cart) {
        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $total = 0;
        $itemDetails = [];
        $orderItemsPayload = [];

        foreach ($cart as $productId => $row) {
            $product = $products->get($productId);
            $qty = (int) ($row['qty'] ?? 0);

            if (! $product || $qty < 1 || $product->stok < $qty) {
                throw ValidationException::withMessages([
                    'cart' => "Stok produk " . ($product->nama ?? '#'.$productId) . " tidak mencukupi.",
                ]);
            }

            $subtotal = $product->harga * $qty;
            $total += $subtotal;
            $product->decrement('stok', $qty);

            $orderItemsPayload[] = [
                'product_id'   => $product->id,
                'product_name' => $product->nama,
                'price'        => $product->harga,
                'quantity'     => $qty,
                'subtotal'     => $subtotal,
            ];

            $itemDetails[] = [
                'id'       => (string) $product->id,
                'price'    => (int) $product->harga,
                'quantity' => $qty,
                'name'     => Str::limit($product->nama, 50, ''),
            ];
        }

        $order = Order::create([
            'order_code'       => 'KRM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'customer_name'    => $validated['customer_name'],
            'customer_email'   => $validated['customer_email'],
            'customer_phone'   => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'total_amount'     => $total,
            'payment_status'   => 'pending',
            'order_status'     => 'menunggu_bayar',
        ]);

        $order->items()->createMany($orderItemsPayload);

        \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $snapToken = \Midtrans\Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $order->order_code,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email'      => $order->customer_email,
                'phone'      => $order->customer_phone,
            ],
            'item_details' => $itemDetails,
        ]);

        $order->update(['snap_token' => $snapToken]);
        return $order;
    });

    session()->forget('cart');
    return redirect()->route('checkout.pay', $order->order_code);
}

public function webhook(Request $request)
{
    $serverKey = config('services.midtrans.server_key');
    $expected  = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

    if (! hash_equals($expected, (string) $request->signature_key)) {
        return response()->json(['message' => 'Invalid signature'], 403);
    }

    DB::transaction(function () use ($request) {
        $order = Order::with('items')->where('order_code', $request->order_id)->lockForUpdate()->first();
        if (! $order || in_array($order->payment_status, ['paid', 'expired', 'cancelled'])) {
            return; // Idempotent guard
        }

        $txStatus = $request->transaction_status;
        $fraud    = $request->fraud_status;

        if ($txStatus === 'settlement' || ($txStatus === 'capture' && $fraud === 'accept')) {
            $order->update([
                'payment_status'          => 'paid',
                'order_status'            => 'diproses',
                'midtrans_transaction_id' => $request->transaction_id,
                'payment_type'            => $request->payment_type,
                'paid_at'                 => now(),
            ]);
        } elseif (in_array($txStatus, ['expire', 'cancel', 'deny'])) {
            $order->update([
                'payment_status' => $txStatus === 'expire' ? 'expired' : 'cancelled',
                'order_status'   => 'dibatalkan',
            ]);
            // Kembalikan stok produk
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stok', $item->quantity);
                }
            }
        }
    });

    return response()->json(['status' => 'ok']);
}
```
- **Controller & View Admin Baru:**
  - `app/Http/Controllers/Admin/ProductAdminController.php` + `resources/views/pages/admin/produk.blade.php` (`permission:products.manage`).
  - `app/Http/Controllers/Admin/OrderAdminController.php` + `resources/views/pages/admin/pesanan.blade.php` (`permission:orders.manage`, update status `diproses → dikirim → selesai`).
- **View Publik Baru:** `resources/views/pages/cart.blade.php`, `resources/views/pages/checkout.blade.php`, `resources/views/pages/order-pay.blade.php` (memuat script Midtrans Snap JS + tombol Bayar + halaman status pesanan).

---

## Poin 5: Pencarian dan Filter Spesies (Biodiversitas)

### Konsep & Alur Logika
- Pindahkan query Eloquent yang sebelumnya ada di dalam Blade `@php` (`biodiversitas.blade.php` L4-8) ke `PageController@biodiversitas(Request $request)` agar arsitektur MVC bersih dan bisa menerima query string `?q=` serta `?kategori=flora|fauna`.
- Tambahkan kolom `kategori` (`flora` / `fauna` / `umum`) dan `nama_ilmiah` pada `program_contents`, sehingga pencarian mencocokkan nama lokal (`judul` / `judul_en`), `nama_ilmiah`, dan `deskripsi`.

### Perubahan Database (Migrasi Modifikasi)
```php
// database/migrations/xxxx_add_species_and_i18n_to_program_contents_table.php
Schema::table('program_contents', function (Blueprint $table) {
    $table->string('kategori', 30)->default('umum')->after('program_id'); // flora, fauna, umum
    $table->string('nama_ilmiah', 150)->nullable()->after('kategori');
    $table->string('judul_en', 200)->nullable()->after('judul');
    $table->text('deskripsi_en')->nullable()->after('deskripsi');
    $table->index(['program_id', 'kategori']);
});
```

### Kode yang Diganti (Before → After)
- **`app/Http/Controllers/PageController.php` (`biodiversitas`):**
```php
// BEFORE
public function biodiversitas() { return view('pages.biodiversitas'); }

// AFTER
public function biodiversitas(Request $request)
{
    $program = Program::where('nama', 'like', '%biodiversitas%')->firstOrFail();

    $contentsQuery = $program->contents()->newQuery();

    if ($request->filled('kategori') && in_array($request->kategori, ['flora', 'fauna'])) {
        $contentsQuery->where('kategori', $request->kategori);
    }

    if ($request->filled('q')) {
        $keyword = trim($request->q);
        $contentsQuery->where(function ($q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
              ->orWhere('judul_en', 'like', "%{$keyword}%")
              ->orWhere('nama_ilmiah', 'like', "%{$keyword}%")
              ->orWhere('deskripsi', 'like', "%{$keyword}%")
              ->orWhere('deskripsi_en', 'like', "%{$keyword}%");
        });
    }

    $contents = $contentsQuery->orderBy('id')->get();
    $floraCount = $program->contents()->where('kategori', 'flora')->count();
    $faunaCount = $program->contents()->where('kategori', 'fauna')->count();

    return view('pages.biodiversitas', compact('program', 'contents', 'floraCount', 'faunaCount'));
}
```
- **`resources/views/pages/biodiversitas.blade.php`:**
  - Hapus blok `@php $program = \App\Models\Program::with('contents')->find(5); @endphp`.
  - Tambahkan form filter `GET route('biodiversitas')` tepat di atas daftar spesies: search input `name="q"`, tombol pill kategori (`Semua`, `Flora Mangrove`, `Fauna Pesisir`), badge hasil jumlah spesies, dan state `@forelse($contents as $content)` dengan pesan *"Spesies tidak ditemukan"* + tombol reset filter.
- **`app/Http/Controllers/ProgramAdminController.php` & `resources/views/pages/admin/tambahprogram.blade.php`:**
  - Tambah input `kategori` (`umum`/`flora`/`fauna`), `nama_ilmiah`, `judul_en`, dan `deskripsi_en` pada setiap row dinamis `contents[]` di modal Create/Edit program.

---

## Poin 6: Galeri Foto dan Video Kegiatan (Upload Foto + Embed Video)

### Konsep & Alur Logika
- Buat halaman publik khusus `/galeri` dan menu admin **Galeri** (`permission:galleries.manage`).
- Tipe `foto`: upload gambar ke `public/assets/galeri/` (hapus file fisik lama saat update/delete).
- Tipe `video`: admin cukup tempel URL YouTube (`youtube.com/watch?v=...`, `youtu.be/...`, `youtube.com/shorts/...`); Model `Gallery` memiliki accessor `embed_url` yang otomatis mengubahnya ke URL `https://www.youtube.com/embed/{id}` + `thumbnail_url` otomatis dari `img.youtube.com/vi/{id}/hqdefault.jpg`.
- Di halaman publik: filter berdasarkan tipe (`Semua`, `Foto`, `Video`) & kategori (`Konservasi`, `Edukasi`, `CSR`, `Produk`), plus Bootstrap 5 Modal sebagai *lightbox* foto dan pemutar video (src iframe dibersihkan saat modal ditutup agar audio berhenti).

### Perubahan Database (1 Migrasi Baru)
```php
// database/migrations/xxxx_create_galleries_table.php
Schema::create('galleries', function (Blueprint $table) {
    $table->id();
    $table->string('judul', 180);
    $table->string('judul_en', 180)->nullable();
    $table->text('deskripsi')->nullable();
    $table->text('deskripsi_en')->nullable();
    $table->enum('tipe', ['foto', 'video'])->default('foto');
    $table->string('file_path', 255)->nullable();
    $table->string('video_url', 500)->nullable();
    $table->string('kategori', 50)->default('konservasi');
    $table->date('tanggal')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

### Kode Baru yang Ditulis
- **`app/Models/Gallery.php`** (Helper konversi YouTube → Embed URL aman):
```php
public function getYoutubeIdAttribute(): ?string
{
    if (! $this->video_url) return null;
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $this->video_url, $m)) {
        return $m[1];
    }
    return null;
}

public function getEmbedUrlAttribute(): ?string
{
    return $this->youtube_id ? "https://www.youtube.com/embed/{$this->youtube_id}?rel=0" : null;
}

public function getThumbnailAttribute(): string
{
    if ($this->tipe === 'foto' && $this->file_path) {
        return asset('assets/galeri/' . $this->file_path);
    }
    return $this->youtube_id
        ? "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg"
        : asset('assets/Home.jpg');
}
```
- **`app/Http/Controllers/GalleryController.php`**:
  - `publicIndex(Request $request)` → `GET /galeri` (`galeri`) dengan filter `?tipe=` & `?kategori=` + pagination 12 item.
  - `adminIndex()`, `store()`, `update()`, `destroy()` → di bawah `/admin/galeri` (`permission:galleries.manage`).
- **View:** `resources/views/pages/galeri.blade.php` (publik) & `resources/views/pages/admin/galeri.blade.php` (admin).
- **Navigasi:** Tambahkan tautan **Galeri** di `components/navbar.blade.php` dan `components/footer.blade.php`.

---

## Poin 7: Peta Lokasi Interaktif (Kebun Raya Mangrove Surabaya — Gunung Anyar)

### Konsep & Alur Logika
- Memperbarui informasi alamat dan menambahkan peta interaktif Google Maps `<iframe>` responsif pada halaman `/hubungi-kami` yang langsung menunjuk titik resmi **Kebun Raya Mangrove Surabaya (Jl. Medokan Sawah Timur Segoro Tambak Sedati, Gunung Anyar, Surabaya)**, dilengkapi tombol **"Buka Petunjuk Arah (Google Maps)"**.
- Tidak memerlukan tabel database baru (murni layer view + kamus bahasa).

### Kode yang Diganti (Before → After)

#### 1. `resources/views/pages/hubungi-kami.blade.php` (L188-192 + Section Peta Baru setelah L210)
```blade
{{-- BEFORE (L188-192) --}}
<p class="krm-muted small mb-0">Jl. Raya Tambak Wedi, Kenjeran, Surabaya, Jawa Timur</p>

{{-- AFTER --}}
<p class="krm-muted small mb-0">
    Kebun Raya Mangrove Surabaya, Jl. Medokan Sawah Timur Segoro Tambak Sedati, Gunung Anyar, Surabaya, Jawa Timur 60295
</p>
```
Tambahkan blok peta tepat di bawah `.row.g-4` (sebelum `</div></section>` L211):
```blade
<div class="mt-5" data-animate="fade-up">
    <div class="krm-card-plain p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1" style="color:var(--krm-forest);">{{ __('contact.map_title') }}</h2>
                <p class="krm-muted small mb-0">{{ __('contact.map_subtitle') }}</p>
            </div>
            <a href="https://maps.google.com/?q=Kebun+Raya+Mangrove+Gunung+Anyar+Surabaya"
               target="_blank" rel="noopener"
               class="btn krm-btn krm-btn--outline"
               style="color:var(--krm-forest);border-color:var(--krm-forest);">
                <i class="fa-solid fa-diamond-turn-right me-1"></i> {{ __('contact.open_maps') }}
            </a>
        </div>
        <div class="ratio ratio-21x9 rounded-3 overflow-hidden border">
            <iframe
                src="https://www.google.com/maps?q=Kebun+Raya+Mangrove+Gunung+Anyar+Surabaya&output=embed"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta Lokasi Kebun Raya Mangrove Surabaya">
            </iframe>
        </div>
    </div>
</div>
```
- Sinkronkan juga alamat di `resources/views/components/footer.blade.php` (L34).

---

## Poin 8: Daftar Mitra CSR & Mitra Pendidikan (Nama + Logo + Grouping)

### Konsep & Alur Logika
- Memperbaiki struktur tabel `mitras` (menghapus karakter `/` dari nama kolom `nama_perusahaan/instansi` → `nama_instansi`), menambah kolom `kategori_mitra` (`csr` / `pendidikan`) dan `logo` (opsional, dengan fallback kartu tipografi/inisial rapi jika logo belum diunggah).
- Mengelompokkan mitra unik berdasarkan `nama_instansi` pada etalase logo (karena 1 perusahaan seperti *UNITED TRACTORS* atau *UPN VETERAN JATIM* bisa memiliki beberapa baris riwayat kontribusi) agar logo tidak tampil berulang-ulang, namun daftar riwayat kontribusi tetap bisa dilihat lengkap.
- Mengganti angka hardcoded `"24+"` di `program.blade.php` dengan hitungan dinamis `Mitra::distinct('nama_instansi')->count() . '+'` dan mengganti 4 ikon placeholder topi toga di `terangin.blade.php` (L107-111) dengan logo asli **Mitra Pendidikan**.

### Perubahan Database (1 Migrasi Modifikasi)
```php
// database/migrations/xxxx_upgrade_mitras_table.php
Schema::table('mitras', function (Blueprint $table) {
    $table->renameColumn('nama_perusahaan/instansi', 'nama_instansi');
});

Schema::table('mitras', function (Blueprint $table) {
    $table->enum('kategori_mitra', ['csr', 'pendidikan'])->default('csr')->after('nama_instansi');
    $table->string('logo', 255)->nullable()->after('kategori_mitra');
});
```

### Kode yang Diganti (Before → After)
- **`app/Models/Mitra.php`:**
```php
// BEFORE
protected $fillable = ['nama_perusahaan', 'program_krm', 'dukungan', 'periode', 'status'];

// AFTER
protected $fillable = [
    'nama_instansi', 'kategori_mitra', 'logo',
    'jenis_kontribusi', 'jumlah', 'tahun', 'status',
];
```
- **`app/Http/Controllers/MitraController.php` (`store` & `update`):**
  - Ganti validasi ke `nama_instansi`, `kategori_mitra` (`in:csr,pendidikan`), `logo` (`nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048`), `jenis_kontribusi`, `jumlah`, `tahun`, `status` (`in:AKTIF,SELESAI`).
  - Simpan file logo ke `public_path('assets/mitra')` & hapus logo lama saat update/destroy.
- **`database/seeders/MitraSeeder.php`:**
  - Perbaiki `'PERTAMΙΝΑ'` → `'PERTAMINA'`, ubah key `'nama_perusahaan/instansi'` → `'nama_instansi'`, dan set `'kategori_mitra' => 'pendidikan'` untuk institusi akademik (`UNIV MERDEKA SURABAYA`, `UPN VETERAN JATIM`, `YAYASAN KEBUN RAYA INDONESIA`, dll.).
- **`app/Http/Controllers/PageController.php` (`csr`, `home`, `program`):**
  - Kirim `$mitraCsr` (unik per instansi), `$mitraPendidikan` (unik per instansi), `$riwayatKontribusi` (paginate/grouped), dan `$totalMitra` ke view terkait.
- **View Publik:**
  - `resources/views/pages/csr.blade.php`: Tambahkan section **Etalase Logo Mitra CSR** + **Mitra Pendidikan & Riset** + **Tabel Riwayat Kontribusi** di atas form Pengajuan CSR.
  - `resources/views/pages/terangin.blade.php` (L106-112): Ganti loop `@for ($i = 0; $i < 4; $i++)` menjadi `@foreach($mitraPendidikan as $mitra)`.
  - `resources/views/pages/home.blade.php` & `program.blade.php`: Tampilkan strip logo mitra & angka dinamis `$totalMitra . '+'`.
- **View Admin:** `resources/views/pages/admin/csr.blade.php` → perbarui `enctype="multipart/form-data"`, field `nama_instansi`, select `kategori_mitra`, dan input upload `logo`.

---

## Poin 9: Versi Bahasa Inggris (Full Bilingual ID / EN)

### Konsep & Alur Logika
1. **Penyimpanan Preferensi Bahasa:** Rute `GET /lang/{locale}` (whitelist `['id', 'en']`) menyimpan pilihan ke `session(['locale' => $locale])` lalu `redirect()->back()`.
2. **Deteksi Otomatis per Request:** Middleware `SetLocale` (didaftarkan di `bootstrap/app.php` grup `web`) memanggil `App::setLocale(session('locale', 'id'))` dan `Carbon::setLocale(...)`.
3. **Teks Statis (Semua Halaman Publik, Navbar, Footer, Form):**
   - Disimpan terstruktur di `lang/id/` dan `lang/en/`:
     - `nav.php`, `home.php`, `program.php`, `biodiversitas.php`, `produk.php`, `csr.php`, `karbon.php`, `contact.php`, `galeri.php`, `edukasi.php`, `common.php`.
   - Di Blade menggunakan `__('nav.home')`, `__('home.hero_title')`, dst.
4. **Konten Dinamis Database (Kolom `_en` + Trait Reusable):**
   - Menambahkan kolom `_en` (`nullable`) pada `programs` (`judul_en`, `deskripsi_en`), `program_contents`, `products`, `education_events`, `galleries`, dan `reports`.
   - Menggunakan Trait **`HasLocalizedAttributes`** sehingga di Blade cukup memanggil `$program->localized('judul')` — otomatis mengambil `judul_en` saat locale `en` dan *graceful fallback* ke `judul` (ID) jika kolom EN belum diisi admin.

### Perubahan Database (Migrasi untuk `programs`)
```php
// database/migrations/xxxx_add_i18n_to_programs_table.php
Schema::table('programs', function (Blueprint $table) {
    $table->string('judul_en', 150)->nullable()->after('judul');
    $table->text('deskripsi_en')->nullable()->after('deskripsi');
});
```
*(Kolom `_en` untuk `program_contents`, `products`, `education_events`, `galleries`, `reports` sudah disertakan pada migrasi masing-masing di atas).*

### Kode Baru yang Ditulis

#### 1. `app/Http/Middleware/SetLocale.php`
```php
<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', config('app.locale', 'id'));
        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
```

#### 2. `app/Models/Concerns/HasLocalizedAttributes.php`
```php
<?php

namespace App\Models\Concerns;

trait HasLocalizedAttributes
{
    public function localized(string $attribute): ?string
    {
        if (app()->getLocale() === 'en') {
            $enValue = $this->{$attribute . '_en'} ?? null;
            if (filled($enValue)) {
                return $enValue;
            }
        }

        return $this->{$attribute} ?? null;
    }
}
```

#### 3. Route & Switcher Navbar (`routes/web.php` & `components/navbar.blade.php`)
```php
// routes/web.php
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['id', 'en'], true), 404);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');
```
```blade
{{-- resources/views/components/navbar.blade.php --}}
<li class="d-flex align-items-center gap-1">
    <a href="{{ route('lang.switch', 'id') }}" class="px-2 py-1 rounded {{ app()->getLocale() === 'id' ? 'fw-bold text-success' : 'opacity-75' }}">ID</a>
    <span class="opacity-50">|</span>
    <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1 rounded {{ app()->getLocale() === 'en' ? 'fw-bold text-success' : 'opacity-75' }}">EN</a>
</li>
```
- Update tag `<html lang="{{ app()->getLocale() }}">` di `resources/views/layouts/app.blade.php` (L2).

---

## Poin 10: Laporan PDF yang Dapat Diunduh (Downloadable Reports)

### Konsep & Alur Logika
- Mengganti semua tautan mati `primaryUrl="#"` pada tombol **"Unduh Laporan"** (`karbon-trading.blade.php` L13, `produk-olahan.blade.php` L13) dan menambahkan tombol/daftar laporan di `csr.blade.php` serta `home.blade.php` agar terhubung ke dokumen PDF nyata yang dikelola dari panel admin.
- File PDF diunggah ke `public/assets/laporan/` (validasi `mimes:pdf|max:10240`).
- Endpoint publik `GET /laporan/{report}/unduh` memverifikasi status aktif + keberadaan file fisik, menaikkan `download_count` secara atomic (`$report->increment('download_count')`), lalu mengirimkan file dengan `response()->download(...)` beserta nama file yang rapi.

### Perubahan Database (1 Migrasi Baru)
```php
// database/migrations/xxxx_create_reports_table.php
Schema::create('reports', function (Blueprint $table) {
    $table->id();
    $table->string('judul', 200);
    $table->string('judul_en', 200)->nullable();
    $table->enum('kategori', ['csr', 'karbon-trading', 'produk-olahan', 'tahunan']);
    $table->string('tahun', 10);
    $table->string('file_path', 255);
    $table->unsignedInteger('download_count')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

### Kode Baru yang Ditulis

#### 1. `app/Http/Controllers/ReportController.php`
```php
public function download(Report $report)
{
    abort_unless($report->is_active, 404);

    $fullPath = public_path('assets/laporan/' . $report->file_path);
    abort_unless(File::exists($fullPath), 404, 'File laporan tidak ditemukan.');

    $report->increment('download_count');

    $downloadName = Str::slug($report->localized('judul') . '-' . $report->tahun) . '.pdf';
    return response()->download($fullPath, $downloadName);
}
```
- Method admin (`adminIndex`, `store`, `update`, `destroy`) di bawah `/admin/laporan` (`permission:reports.manage`).

### Kode yang Diganti (Before → After)
- **`resources/views/pages/karbon-trading.blade.php` (L12-13) & `produk-olahan.blade.php` (L12-13):**
```blade
{{-- BEFORE --}}
primaryLabel="Unduh Laporan"
primaryUrl="#"

{{-- AFTER --}}
:primaryLabel="$latestReport ? __('common.download_report') : null"
:primaryUrl="$latestReport ? route('reports.download', $latestReport) : '#'"
```
- **`resources/views/pages/csr.blade.php`:** Tambahkan kartu/daftar laporan CSR & Keberlanjutan (`$reports`) dengan tombol unduh langsung ke `route('reports.download', $report)`.

---

## Ringkasan Daftar File Baru vs Dimodifikasi

| Kategori | File Baru | File Dimodifikasi |
| :--- | :--- | :--- |
| **Migrations (10)** | `spatie` tables, `education_events`, `education_registrations`, `products`, `orders`, `order_items`, `galleries`, `reports`, `add_i18n_to_programs`, `add_species_and_i18n_to_program_contents`, `upgrade_mitras` | — |
| **Models (8 Baru, 4 Edit)** | `EducationEvent`, `EducationRegistration`, `Product`, `Order`, `OrderItem`, `Gallery`, `Report`, `Concerns/HasLocalizedAttributes` | `User`, `Program`, `ProgramContent`, `Mitra` |
| **Middleware (2 Baru)** | `EnsureUserIsActive`, `SetLocale` | `bootstrap/app.php` |
| **Controllers (7 Baru, 6 Edit)** | `EducationController`, `CartController`, `CheckoutController`, `GalleryController`, `ReportController`, `Admin/ProductAdminController`, `Admin/OrderAdminController` | `PageController`, `UserController`, `MitraController`, `ProgramAdminController`, `AdminController`, `ProfileController`, `LoginRequest` |
| **Views Publik (4 Baru, 10 Edit)** | `pages/galeri.blade.php`, `pages/cart.blade.php`, `pages/checkout.blade.php`, `pages/order-pay.blade.php` | `layouts/app`, `components/navbar`, `components/footer`, `auth/login`, `home`, `program`, `biodiversitas`, `produk-olahan`, `terangin`, `csr`, `karbon-trading`, `hubungi-kami` |
| **Views Admin (5 Baru, 4 Edit)** | `pages/admin/edukasi.blade.php`, `produk.blade.php`, `pesanan.blade.php`, `galeri.blade.php`, `laporan.blade.php` | `layouts/admin.blade.php`, `manajemen.blade.php`, `tambahprogram.blade.php`, `csr.blade.php` |
| **Localization & Seeders** | `lang/id/*.php`, `lang/en/*.php`, `RolePermissionSeeder`, `ProductSeeder`, `EducationEventSeeder` | `DatabaseSeeder`, `UserSeeder`, `MitraSeeder`, `ProgramSeeder`, `ProgramContentSeeder` |

---

## Urutan Eksekusi Implementasi yang Disarankan

1. **Fase 1 — Security & RBAC (Bagian 0 + Poin 1 & 2):**
   - Install `spatie/laravel-permission`, publish & migrate, buat `RolePermissionSeeder` & `EnsureUserIsActive`.
   - Hapus `/register`, tutup seluruh kebocoran rute admin di `routes/web.php`, perbaiki `LoginRequest`, modal profil, `UserController`, dan `manajemen.blade.php` (checkbox permission).
2. **Fase 2 — Perbaikan Data & Fitur Katalog (Poin 5, 7, 8, 10):**
   - Jalankan migrasi `mitras`, `program_contents`, `programs`, `reports`.
   - Bereskan CRUD Mitra + logo + kategori, pencarian/filter Biodiversitas, Peta Gunung Anyar, dan sistem Unduh Laporan PDF.
3. **Fase 3 — Fitur Transaksional & Media (Poin 3, 4, 6):**
   - Install `midtrans/midtrans-php`, buat migrasi `education_events/registrations`, `products/orders/order_items`, `galleries`.
   - Implementasi Pendaftaran Edukasi (atomic quota), Toko Online + Midtrans Snap + Webhook, dan Galeri Foto/Video.
4. **Fase 4 — Full Bilingual & Verifikasi (Poin 9):**
   - Pasang `SetLocale` middleware, Trait `HasLocalizedAttributes`, kamus `lang/id` & `lang/en`, input `_en` di form admin, dan switcher `ID | EN` di navbar.
   - Jalankan `php artisan migrate:fresh --seed` dan uji alur Pest / feature test untuk auth, RBAC, quota locking, dan signature webhook Midtrans.
