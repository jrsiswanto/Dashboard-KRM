# Rencana Optimasi Clean Code & Mitigasi High-Risk (Dashboard-KRM)

Dokumen ini adalah **rancangan perombakan menuju *Clean Code*** sekaligus **mitigasi seluruh celah *High-Risk*** pada **Dashboard-KRM** sebelum mengerjakan 10 poin revisi mitra. Prinsip utamanya adalah **membuat kode jauh lebih simpel, efektif, dan mudah dirawat tanpa mengurangi satu pun fungsi yang sudah ada**.

> **Batasan Dokumen:** Murni rancangan arsitektur dan *refactoring* (tanpa kode program). Lingkungan berada di tahap **development / staging** sehingga migrasi perbaikan skema dan *seeding* ulang aman dijalankan.

---

## Bagian 1: Fokus High-Risk & Cara Penanganannya

Berikut daftar risiko paling berbahaya yang ditemukan pada audit kode aktual beserta skenario ancaman dan mekanisme penanganannya:

### 1. [CRITICAL] Rute Panel Admin Terbuka Tanpa Login
* **Akar Masalah:** Di `routes/web.php`, rute `/admin/csr`, `/admin/pesan`, `/admin/aktivitas`, `/admin/program`, `/tambah-program`, dan `program_content` ditulis di luar grup `middleware('auth')`.
* **Skenario Risiko:** Siapa saja yang mengetahui URL admin dapat langsung membuka dashboard operasional, membaca data pengajuan CSR/pesan pribadi, hingga mengubah atau menghapus data program tanpa login.
* **Cara Penanganan:** Menyatukan seluruh rute operasional admin ke dalam satu grup terproteksi `middleware(['auth', 'active'])` dan menghapus rute `program_content` yang tidak terpakai.

### 2. [HIGH] Akun `nonaktif` Tetap Bisa Login & `last_seen` Mati
* **Akar Masalah:** Autentikasi Breeze hanya memeriksa email & password tanpa memeriksa kolom `status` (`aktif` / `nonaktif`). Selain itu, kolom `last_seen` tidak pernah diisi, dan tampilan `manajemen.blade.php` justru memanggil `last_active` yang tidak ada di database.
* **Skenario Risiko:** Staf yang sudah diberhentikan atau dinonaktifkan tetap bisa masuk ke CMS. Jika statusnya diubah menjadi `nonaktif` saat ia sedang login, sesinya tidak terputus.
* **Cara Penanganan:**
  * Menambahkan validasi status `aktif` di alur login (`LoginRequest`).
  * Membuat satu middleware ringan (`EnsureUserIsActive`) untuk memutus sesi otomatis jika akun berubah menjadi `nonaktif` di tengah jalan, sekaligus memperbarui `last_seen` maksimal 1 kali setiap 5 menit (hemat query).
  * Memperbaiki `manajemen.blade.php` agar membaca `last_seen`.

### 3. [HIGH] Mismatch Kolom Database `mitras` (CRUD Gagal Total)
* **Akar Masalah:** Migrasi & `MitraSeeder` membuat kolom `nama_perusahaan/instansi`, `jenis_kontribusi`, `jumlah`, `tahun`, sedangkan `Mitra.php` dan `MitraController.php` memvalidasi/menyimpan `nama_perusahaan`, `program_krm`, `dukungan`, `periode`.
* **Skenario Risiko:** Setiap aksi Tambah atau Edit Mitra di panel admin berujung error SQL / kolom tidak ditemukan, dan nama kolom mengandung `/` berisiko memicu bug query.
* **Cara Penanganan:** Membuat migrasi untuk me-rename `nama_perusahaan/instansi` menjadi `nama_instansi`, lalu menyeragamkan Model `Mitra`, `MitraController`, `MitraSeeder`, dan tampilan admin CSR ke satu skema nama kolom yang konsisten.

### 4. [HIGH] Celah IDOR & Data Korup di `ProgramAdminController@save`
* **Akar Masalah:** Saat memperbarui sub-konten program, sistem mencari `ProgramContent` langsung berdasarkan `id` dari input request tanpa memastikan `program_id`-nya cocok dengan program yang sedang diedit. Seluruh proses simpan program, sub-konten, dan upload file juga tidak dibungkus transaksi database.
* **Skenario Risiko:** Manipulasi ID di form dapat menimpa konten milik program lain (*Insecure Direct Object Reference*). Jika terjadi kegagalan di tengah proses upload/simpan, data `programs` tersimpan tapi `program_contents` terputus (*partial save*).
* **Cara Penanganan:** Membatasi pencarian update/hapus `ProgramContent` dengan syarat ganda (`id` + `program_id` milik program terkait) dan membungkus seluruh alur simpan dalam `DB::transaction()`.

