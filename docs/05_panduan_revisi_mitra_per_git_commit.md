# Panduan & Rencana Eksekusi Revisi Mitra (Dashboard-KRM) Berbasis Git Commits

> **Status Dokumen:** Master Implementation Plan  
> **Konsolidasi dari:** `03_panduan_teknis_implementasi_revisi_mitra.md` (Konsep & Kebutuhan Bisnis) dan `04_rencana_teknis_implementasi_revisi_mitra.md` (Arsitektur & Kode Teknis).  
> **Catatan Penting:** Dokumen ini dirancang sebagai panduan langkah demi langkah yang dipecah per **Git Commit** mandiri (atomic commits). Tidak ada kode atau migrasi yang langsung dieksekusi ke dalam proyek saat pembuatan berkas ini.

---

## Daftar Isi

1. [Ringkasan Arsitektur & Perubahan Sistem](#1-ringkasan-arsitektur--perubahan-sistem)
2. [ERD Terpadu (Entity Relationship Diagram)](#2-erd-terpadu-entity-relationship-diagram)
3. [Daftar Dependensi & Konfigurasi Baru](#3-daftar-dependensi--konfigurasi-baru)
4. [Rencana Pemisahan Implementasi per Git Commit](#4-rencana-pemisahan-implementasi-per-git-commit)
   - [Commit 1: `fix(security)` — Audit Bug Kritis, Isolasi Rute Admin, dan Pembersihan Kode](#commit-1-fixsecurity--audit-bug-kritis-isolasi-rute-admin-dan-pembersihan-kode)
   - [Commit 2: `feat(auth)` — Penghapusan Fitur Registrasi Publik (Revisi Poin 1)](#commit-2-featauth--penghapusan-fitur-registrasi-publik-revisi-poin-1)
   - [Commit 3: `feat(rbac)` — User CRUD, Status Akun Aktif, dan Spatie Permissions (Revisi Poin 2)](#commit-3-featrbac--user-crud-status-akun-aktif-dan-spatie-permissions-revisi-poin-2)
   - [Commit 4: `feat(mitra)` — Standardisasi Skema, Unggah Logo, dan Kategori CSR/Pendidikan (Revisi Poin 8)](#commit-4-featmitra--standardisasi-skema-unggah-logo-dan-kategori-csrpendidikan-revisi-poin-8)
   - [Commit 5: `feat(biodiversity)` — Fitur Pencarian & Filter Kategori Biodiversitas (Revisi Poin 5)](#commit-5-featbiodiversity--fitur-pencarian--filter-kategori-biodiversitas-revisi-poin-5)
   - [Commit 6: `feat(maps)` — Integrasi Peta Interaktif Lokasi Resmi Gunung Anyar (Revisi Poin 7)](#commit-6-featmaps--integrasi-peta-interaktif-lokasi-resmi-gunung-anyar-revisi-poin-7)
   - [Commit 7: `feat(reports)` — Manajemen Laporan PDF & Tracking Unduhan (Revisi Poin 10)](#commit-7-featreports--manajemen-laporan-pdf--tracking-unduhan-revisi-poin-10)
   - [Commit 8: `feat(education)` — Pendaftaran Edukasi Dinamis & Kuota Atomik (Revisi Poin 3)](#commit-8-feateducation--pendaftaran-edukasi-dinamis--kuota-atomik-revisi-poin-3)
   - [Commit 9: `feat(shop)` — Toko Produk Olahan, Keranjang Sesi, & Midtrans Snap (Revisi Poin 4)](#commit-9-featshop--toko-produk-olahan-keranjang-sesi--midtrans-snap-revisi-poin-4)
   - [Commit 10: `feat(gallery)` — Galeri Dokumentasi Foto & Embed Video Kegiatan (Revisi Poin 6)](#commit-10-featgallery--galeri-dokumentasi-foto--embed-video-kegiatan-revisi-poin-6)
   - [Commit 11: `feat(i18n)` — Sistem Multi-Bahasa Full Bilingual ID/EN (Revisi Poin 9)](#commit-11-feati18n--sistem-multi-bahasa-full-bilingual-iden-revisi-poin-9)
   - [Commit 12: `test(qa)` — Seeder Master Data & Pengujian End-to-End](#commit-12-testqa--seeder-master-data--pengujian-end-to-end)
5. [Strategi Branching & Checklist Eksekusi Pengembang](#5-strategi-branching--checklist-eksekusi-pengembang)

---

## 1. Ringkasan Arsitektur & Perubahan Sistem

Revisi mitra mencakup 10 poin utama serta perbaikan keamanan fondasi aplikasi Dashboard Kebun Raya Mangrove (KRM) Surabaya:

| # | Poin Revisi Mitra | Kategori | Ringkasan Solusi Teknis |
|---|---|---|---|
| **0** | **Audit Keamanan Fondasi** | Security / Bugfix | Mengisolasi rute admin yang bocor, fix storage disk upload, pembersihan dead code. |
| **1** | **Penghapusan Registrasi Publik** | Auth | Menonaktifkan rute Breeze register mandiri; registrasi akun hanya lewat Super Admin. |
| **2** | **User CRUD & Granular RBAC** | Admin / Security | Memasang `spatie/laravel-permission`, status `aktif/nonaktif`, proteksi rute granular. |
| **3** | **Pendaftaran Kegiatan Edukasi** | Transaksional | Tabel jadwal edukasi, formulir publik, validasi kuota anti-race condition (`lockForUpdate`). |
| **4** | **Toko Online & Checkout** | E-Commerce | Tabel produk/order, keranjang berbasis Session, payment gateway Midtrans Snap & Webhook SHA-512. |
| **5** | **Pencarian & Filter Spesies** | Publik Katalog | Kolom `kategori` & `nama_ilmiah` pada biodiversitas, query string filter dan search bar responsif. |
| **6** | **Galeri Foto & Video** | Multimedia | Tabel `galleries`, upload foto ke assets, embed video YouTube responsif, tab filter media. |
| **7** | **Peta Lokasi Interaktif** | UI / Frontend | Integrasi Google Maps responsif titik resmi Kebun Raya Mangrove Gunung Anyar. |
| **8** | **Daftar Mitra CSR & Pendidikan** | Data & Tampilan | Penambahan kolom logo & kategori mitra (`csr` / `pendidikan`), pembenahan skema mismatch. |
| **9** | **Versi Multi-Bahasa (ID / EN)** | Localization | Full Bilingual (teks statis via `lang/` + teks dinamis via kolom `_en` + middleware `SetLocale`). |
| **10** | **Laporan PDF Downloadable** | Manajemen Berkas | Tabel `reports`, upload PDF ke assets, rute unduh aman dengan pencatat statistik unduhan. |

---

## 2. ERD Terpadu (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS ||--o{ MODEL_HAS_ROLES : "has"
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "Role default: super-admin / operator-field"
        string status "aktif / nonaktif"
        timestamp last_seen "Waktu login / aktivitas terakhir"
    }

    ROLES ||--o{ ROLE_HAS_PERMISSIONS : "has"
    ROLES {
        bigint id PK
        string name
        string guard_name
    }

    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : "belongs to"
    PERMISSIONS {
        bigint id PK
        string name
        string guard_name
    }

    PROGRAMS ||--o{ PROGRAM_CONTENTS : "hasMany"
    PROGRAMS {
        bigint id PK
        string nama
        string judul
        string judul_en "Bilingual"
        text deskripsi
        text deskripsi_en "Bilingual"
        string gambar_utama
        boolean status
    }

    PROGRAM_CONTENTS {
        bigint id PK
        bigint program_id FK
        string kategori "flora / fauna / umum"
        string nama_ilmiah "Nullable untuk biodiversitas"
        string judul
        string judul_en "Bilingual"
        text deskripsi
        text deskripsi_en "Bilingual"
        string gambar
    }

    EDUCATION_EVENTS ||--o{ EDUCATION_REGISTRATIONS : "hasMany"
    EDUCATION_EVENTS {
        bigint id PK
        string judul
        string judul_en "Bilingual"
        text deskripsi
        text deskripsi_en "Bilingual"
        date tanggal
        string waktu
        string lokasi
        string tipe "Tur Sekolah / Workshop / Penanaman"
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
        string nama_en "Bilingual"
        string slug UK
        text deskripsi
        text deskripsi_en "Bilingual"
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
        string payment_status "pending / paid / expired / failed"
        string order_status "menunggu_bayar / diproses / dikirim / selesai"
        string snap_token "Token Snap Midtrans"
        string midtrans_transaction_id
        timestamp paid_at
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
        string judul_en "Bilingual"
        text deskripsi
        text deskripsi_en "Bilingual"
        string tipe "foto / video"
        string file_path "Nullable jika video"
        string video_url "Nullable jika foto"
        string kategori "konservasi / edukasi / csr / produk"
        date tanggal
        boolean is_active
    }

    MITRAS {
        bigint id PK
        string nama_instansi "Standarisasi kolom"
        string kategori_mitra "csr / pendidikan"
        string logo "File gambar di public/assets/mitra"
        string jenis_kontribusi
        string jumlah
        string tahun
        string status "AKTIF / SELESAI"
    }

    REPORTS {
        bigint id PK
        string judul
        string judul_en "Bilingual"
        string kategori "csr / karbon-trading / produk-olahan / tahunan"
        string tahun
        string file_path "File PDF di public/assets/laporan"
        unsignedInteger download_count
        boolean is_active
    }
```

---

## 3. Daftar Dependensi & Konfigurasi Baru

Sebelum menjalankan urutan commit fitur, dependensi eksternal berikut akan diintegrasikan:

1. **`spatie/laravel-permission` (^6.0):**
   * Digunakan untuk pembatasan hak akses berbasis Role & Granular Permission per aksi di panel admin.
2. **`midtrans/midtrans-php` (^2.6):**
   * Digunakan untuk gateway pembayaran produk olahan mangrove (Snap token & integrasi webhook notification).
3. **Konfigurasi Environment (`.env`):**
   ```env
   # Midtrans Payment Gateway
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxx
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_IS_SANITIZED=true
   MIDTRANS_IS_3DS=true
   ```

---

## 4. Rencana Pemisahan Implementasi per Git Commit

---

### Commit 1: `fix(security)` — Audit Bug Kritis, Isolasi Rute Admin, dan Pembersihan Kode

#### A. Konsep & Masalah
* Terdapat celah fatal di mana rute admin (`/admin/csr`, `/admin/pesan`, `/admin/aktivitas`, `/admin/program`, dll.) berada di luar `middleware('auth')`, sehingga publik bisa melihat dan menghapus data tanpa login.
* Fungsi hapus file gambar di `ProgramAdminController` menggunakan `Storage::disk('public')` padahal penyimpanan menggunakan `public_path('assets')`, menyebabkan penumpukan file orphan.
* Duplikasi route `GET /hubungi-kami` dan duplikasi method manajemen akun di `AdminController` serta modal edit profil di sidebar yang mengarah ke route 404.
* Terdapat typo mojibake `'PERTAMΙΝΑ'` pada seeder dan file arsip sampah seperti `.zip` di repositori.

#### B. Daftar File yang Disentuh
1. `routes/web.php` (Pindahkan semua rute admin ke dalam grup auth sementara, hapus duplikasi route hubungi-kami).
2. `app/Http/Controllers/ProgramAdminController.php` (Ganti logika `Storage::disk` ke `File::exists` & `File::delete`).
3. `resources/views/layouts/admin.blade.php` (Perbaiki target action modal profil & fix active class highlight menu CSR).
4. `app/Http/Controllers/AdminController.php` (Hapus method duplikat `manajemen*` yang seharusnya di `UserController`).
5. `database/seeders/MitraSeeder.php` (Perbaiki typo unicode `'PERTAMINA'`).
6. Berkas sampah: hapus file archive seperti `program.blade.zip`, `admin.zip`, `PengajuanCsr.php` kosong.

#### C. Detail Perubahan Kode
* **`ProgramAdminController.php`:**
  ```php
  // Ganti penghapusan Storage dengan File System langsung:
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
* **`resources/views/layouts/admin.blade.php`:**
  * Ubah action formulir profil dari `/admin/profile/{id}` menjadi route admin profil valid.
  * Perbaiki highlight menu CSR dari `request()->routeIs('admin-csr')` menjadi `request()->routeIs('admin.csr*')`.

#### D. Verifikasi
* Buka rute `/admin/program` di browser mode penyamaran (Incognito) → harus redirect ke `/login` (302).
* Ganti gambar program di CMS admin → pastikan file lama di `public/assets/` terhapus dan file baru tersimpan dengan rapi.

---

### Commit 2: `feat(auth)` — Penghapusan Fitur Registrasi Publik (Revisi Poin 1)

#### A. Konsep & Masalah
* Laravel Breeze secara default menyediakan rute `/register`. Publik bisa mendaftar secara bebas dan berpotensi menyusup ke modul administrasi.
* Pendaftaran harus ditutup total dari ranah publik. Pembuatan akun baru hanya dapat dilakukan oleh Super Admin dari dalam panel admin.

#### B. Daftar File yang Disentuh
1. `routes/auth.php` (Nonaktifkan rute `GET /register` dan `POST /register`).
2. `resources/views/auth/login.blade.php` (Hapus teks dan tombol tautan menuju registrasi).
3. `resources/views/components/navbar.blade.php` (Pastikan tidak ada link navigasi ke pendaftaran akun).

#### C. Detail Perubahan Kode
* **`routes/auth.php`:**
  ```php
  // Matikan pendaftaran publik Breeze:
  Route::middleware('guest')->group(function () {
      // Hapus atau beri komentar pada baris ini:
      // Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
      // Route::post('register', [RegisteredUserController::class, 'store']);

      Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
      Route::post('login', [AuthenticatedSessionController::class, 'store']);
      // ...
  });
  ```
* **`resources/views/auth/login.blade.php`:**
  * Hapus container:
    ```blade
    {{-- HAPUS: --}}
    <div class="text-center text-sm text-neutral-500">
        Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-primary hover:underline">Daftar di sini</a>
    </div>
    ```

#### D. Verifikasi
* Kunjungi URL `http://127.0.0.1:8000/register` → menghasilkan halaman **404 Not Found**.
* Tampilan halaman login bersih tanpa tombol atau link menuju pendaftaran mandiri.

---

### Commit 3: `feat(rbac)` — User CRUD, Status Akun Aktif, dan Spatie Permissions (Revisi Poin 2)

#### A. Konsep & Masalah
* Belum ada pembagian hak akses granular antara `super-admin` (akses penuh semua data & user management) dan `operator-field` (hanya konten lapangan: aktivitas, program, galeri, edukasi).
* Pengguna yang dinonaktifkan (`status = nonaktif`) masih bisa login ke sistem jika password cocok.
* Kolom `last_seen` tidak mencatat waktu aktif login terakhir.

#### B. Daftar File yang Disentuh
1. `composer.json` (Dependensi `spatie/laravel-permission`).
2. `app/Models/User.php` (Tambahkan `HasRoles`, cast status, update fillable).
3. `app/Http/Middleware/EnsureUserIsActive.php` (**Baru**: cegah user nonaktif masuk).
4. `bootstrap/app.php` (Registrasi alias middleware: `role`, `permission`, `active`).
5. `app/Providers/AppServiceProvider.php` (Gate::before Super Admin bypass).
6. `database/seeders/RolePermissionSeeder.php` (**Baru**: seeder daftar role dan permissions).
7. `app/Http/Requests/Auth/LoginRequest.php` (Validasi status user sebelum authenticate dan update `last_seen`).
8. `app/Http/Controllers/UserController.php` (Perbarui CRUD user dengan validasi permission, sinkronisasi role & permissions Spatie).
9. `routes/web.php` (Restrukturisasi grup middleware admin berjenjang).
10. `resources/views/pages/admin/manajemen.blade.php` (Tampilan checklist permissions & status aktif).
11. `resources/views/layouts/admin.blade.php` (Sembunyikan menu navigasi user, CSR, pesan bagi yang tidak punya izin).

#### C. Detail Perubahan Kode
* **`EnsureUserIsActive.php`:**
  ```php
  namespace App\Http\Middleware;

  use Closure;
  use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;

  class EnsureUserIsActive
  {
      public function handle(Request $request, Closure $next)
      {
          if (Auth::check() && Auth::user()->status !== 'aktif') {
              Auth::guard('web')->logout();
              $request->session()->invalidate();
              $request->session()->regenerateToken();

              return redirect()->route('login')->withErrors([
                  'email' => 'Akun Anda telah dinonaktifkan oleh Administrator.',
              ]);
          }

          if (Auth::check()) {
              Auth::user()->updateQuietly(['last_seen' => now()]);
          }

          return $next($request);
      }
  }
  ```
* **`bootstrap/app.php`:**
  ```php
  $middleware->alias([
      'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
      'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
      'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
      'active' => \App\Http\Middleware\EnsureUserIsActive::class,
  ]);
  ```
* **`AppServiceProvider.php`:**
  ```php
  use Illuminate\Support\Facades\Gate;

  public function boot(): void
  {
      Gate::before(function ($user, $ability) {
          return $user->hasRole('super-admin') ? true : null;
      });
  }
  ```
* **Struktur Rute `routes/web.php`:**
  ```php
  Route::middleware(['auth', 'active'])->prefix('admin')->group(function () {
      Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

      // Modul Super Admin
      Route::middleware(['permission:manage-users'])->group(function () {
          Route::resource('users', UserController::class);
      });

      Route::middleware(['permission:manage-csr'])->group(function () {
          Route::get('/csr', [MitraController::class, 'adminIndex'])->name('admin.csr');
          // ...
      });

      // Modul Konten Lapangan (Bisa diakses super-admin & operator-field)
      Route::middleware(['permission:manage-programs'])->group(function () {
          Route::get('/program', [ProgramAdminController::class, 'index'])->name('admin.program');
      });
  });
  ```

#### D. Verifikasi
* Login dengan akun `status = nonaktif` → gagal masuk dan muncul pesan error.
* Login dengan akun `operator-field` → tidak dapat melihat menu User Management, dan bila mengakses URL `/admin/users` langsung mendapat respon **403 Forbidden**.

---

### Commit 4: `feat(mitra)` — Standardisasi Skema, Unggah Logo, dan Kategori CSR/Pendidikan (Revisi Poin 8)

#### A. Konsep & Masalah
* Halaman publik menyebutkan "24+ Mitra", namun belum ada logo instansi yang tampil dan belum ada pemisahan antara Mitra Perusahaan (CSR) dan Mitra Akademik/Riset (Pendidikan).
* Terdapat bug mismatch penamaan kolom tabel `mitras` antara migrasi (`nama_perusahaan/instansi`) dengan controller (`nama_perusahaan`).

#### B. Daftar File yang Disentuh
1. `database/migrations/xxxx_xx_xx_upgrade_mitras_table.php` (**Baru**: rename kolom ke `nama_instansi`, tambah `logo`, tambah `kategori_mitra` default `csr`).
2. `app/Models/Mitra.php` (Update `$fillable` dan accessor URL logo).
3. `app/Http/Controllers/MitraController.php` (Handle upload file logo ke `public/assets/mitra/`, filter kategori).
4. `app/Http/Controllers/PageController.php` (Kirim variabel mitra CSR dan mitra Pendidikan terpisah ke view publik).
5. `resources/views/pages/admin/csr.blade.php` (Input file logo dan dropdown kategori mitra).
6. `resources/views/pages/csr.blade.php` & `resources/views/pages/home.blade.php` (Komponen visual grid logo mitra terpisah).

#### C. Detail Perubahan Kode
* **Migrasi Database:**
  ```php
  Schema::table('mitras', function (Blueprint $table) {
      if (Schema::hasColumn('mitras', 'nama_perusahaan/instansi')) {
          $table->renameColumn('nama_perusahaan/instansi', 'nama_instansi');
      }
      $table->string('kategori_mitra', 30)->default('csr')->after('nama_instansi'); // 'csr' atau 'pendidikan'
      $table->string('logo', 255)->nullable()->after('kategori_mitra');
  });
  ```
* **Logika Pengelompokan di `PageController.php`:**
  ```php
  public function csr()
  {
      $mitraCsr = Mitra::where('kategori_mitra', 'csr')->where('status', 'AKTIF')->get();
      $mitraPendidikan = Mitra::where('kategori_mitra', 'pendidikan')->where('status', 'AKTIF')->get();
      return view('pages.csr', compact('mitraCsr', 'mitraPendidikan'));
  }
  ```

#### D. Verifikasi
* Tambah data mitra baru dengan kategori "pendidikan" dan upload logo di admin panel.
* Halaman `/csr` menampilkan dua section terpisah: "Kemitraan CSR & Korporasi" dan "Mitra Kolaborasi Akademik & Pendidikan" lengkap dengan grid logo.

---

### Commit 5: `feat(biodiversity)` — Fitur Pencarian & Filter Kategori Biodiversitas (Revisi Poin 5)

#### A. Konsep & Masalah
* Katalog flora dan fauna di `/biodiversitas` ditampilkan menumpuk tanpa fitur pencarian maupun filter kategori, menyulitkan pengunjung saat jumlah spesies bertambah.

#### B. Daftar File yang Disentuh
1. `database/migrations/xxxx_xx_xx_add_category_and_scientific_name_to_program_contents.php` (**Baru**: tambah `kategori` dan `nama_ilmiah`).
2. `app/Models/ProgramContent.php` (Tambahkan kolom ke `$fillable`).
3. `app/Http/Controllers/PageController.php` (Update method `biodiversitas()` dengan query filter kategori dan search keyword).
4. `app/Http/Controllers/ProgramAdminController.php` (Input kolom kategori dan nama ilmiah pada CRUD konten).
5. `resources/views/pages/biodiversitas.blade.php` (Komponen input search bar, filter button pills: Semua, Flora Mangrove, Fauna Pesisir).
6. `resources/views/pages/admin/tambahprogram.blade.php` (Field input kategori & nama ilmiah).

#### C. Detail Perubahan Kode
* **Logika Filter di `PageController.php`:**
  ```php
  public function biodiversitas(Request $request)
  {
      $program = Program::where('nama', 'Biodiversitas')->firstOrFail();
      $query = ProgramContent::where('program_id', $program->id);

      if ($request->filled('q')) {
          $search = $request->q;
          $query->where(function($q) use ($search) {
              $q->where('judul', 'like', "%{$search}%")
                ->orWhere('nama_ilmiah', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%");
          });
      }

      if ($request->filled('kategori') && in_array($request->kategori, ['flora', 'fauna'])) {
          $query->where('kategori', $request->kategori);
      }

      $contents = $query->paginate(12)->withQueryString();
      return view('pages.biodiversitas', compact('program', 'contents'));
  }
  ```

#### D. Verifikasi
* Buka `/biodiversitas?kategori=flora` → hanya menampilkan spesies tumbuhan.
* Ketik kata kunci nama ilmiah (misal: "Rhizophora") di kolom cari → daftar spesies tersaring secara instan tanpa merusak layout pagination.

---

### Commit 6: `feat(maps)` — Integrasi Peta Interaktif Lokasi Resmi Gunung Anyar (Revisi Poin 7)

#### A. Konsep & Masalah
* Halaman `/hubungi-kami` sebelumnya hanya memuat teks alamat tanpa peta visual. Pengunjung kesulitan menemukan titik fisik Kebun Raya Mangrove Surabaya wilayah Gunung Anyar.

#### B. Daftar File yang Disentuh
1. `resources/views/pages/hubungi-kami.blade.php` (Sematkan peta interaktif iframe resmi Google Maps lokasi Gunung Anyar).

#### C. Detail Perubahan Kode
* **`resources/views/pages/hubungi-kami.blade.php`:**
  ```blade
  <div class="mt-8 overflow-hidden rounded-2xl border border-neutral-200/80 bg-white shadow-sm">
      <div class="border-b border-neutral-100 p-4 sm:flex sm:items-center sm:justify-between">
          <div>
              <h3 class="font-bold text-neutral-900">Lokasi Kebun Raya Mangrove Surabaya</h3>
              <p class="text-xs text-neutral-500">Jl. Medokan Sawah Timur Segoro Tambak Sedati, Gunung Anyar, Surabaya</p>
          </div>
          <a href="https://maps.google.com/?q=Kebun+Raya+Mangrove+Surabaya+Gunung+Anyar" target="_blank" rel="noopener noreferrer" 
             class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-white hover:bg-primary-dark sm:mt-0">
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
              Buka Petunjuk Arah
          </a>
      </div>
      <div class="relative h-80 w-full md:h-96">
          <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2624466986567!2d112.8211516!3d-7.3243916!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb217f227b99%3A0x6b194fb8fa1b48b6!2sKebun%20Raya%20Mangrove%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
              class="h-full w-full border-0" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
          </iframe>
      </div>
  </div>
  ```

#### D. Verifikasi
* Akses halaman `/hubungi-kami` pada layar desktop dan perangkat mobile → peta termuat sempurna, pin tepat di Gunung Anyar, dan tombol "Buka Petunjuk Arah" membuka navigasi Google Maps.

---

### Commit 7: `feat(reports)` — Manajemen Laporan PDF & Tracking Unduhan (Revisi Poin 10)

#### A. Konsep & Masalah
* Tombol "Unduh Laporan" pada halaman publik (CSR, Karbon Trading, Beranda) tidak berfungsi / link kosong.
* Belum ada fitur upload file dokumen PDF laporan resmi dan pencatatan statistik unduhan.

#### B. Daftar File yang Disentuh
1. `database/migrations/xxxx_xx_xx_create_reports_table.php` (**Baru**: tabel `reports`).
2. `app/Models/Report.php` (**Baru**: model `Report`).
3. `app/Http/Controllers/ReportController.php` (**Baru**: CRUD PDF di admin + rute download publik counter).
4. `routes/web.php` (Rute publik `GET /reports/{id}/download` dan rute admin `reports`).
5. `resources/views/pages/admin/laporan.blade.php` (**Baru**: antarmuka kelola laporan PDF).
6. `resources/views/pages/csr.blade.php`, `karbon-trading.blade.php`, `home.blade.php` (Integrasikan tombol unduh ke rute dinamis).

#### C. Detail Perubahan Kode
* **`ReportController.php` (Logika Download Aman):**
  ```php
  namespace App\Http\Controllers;

  use App\Models\Report;
  use Illuminate\Support\Facades\File;

  class ReportController extends Controller
  {
      public function download($id)
      {
          $report = Report::where('is_active', true)->findOrFail($id);
          $filePath = public_path('assets/laporan/' . $report->file_path);

          if (!File::exists($filePath)) {
              abort(404, 'Berkas laporan tidak ditemukan di server.');
          }

          $report->increment('download_count');
          return response()->download($filePath, $report->judul . '.pdf');
      }
  }
  ```

#### D. Verifikasi
* Unggah berkas PDF laporan CSR dari panel admin.
* Klik tombol "Unduh Laporan" di halaman publik `/csr` → browser langsung mengunduh file PDF, dan angka counter `download_count` di database bertambah +1.

---

### Commit 8: `feat(education)` — Pendaftaran Edukasi Dinamis & Kuota Atomik (Revisi Poin 3)

#### A. Konsep & Masalah
* Informasi jadwal kegiatan edukasi mangrove saat ini hanya bersifat statis. Instansi/sekolah tidak bisa mendaftar secara online.
* Perlu proteksi *race-condition* saat dua pemesan mendaftar di slot kuota yang hampir habis secara bersamaan.

#### B. Daftar File yang Disentuh
1. `database/migrations/xxxx_xx_xx_create_education_events_table.php` (**Baru**: tabel jadwal & kuota kegiatan).
2. `database/migrations/xxxx_xx_xx_create_education_registrations_table.php` (**Baru**: data pendaftar & status).
3. `app/Models/EducationEvent.php` & `app/Models/EducationRegistration.php` (**Baru**).
4. `app/Http/Controllers/EducationController.php` (**Baru**: penanganan form pendaftaran publik dengan DB transaction & lockForUpdate).
5. `app/Http/Controllers/Admin/EducationAdminController.php` (**Baru**: pengelolaan status approve/reject pendaftaran di admin).
6. `routes/web.php` (Rute pendaftaran publik & rute admin edukasi).
7. `resources/views/pages/terangin.blade.php` (Tombol & modal pendaftaran edukasi).
8. `resources/views/pages/admin/edukasi.blade.php` (**Baru**: monitoring daftar peserta).

#### C. Detail Perubahan Kode
* **`EducationController.php` (Transaksi Atomik Validasi Sisa Kuota):**
  ```php
  use Illuminate\Support\Facades\DB;
  use Illuminate\Support\Str;

  public function register(Request $request, $eventId)
  {
      $validated = $request->validate([
          'nama_penanggung_jawab' => 'required|string|max:100',
          'instansi' => 'required|string|max:150',
          'email' => 'required|email|max:100',
          'no_whatsapp' => 'required|string|max:20',
          'jumlah_peserta' => 'required|integer|min:1|max:200',
          'catatan' => 'nullable|string|max:500',
      ]);

      return DB::transaction(function () use ($validated, $eventId) {
          $event = EducationEvent::where('is_active', true)->lockForUpdate()->findOrFail($eventId);
          
          $terdaftar = EducationRegistration::where('education_event_id', $event->id)
              ->whereIn('status', ['menunggu', 'disetujui'])
              ->sum('jumlah_peserta');

          $sisaKuota = $event->kuota - $terdaftar;
          if ($validated['jumlah_peserta'] > $sisaKuota) {
              return back()->withErrors(['jumlah_peserta' => "Kuota tidak mencukupi. Sisa kuota hanya {$sisaKuota} orang."]);
          }

          $kode = 'EDK-' . strtoupper(Str::random(6));
          $reg = EducationRegistration::create([
              'education_event_id' => $event->id,
              'kode_pendaftaran' => $kode,
              'nama_penanggung_jawab' => $validated['nama_penanggung_jawab'],
              'instansi' => $validated['instansi'],
              'email' => $validated['email'],
              'no_whatsapp' => $validated['no_whatsapp'],
              'jumlah_peserta' => $validated['jumlah_peserta'],
              'catatan' => $validated['catatan'] ?? null,
              'status' => 'menunggu',
          ]);

          return back()->with('success', "Pendaftaran berhasil! Kode registrasi Anda: {$kode}. Menunggu konfirmasi pengelola.");
      });
  }
  ```

#### D. Verifikasi
* Lakukan pendaftaran rombongan melebihi sisa kuota event → sistem menolak dengan pesan error yang jelas.
* Data pendaftaran yang berhasil langsung muncul di menu Admin Edukasi dengan status "Menunggu Konfirmasi".

---

### Commit 9: `feat(shop)` — Toko Produk Olahan, Keranjang Sesi, & Midtrans Snap (Revisi Poin 4)

#### A. Konsep & Masalah
* Halaman `/produk-olahan` hanya memiliki tombol statis menuju formulir pesan biasa, tidak memiliki harga resmi, keranjang belanja, kalkulasi biaya, maupun integrasi pembayaran online.

#### B. Daftar File yang Disentuh
1. `database/migrations/xxxx_xx_xx_create_products_table.php` (**Baru**: master data produk, harga, stok).
2. `database/migrations/xxxx_xx_xx_create_orders_table.php` (**Baru**: transaksi, status bayar, snap token).
3. `database/migrations/xxxx_xx_xx_create_order_items_table.php` (**Baru**: item rincian pesanan).
4. `app/Models/Product.php`, `app/Models/Order.php`, `app/Models/OrderItem.php` (**Baru**).
5. `config/services.php` (Tambahkan konfigurasi `midtrans`).
6. `app/Http/Controllers/CartController.php` (**Baru**: simpan/ubah keranjang via Session).
7. `app/Http/Controllers/CheckoutController.php` (**Baru**: integrasi Snap Token & Webhook Notification Midtrans).
8. `app/Http/Controllers/Admin/ProductAdminController.php` & `OrderAdminController.php` (**Baru**).
9. `routes/web.php` (Rute cart, checkout, order summary, admin order, webhook bypass CSRF di `bootstrap/app.php`).
10. `resources/views/pages/produk-olahan.blade.php` (Katalog produk dengan harga & tombol tambah keranjang).
11. `resources/views/pages/cart.blade.php`, `checkout.blade.php`, `order-pay.blade.php` (**Baru**).
12. `resources/views/components/navbar.blade.php` (Indikator badge jumlah item di keranjang).

#### C. Detail Perubahan Kode
* **Bypass CSRF Webhook di `bootstrap/app.php`:**
  ```php
  $middleware->validateCsrfTokens(except: [
      '/midtrans/notification',
  ]);
  ```
* **Integrasi Snap Midtrans di `CheckoutController.php`:**
  ```php
  \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
  \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
  \Midtrans\Config::$isSanitized = true;
  \Midtrans\Config::$is3ds = true;

  $params = [
      'transaction_details' => [
          'order_id' => $order->order_code,
          'gross_amount' => (int) $order->total_amount,
      ],
      'customer_details' => [
          'first_name' => $order->customer_name,
          'email' => $order->customer_email,
          'phone' => $order->customer_phone,
      ],
  ];

  $snapToken = \Midtrans\Snap::getSnapToken($params);
  $order->update(['snap_token' => $snapToken]);
  ```
* **Verifikasi Signature Webhook Midtrans (SHA-512):**
  ```php
  $signatureKey = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . config('services.midtrans.server_key'));
  if ($signatureKey !== $request->signature_key) {
      return response()->json(['message' => 'Invalid signature'], 403);
  }
  ```

#### D. Verifikasi
* Masukkan produk olahan mangrove ke keranjang → badge counter di navbar bertambah.
* Lakukan checkout → popup Midtrans Snap muncul di layar untuk pilihan pembayaran (QRIS / VA / E-wallet).
* Simulasi bayar berhasil via Midtrans Simulator → status order otomatis berubah menjadi `paid` dan `diproses`.

---

### Commit 10: `feat(gallery)` — Galeri Dokumentasi Foto & Embed Video Kegiatan (Revisi Poin 6)

#### A. Konsep & Masalah
* Dokumentasi kawasan saat ini hanya log teks aktivitas singkat tanpa etalase galeri visual resolusi penuh atau video dokumentasi yang tertata rapi.

#### B. Daftar File yang Disentuh
1. `database/migrations/xxxx_xx_xx_create_galleries_table.php` (**Baru**: tabel `galleries`).
2. `app/Models/Gallery.php` (**Baru**: model `Gallery`).
3. `app/Http/Controllers/GalleryController.php` (**Baru**: publik filter & admin CRUD foto/video).
4. `routes/web.php` (Rute publik `/galeri` & admin `/admin/galeri`).
5. `resources/views/pages/galeri.blade.php` (**Baru**: etalase media publik dengan filter Foto vs Video dan modal viewer).
6. `resources/views/pages/admin/galeri.blade.php` (**Baru**: manajemen unggah foto atau embed link video).
7. `resources/views/components/navbar.blade.php` (Tambahkan menu navigasi "Galeri").

#### C. Detail Perubahan Kode
* **`GalleryController.php` (Transformasi YouTube Embed Link):**
  ```php
  // Konversi link youtube biasa menjadi link embed iframe aman
  if ($request->tipe === 'video' && $request->filled('video_url')) {
      $url = $request->video_url;
      if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $match)) {
          $gallery->video_url = 'https://www.youtube.com/embed/' . $match[1];
      } else {
          $gallery->video_url = $url;
      }
  }
  ```

#### D. Verifikasi
* Unggah foto resolusi tinggi dan tambahkan 1 video YouTube melalui admin galeri.
* Halaman `/galeri` membagi media dengan filter interaktif; klik foto menampilkan modal pratinjau besar, klik video memutar frame YouTube langsung.

---

### Commit 11: `feat(i18n)` — Sistem Multi-Bahasa Full Bilingual ID/EN (Revisi Poin 9)

#### A. Konsep & Masalah
* Target audiens CSR dan perdagangan karbon adalah korporasi multinasional dan lembaga internasional, sehingga seluruh konten antarmuka dan narasi program wajib tersedia dalam Bahasa Indonesia dan Bahasa Inggris.

#### B. Daftar File yang Disentuh
1. `database/migrations/xxxx_xx_xx_add_bilingual_columns.php` (**Baru**: kolom `_en` pada `programs`, `program_contents`, `education_events`, `products`, `galleries`, `reports`).
2. `app/Models/Concerns/HasLocalizedAttributes.php` (**Baru**: Trait otomatis mengembalikan atribut bahasa aktif: `$model->t('judul')`).
3. Model Terkait (`Program`, `ProgramContent`, `Product`, dll. menggunakan trait di atas).
4. `app/Http/Middleware/SetLocale.php` (**Baru**: membaca session `locale` dan mengeset `app()->setLocale()`).
5. `bootstrap/app.php` (Daftarkan `SetLocale` ke grup middleware `web`).
6. `routes/web.php` (Rute switcher bahasa: `GET /lang/{locale}`).
7. `lang/id/*.php` dan `lang/en/*.php` (**Baru**: kamus terjemahan menu, tombol, header, footer, form).
8. `resources/views/components/navbar.blade.php` (Tombol switch `ID | EN`).
9. View publik Blade (`home`, `program`, `csr`, `karbon-trading`, dll. ganti string statis dengan `__('nav.xxx')`).

#### C. Detail Perubahan Kode
* **`HasLocalizedAttributes.php`:**
  ```php
  namespace App\Models\Concerns;

  trait HasLocalizedAttributes
  {
      public function t(string $attribute): ?string
      {
          $locale = app()->getLocale();
          $localizedAttr = $attribute . '_' . $locale;

          if ($locale !== 'id' && !empty($this->{$localizedAttr})) {
              return $this->{$localizedAttr};
          }

          return $this->{$attribute} ?? null;
      }
  }
  ```
* **Switcher di Navbar (`components/navbar.blade.php`):**
  ```blade
  <div class="flex items-center gap-1 rounded-full border border-neutral-200 bg-neutral-50 p-1 text-xs font-semibold">
      <a href="{{ route('lang.switch', 'id') }}" 
         class="rounded-full px-2 py-0.5 transition {{ app()->getLocale() === 'id' ? 'bg-primary text-white shadow-sm' : 'text-neutral-600 hover:text-neutral-900' }}">
         ID
      </a>
      <a href="{{ route('lang.switch', 'en') }}" 
         class="rounded-full px-2 py-0.5 transition {{ app()->getLocale() === 'en' ? 'bg-primary text-white shadow-sm' : 'text-neutral-600 hover:text-neutral-900' }}">
         EN
      </a>
  </div>
  ```

#### D. Verifikasi
* Klik tombol **EN** di navigasi navbar:
  * Menu navigasi berubah menjadi: *Home, Programs, Biodiversity, Processed Products, Terang-In, CSR, Carbon Trading, Gallery, Contact Us*.
  * Judul dan deskripsi program menampilkan teks versi bahasa Inggris.

---

### Commit 12: `test(qa)` — Seeder Master Data & Pengujian End-to-End

#### A. Konsep & Masalah
* Memastikan seluruh migrasi database berjalan mulus dari awal hingga akhir (`migrate:fresh`), data bibit master tersaji lengkap, serta seluruh skenario bisnis revisi mitra lulus uji.

#### B. Daftar File yang Disentuh
1. `database/seeders/RolePermissionSeeder.php` (Setup default roles & granular permissions).
2. `database/seeders/UserSeeder.php` (Akun `superadmin@krm.com` & `operator@krm.com`).
3. `database/seeders/MitraSeeder.php` (Data mitra terisi logo dan kategori CSR / Pendidikan).
4. `database/seeders/ProductSeeder.php` (**Baru**: produk olahan sirup & stik mangrove dengan harga).
5. `database/seeders/EducationEventSeeder.php` (**Baru**: jadwal simulasi tur edukasi).
6. `database/seeders/DatabaseSeeder.php` (Urutan pemanggilan seluruh seeder secara konsisten).
7. `tests/Feature/MitraRevisionTest.php` (**Baru**: automated test verifikasi auth, RBAC, locking kuota, dan webhook).

#### C. Detail Perubahan Kode
* **Urutan `DatabaseSeeder.php`:**
  ```php
  public function run(): void
  {
      $this->call([
          RolePermissionSeeder::class,
          UserSeeder::class,
          MitraSeeder::class,
          ProgramSeeder::class,
          ProgramContentSeeder::class,
          ProductSeeder::class,
          EducationEventSeeder::class,
      ]);
  }
  ```

#### D. Verifikasi
* Jalankan perintah:
  ```bash
  php artisan migrate:fresh --seed
  php artisan test
  ```
* Seluruh test case status **PASS** (Hijau), semua akun demo bisa digunakan untuk presentasi dan pengujian live oleh mitra.

---

## 5. Strategi Branching & Checklist Eksekusi Pengembang

Untuk memastikan kerapian riwayat repositori Git, disarankan menggunakan alur cabang fitur terisolasi:

```text
main
  └── feat/revisi-mitra-complete
        ├── Commit 1: fix(security): audit bug kritis & isolasi rute admin
        ├── Commit 2: feat(auth): penutupan registrasi mandiri publik
        ├── Commit 3: feat(rbac): user CRUD, status akun & granular permissions
        ├── Commit 4: feat(mitra): standardisasi skema & logo instansi
        ├── Commit 5: feat(biodiversity): pencarian & filter spesies
        ├── Commit 6: feat(maps): integrasi peta Google Maps Gunung Anyar
        ├── Commit 7: feat(reports): manajemen dokumen laporan PDF publik
        ├── Commit 8: feat(education): formulir edukasi & validasi kuota
        ├── Commit 9: feat(shop): e-commerce produk olahan & Midtrans Snap
        ├── Commit 10: feat(gallery): galeri foto resolusi penuh & video
        ├── Commit 11: feat(i18n): multi-bahasa full bilingual ID/EN
        └── Commit 12: test(qa): database seeder & pengujian end-to-end
```

### Checklist Pengembang per Commit:
1. Pastikan setiap commit hanya menyentuh file yang relevan dengan ruang lingkupnya (*single responsibility*).
2. Jalankan pemeriksaan linter: `vendor/bin/pint --dirty` sebelum melakukan commit.
3. Jalankan pengujian parsial untuk fitur terkait sebelum berpindah ke commit berikutnya.
4. Gunakan pesan commit berbahasa standar sesuai konvensi Conventional Commits di atas agar riwayat git rapi dan mudah diaudit oleh tim mitra.