### 5. [HIGH] Form Publik Tanpa Rate Limiting (Rawan Spam & Flooding)
* **Akar Masalah:** Endpoint `POST /hubungi-kami` dan `POST /csr/pengajuan` terbuka bebas tanpa batasan frekuensi pengiriman.
* **Skenario Risiko:** Bot atau pengguna iseng dapat mengirim ribuan permintaan per menit yang memenuhi tabel `contacts` dan `pengajuan_csrs` serta memperlambat server.
* **Cara Penanganan:** Memasang middleware `throttle` bawaan Laravel pada kedua rute POST publik tersebut (misalnya maksimal 5–10 pengiriman per menit per IP).

### 6. [MEDIUM-HIGH] Modal Edit Profil 404 & Inkonsistensi Penghapusan/Penamaan File
* **Akar Masalah:**
  * Modal **Edit Profil** di `layouts/admin.blade.php` mengirim form ke `PUT /admin/profile/{id}` yang tidak ada di `routes/web.php`, serta highlight menu CSR memakai `admin-csr` alih-alih `admin.csr*`.
  * `ProgramAdminController` mengunggah gambar ke `public/assets/`, tetapi saat menghapus file lama mengecek `Storage::disk('public')`, dan method `destroy()` sama sekali tidak menghapus file gambar.
  * Nama file di `public/assets/` banyak memakai spasi dan huruf kapital (`Biodiversitas Hero.jpg`), sementara data pertama `MitraSeeder` mengandung karakter rusak (`PERTAMΙΝΑ`).
* **Cara Penanganan:** Memperbaiki rute profil admin agar otomatis mengikat `auth()->user()` (tanpa `{id}` di URL), menyamakan cleanup file menggunakan `File::delete(public_path('assets/...'))`, menstandarkan nama aset menjadi *lowercase kebab-case* tanpa spasi, dan memperbaiki string `'PERTAMINA'`.

---

## Bagian 2: Rancangan Clean Code & Penyederhanaan Kode Tidak Efektif

Target utama *refactoring* ini adalah mengubah **kode gemuk, duplikatif, dan melanggar MVC** menjadi **kode yang ringkas, satu tanggung jawab (*Single Responsibility*), tanpa mengubah perilaku fitur**:

| Area / File | Kondisi Tidak Efektif Saat Ini | Rancangan Perbaikan (*Clean Code*) | Dampak Positif |
| :--- | :--- | :--- | :--- |
| **`ProgramAdminController`** | Method `save()` sepanjang 61 baris dengan kompleksitas tinggi (validasi, upload gambar utama, hapus konten, loop upsert sub-konten + N+1 query dalam satu fungsi). | Pisah validasi ke **Form Request** (`SaveProgramRequest`). Ekstrak tugas upload/hapus gambar ke satu helper file sederhana (`AssetHelper` atau trait/method privat) dan pisah sinkronisasi `contents` ke method privat kecil berbatas transaksi. | `save()` menyusut menjadi alur pendek yang mudah dibaca, bebas N+1, dan aman dari *orphan files*. |
| **`AdminController`** | 1) Berisi 4 method duplikat manajemen user (`manajemenIndex/Store/Update/Destroy`) yang juga punya bug filter pencarian `orWhere` tidak terkurung.<br>2) `Dasboard()` menjalankan **12 query terpisah** di dalam loop `for` untuk grafik.<br>3) `activityIndex()` memuat semua baris tanpa paginasi. | 1) Hapus seluruh method `manajemen*` dari `AdminController` (fokuskan manajemen user hanya di `UserController`).<br>2) Ganti 12 query loop dengan **1 query agregasi tunggal** per bulan, lalu petakan ke 12 bulan di PHP.<br>3) Tambahkan paginasi di `activityIndex()`. | Menghilangkan duplikasi kode, memangkas 12 query dashboard jadi 1 query, dan menjaga halaman aktivitas tetap ringan. |
| **`MitraController` & `UserController`** | Aturan validasi ditulis ulang di `store()` dan `update()`. `MitraController@index` menumpuk 7 query statistik & daftar sekaligus. | Gunakan **Form Request** (`StoreMitraRequest` / `UserRequest`) atau satu method aturan bersama agar validasi tidak ditulis dua kali. Rapikan pengambilan statistik mitra menjadi lebih ringkas. | Controller hanya bertugas mengatur alur request-response; validasi terpusat dan konsisten. |
| **`PageController` & View Publik (`biodiversitas`, `pirolisis`)** | 1) `biodiversitas.blade.php` & `pirolisis.blade.php` melakukan query Eloquent langsung di dalam Blade dengan ID statis (`find(5)`, `find(1)`) tanpa cek null.<br>2) `biodiversitas.blade.php` menduplikasi blok HTML `.krm-split` dua kali hanya untuk membalik posisi gambar kiri-kanan (`@if($loop->even)`).<br>3) `PageController` punya 11 method satu baris yang seragam. | 1) Pindahkan query ke `PageController` berdasarkan nama program (bukan hardcode ID) dengan *eager loading* dan penanganan null-safe.<br>2) Sederhanakan loop `.krm-split` di Blade menjadi **1 blok tunggal** yang hanya mengganti class urutan (`order-md-2` / `order-md-1`) secara kondisional.<br>3) Gunakan satu helper privat di `PageController` untuk penyajian halaman program dinamis. | Mematuhi MVC murni, markup Blade berkurang hampir separuh, dan halaman tidak crash jika data program diubah. |
| **`ContactController`** | `adminIndex()` mengambil seluruh pesan dengan `->get()` tanpa paginasi; validasi di `store()` terlalu panjang formatnya. | Tambahkan paginasi pada `adminIndex()` dan pindahkan validasi ke `StoreContactRequest`. | Skalabilitas kotak masuk aman dan controller lebih ramping. |
| **`routes/web.php`** | Rute admin tersebar acak di luar dan di dalam `auth`, definisi `GET /hubungi-kami` ganda, serta ada `Route::resource('program_content')` yang mengarah ke controller kosong. | Kelompokkan rute menjadi 2 blok tegas: **Blok Publik** dan **Blok Admin (`auth` + `active`)** dengan penamaan rute yang seragam; hapus rute ganda dan resource kosong. | Peta rute langsung terbaca dalam sekali lihat dan mustahil ada rute admin yang bocor. |
| **Kebersihan Repositori** | Ada file kosong (`PengajuanCsr.php`, `ProgramContentController.php`) dan arsip sampah (`program.blade.zip`, `admin.zip`, tangkapan layar root). | Hapus seluruh file kosong dan arsip `.zip` yang tidak terpakai oleh aplikasi. | Struktur folder proyek bersih, bebas kebingungan bagi developer lain. |

---

## Bagian 2B: Pembersihan Paket Tidak Terpakai & Migrasi ke `pnpm`

### 1. Audit Paket yang Tidak Dipakai
* **Frontend (`package.json`):**
  * **`@tailwindcss/vite` (`^4.0.0`):** Tidak digunakan dan berpotensi konflik versi karena proyek ini memakai Tailwind v3 (`tailwindcss` `^3.1.0`, `postcss.config.js`, `tailwind.config.js`, serta directive `@tailwind` di `resources/css/app.css`), sementara `vite.config.js` hanya memuat `laravel-vite-plugin`. **Status: Dihapus.**
  * **`fontaine` (`^0.8.2`):** Tidak pernah di-import di `vite.config.js`, `resources/js/`, maupun `resources/css/`. **Status: Dihapus.**
  * **`@laravel/multiplex` (`^0.4.1` di `optionalDependencies`):** Tidak digunakan di konfigurasi maupun kode aplikasi. **Status: Dihapus.**
  * *(Catatan)* `alpinejs`, `axios`, `@tailwindcss/forms`, `tailwindcss`, `postcss`, `autoprefixer`, `laravel-vite-plugin`, `vite`, dan `concurrently` **tetap dipertahankan** karena aktif dipakai oleh Breeze (`app.js`, `bootstrap.js`, `tailwind.config.js`) dan script `composer dev`.
* **Backend (`composer.json`):**
  * **`laravel/sail` (`^1.41` di `require-dev`):** Hanya dibutuhkan jika pengembangan memakai Docker Sail. Jika pengembangan lokal memakai PHP/Laragon/XAMPP langsung, paket ini **opsional untuk dihapus** guna merampingkan `vendor/`.

### 2. Rencana Migrasi ke `pnpm` (Sangat Bisa & Direkomendasikan)
`pnpm` sudah terpasang di lingkungan kerja (terdeteksi versi `12.25.1`), dan `laravel-vite-plugin` + `vite` kompatibel penuh dengan `pnpm`. Langkah migrasi bersihnya:
1. **Pembersihan Lockfile Lama:** Menghapus `package-lock.json` dan folder `node_modules` lama milik `npm`.
2. **Instalasi Ulang dengan `pnpm`:** Menjalankan `pnpm install` setelah paket yang tidak dipakai dihapus dari `package.json`, sehingga terbentuk `pnpm-lock.yaml` yang jauh lebih cepat dan hemat ruang disk.
3. **Penyesuaian Script `composer.json`:** Mengubah perintah `npm install`, `npm run build`, `npm run dev`, dan `npx concurrently` di dalam script `setup` dan `dev` pada `composer.json` agar memanggil `pnpm install`, `pnpm run build`, `pnpm exec concurrently`, dan `pnpm run dev`.
4. **Update `.gitignore` (jika perlu):** Memastikan `pnpm-lock.yaml` tetap terlacak di Git untuk konsistensi tim.

---

## Bagian 3: Peta Eksekusi Bertahap (4 Fase)

### Fase 1 — Pengamanan Akses & Perbaikan Rute (High-Risk P0)
1. Bungkus seluruh rute admin di `routes/web.php` ke dalam `middleware(['auth', 'active'])` dan hapus rute duplikat/kosong.
2. Tambahkan `throttle` pada rute `POST /hubungi-kami` dan `POST /csr/pengajuan`.
3. Terapkan pengecekan `status === 'aktif'` di `LoginRequest` + middleware `EnsureUserIsActive` + pembaruan `last_seen`.
4. Perbaiki rute modal Edit Profil admin (`auth()->user()`), perbaikan tampilan `last_seen` di `manajemen.blade.php`, dan perbaikan highlight sidebar `admin.csr*`.

### Fase 2 — Integritas Data & Keamanan Transaksi (High-Risk P0)
1. Buat migrasi rename kolom `mitras` (`nama_perusahaan/instansi` → `nama_instansi`) dan selaraskan `Mitra`, `MitraController`, `MitraSeeder` (sekalian perbaiki mojibake `'PERTAMINA'`), serta view `admin/csr.blade.php`.
2. Refactor `ProgramAdminController@save` menggunakan Form Request, helper upload/hapus aset, validasi kepemilikan `program_id` (anti-IDOR), dan `DB::transaction()`.
3. Pastikan `ProgramAdminController@destroy` juga membersihkan file gambar utama dan sub-konten dari `public/assets/`.

### Fase 3 — Optimasi Performa & Clean Code MVC (P1)
1. Hapus method duplikat `manajemen*` dari `AdminController`, optimasi grafik `Dasboard()` dari 12 query menjadi 1 query agregasi, dan tambahkan paginasi pada `activityIndex()` & `ContactController@adminIndex()`.
2. Pindahkan query dari `biodiversitas.blade.php` dan `pirolisis.blade.php` ke `PageController` (berbasis nama program + null-safe), serta sederhanakan blok `.krm-split` yang duplikat di `biodiversitas.blade.php`.
3. Ekstrak Form Request pada `UserController`, `MitraController`, dan `ContactController` untuk menghilangkan duplikasi validasi.

### Fase 4 — Standarisasi Aset Media, Pembersihan Paket & Migrasi `pnpm` (P2)
1. Standarisasi seluruh nama file gambar di `public/assets/` ke format *lowercase* tanpa spasi, lalu perbarui referensinya di Blade dan Seeder.
2. Terapkan sanitasi nama file otomatis pada setiap upload baru di admin.
3. Hapus file sampah & controller kosong (`PengajuanCsr.php`, `ProgramContentController.php`, `program.blade.zip`, `admin.zip`).
4. Hapus paket frontend tidak terpakai (`@tailwindcss/vite`, `fontaine`, `@laravel/multiplex`) dari `package.json` (serta `laravel/sail` di `composer.json` jika tidak memakai Docker), hapus `package-lock.json` & `node_modules`, lalu jalankan `pnpm install` dan sesuaikan script `setup`/`dev` di `composer.json` ke `pnpm`.

---

## Bagian 4: Checklist Verifikasi Akhir

* [ ] Seluruh URL admin (`/admin/*`, `/tambah-program`) menolak akses tamu dan mengarahkan ke `/login`.
* [ ] Akun `nonaktif` ditolak saat login dan otomatis logout bila dinonaktifkan saat sesi berjalan.
* [ ] Kolom "Terakhir Aktif" menampilkan waktu aktual `last_seen` dan modal **Edit Profil** berhasil menyimpan tanpa 404.
* [ ] Form publik (*Hubungi Kami* & *Pengajuan CSR*) memblokir pengiriman berlebih dengan status `429 Too Many Requests`.
* [ ] CRUD **Mitra CSR**, **Program KRM**, **Aktivitas**, dan **Pesan** berjalan lancar tanpa error SQL, tanpa celah IDOR, dan tanpa meninggalkan *orphan files*.
* [ ] Grafik Dashboard admin hanya mengeksekusi 1 query agregasi; tabel Aktivitas & Pesan sudah terpaginasi.
* [ ] Tidak ada query database di dalam file Blade dan tidak ada blok HTML duplikat pada daftar spesies biodiversitas.
* [ ] Seluruh aset gambar di `public/assets/` bernama *lowercase* tanpa spasi dan tampil normal di semua halaman.
* [ ] Paket tidak terpakai sudah dibersihkan, `pnpm-lock.yaml` aktif, serta `pnpm run build` berjalan sukses tanpa error.
* [ ] `php artisan migrate:fresh --seed` dan `php artisan test` lulus 100% tanpa error.
