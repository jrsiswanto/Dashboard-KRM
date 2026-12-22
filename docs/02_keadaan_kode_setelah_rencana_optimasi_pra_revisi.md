# Dokumentasi Keadaan Kode: Dashboard-KRM (Pasca Optimasi Pra-Revisi)

## 1. Gambaran Umum Proyek

**Dashboard-KRM** adalah aplikasi web berbasis **Laravel 12** yang berfungsi sebagai platform informasi publik program lingkungan Kebun Raya Mangrove (KRM) Surabaya sekaligus sistem manajemen internal (panel admin) untuk pengelolaan data program, aktivitas lapangan, kemitraan CSR, pesan kontak, serta pengajuan program *Corporate Social Responsibility* (CSR).

Aplikasi ini menerapkan pola arsitektur **MVC (Model-View-Controller)** dengan pemisahan yang jelas antara antarmuka pengunjung (*frontend* publik) dan panel pengelolaan (*backend* admin) yang berfungsi sebagai *Content Management System* (CMS) dinamis.

Pasca pelaksanaan **Rencana Optimasi Pra-Revisi (Fase 1 hingga Fase 4)**, seluruh celah keamanan berisiko tinggi (*high-risk*) telah ditutup, validasi dipusatkan melalui *Form Request*, pengelolaan media distandarisasi melalui layanan khusus, kueri pangkalan data dan tampilan Blade disederhanakan, berkas sampah serta paket tidak terpakai telah dibersihkan, dan pengelolaan dependensi *frontend* telah bermigrasi penuh ke **pnpm**.

---

## 2. Teknologi & Paket Utama

* **Backend Framework:** Laravel `^12.0` (PHP `^8.2`)
* **Autentikasi:** Laravel Breeze `^2.4` (dengan kustomisasi atribut `role`, `status`, `last_seen`, serta pengecekan keaktifan akun)
* **Frontend & Styling:** Blade Templating Engine, Tailwind CSS `^3.1.0`, Tailwind Forms `^0.5.2`, PostCSS, Autoprefixer, Vite `^8.0.0`, Alpine.js `^3.4.2`, Axios `^1.20.0`, serta skrip kustom `public/js/main.js` dan `public/css/style.css`
* **Manajer Paket Frontend:** `pnpm` (menggunakan `pnpm-lock.yaml`; paket tidak terpakai seperti `@tailwindcss/vite`, `fontaine`, dan `@laravel/multiplex` beserta `package-lock.json` telah dihapus)
* **Database:** Relational Database (MySQL `dashboard_krm` untuk operasional / SQLite untuk pengujian) via Laravel Migrations & Seeders
* **Testing & Tooling:** Pest PHP `^4.7`, Laravel Pint `^1.24`, Laravel Pail `^1.2.2`, Laramin Laravel Brain `^2.7` *(paket `laravel/sail` telah dihapus dari `composer.json` dan `composer.lock`)*

---

## 3. Panduan Instalasi & Menjalankan Proyek (*Local Setup Guide*)

### A. Prasyarat Sistem
* PHP minimal versi 8.2 dengan ekstensi standar Laravel (`BCMath`, `Ctype`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PDO`, `Tokenizer`, `XML`)
* Composer versi 2.x
* Node.js & `pnpm` (untuk instalasi dependensi dan kompilasi aset Vite/Tailwind CSS)
* Database Server (MySQL / MariaDB)

### B. Ringkasan Alur Penyiapan Lokal
1. **Unduh Repositori & Pasang Dependensi:** Jalankan instalasi paket PHP melalui Composer dan paket *frontend* melalui `pnpm`.
2. **Konfigurasi Environment:** Salin berkas `.env.example` menjadi `.env`, hasilkan kunci aplikasi (*application key*), lalu sesuaikan kredensial koneksi database `dashboard_krm`.
3. **Migrasi Skema & Pengisian Data Awal:** Jalankan migrasi dan *seeder* untuk membentuk seluruh tabel (termasuk migrasi perbaikan nama kolom `mitras`) beserta data awal (6 program utama, 5 sub-konten program, data aktivitas, 47 riwayat mitra CSR 2019–2025 dengan ejaan `PERTAMINA` yang sudah diperbaiki, contoh kontak, pengajuan CSR, dan akun pengguna).
4. **Kompilasi Aset & Menjalankan Server:** Kompilasi aset produksi dengan `pnpm run build` atau jalankan seluruh layanan pengembangan secara bersamaan menggunakan skrip `composer run dev` (yang mengorkestrasi server Laravel, antrean, log Pail, dan Vite melalui `pnpm`).

---

## 4. Kredensial Akun Default (Hasil *Seeder*)

Setelah menjalankan migrasi dan *seeder* (`DatabaseSeeder` dan `UserSeeder`), tersedia akun uji coba sebagai berikut:

| Nama Pengguna | Email | Password | Role | Status Akun | Keterangan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Admin KRM** | `admin@krm.com` | `123456` | `operator-field` | `aktif` | Akun uji coba login bawaan dari `DatabaseSeeder` (default atribut model). |
| **Budi Raharjo** | `budi.raharjo@surabaya.go.id` | `password` | `super-admin` | `aktif` | Akses administrator utama. |
| **Siti Aminah** | `siti.aminah@krm.id` | `password` | `operator-field` | `aktif` | Akun operator lapangan aktif. |
| **Dodi Widodo** | `d.widodo@krm.id` | `password` | `operator-field` | `nonaktif` | Akun contoh nonaktif (otomatis ditolak saat login dan diputus sesinya oleh middleware). |

---

## 5. Fitur Utama Aplikasi

### A. Portal Publik (Halaman Pengunjung)
Menyajikan informasi edukatif dan layanan interaksi bagi masyarakat umum:
* **Halaman Utama & Katalog Program:** Beranda (`home.blade.php`) dan daftar program unggulan (`program.blade.php`) menggunakan komponen UI modular (`hero`, `about-strip`, `statistic-card`, `cta`, `info-bar`, `feature-grid`, `output-cards`, `program-card`, `step-list`).
* **Halaman Program Lingkungan & Energi Terbarukan:**
  * **Biodiversitas** (`biodiversitas.blade.php`) — Menampilkan koleksi spesies flora dan fauna mangrove secara dinamis dari database melalui *controller* dengan tata letak zig-zag tunggal yang ringkas.
  * **Pirolisis** (`pirolisis.blade.php`) — Informasi pengolahan biomassa menjadi *biochar*, *bio-oil*, dan *syngas* yang mengambil data program secara dinamis dari *controller*.
  * **Produk Olahan** (`produk-olahan.blade.php`) — Informasi minuman kesehatan, sirup, dan camilan mangrove.
  * **Karbon Trading** (`karbon-trading.blade.php`) — Informasi penyerapan karbon biru.
  * **Silvo Fishery** (`silvo-fishery.blade.php`) — Integrasi tambak ramah lingkungan dan mangrove.
  * **Solar Cell** (`solar-cell.blade.php`) — Pemanfaatan energi surya kawasan.
  * **Terangin** (`terangin.blade.php`) — Pemanfaatan energi angin pesisir.
* **Layanan Interaksi Publik (Dilengkapi Pembatasan Laju / *Rate Limiting*):**
  * **Pengajuan CSR** (`csr.blade.php`) — Formulir pengajuan kerja sama CSR dengan pembatasan maksimal 5 permintaan per menit per IP.
  * **Hubungi Kami** (`hubungi-kami.blade.php`) — Formulir pengiriman pesan pengunjung dengan pembatasan maksimal 5 permintaan per menit per IP.

### B. Panel Admin (Back-Office Terproteksi)
Seluruh modul pengelolaan wajib melewati autentikasi login dan verifikasi status akun `aktif`:
* **Dashboard Ringkasan (`pages/admin/dashboard.blade.php`):** Menampilkan total program, mitra, grafik aktivitas bulanan tahun berjalan (diambil dengan 1 kueri agregasi), serta 5 program dan 5 aktivitas terbaru.
* **Manajemen Program & Sub-Konten (`pages/admin/tambahprogram.blade.php`):** Pengelolaan terpadu program utama beserta sub-kontennya dalam satu transaksi database aman, dilengkapi unggah dan pembersihan gambar otomatis melalui `AssetManager`.
* **Monitoring Aktivitas (`pages/admin/aktivitas.blade.php`):** Pencatatan log kegiatan lapangan beserta tanggal dengan tampilan terpaginasi (15 baris per halaman).
* **Manajemen Mitra & Pengajuan CSR (`pages/admin/csr.blade.php`):** Pengelolaan daftar mitra resmi (kolom `nama_instansi`, terpaginasi 10 baris) serta daftar pengajuan CSR masuk (terpaginasi 10 baris) dengan penandaan status baca.
* **Kotak Masuk Kontak (`pages/admin/contact.blade.php`):** Daftar pesan pengunjung terpaginasi (15 baris per halaman) beserta statistik total, pesan baru, dan pesan dibaca.
* **Manajemen Pengguna (`pages/admin/manajemen.blade.php`):** Pengaturan akun staf, peran, status aktif/nonaktif, pemantauan `last_seen`, pencarian terkurung, serta proteksi agar admin tidak dapat menonaktifkan atau menghapus akunnya sendiri.
* **Edit Profil Admin (`layouts/admin.blade.php`):** Modal ubah profil pribadi pengguna yang sedang masuk (nama, email, dan kata sandi opsional) tanpa menyertakan ID pengguna pada URL.

---

## 6. Struktur & Skema Database Terkini

Basis data terdiri atas tabel bisnis utama dan tabel infrastruktur bawaan Laravel:

1. **Tabel `users`:** Menyimpan `id`, `name`, `email` (unik), `password` (ter-hash), `role` (default `operator-field`), `status` (default `aktif`), `last_seen` (*timestamp* aktivitas terakhir), `remember_token`, dan `timestamps`.
2. **Tabel `programs` & `program_contents`:** Relasi *One-to-Many*. Tabel `programs` menyimpan identitas utama (`nama`, `judul`, `deskripsi`, `gambar_utama`, `status`), sedangkan `program_contents` menyimpan rincian blok konten milik masing-masing program (`program_id` sebagai *foreign key* bertipe cascade, `judul`, `deskripsi`, `gambar`).
3. **Tabel `activities`:** Log kronologis kegiatan lapangan yang menyimpan `id`, `deskripsi`, `tanggal`, dan `timestamps`.
4. **Tabel `mitras`:** Data mitra CSR terkurasi dengan kolom `id`, `nama_instansi` (hasil migrasi penggantian nama dari `nama_perusahaan/instansi`), `jenis_kontribusi`, `jumlah`, `tahun`, `status` (`AKTIF` / `SELESAI`), dan `timestamps`.
5. **Tabel `pengajuan_csrs`:** Penampung *inbound leads* permohonan CSR publik (`id`, `nama`, `perusahaan`, `email`, `kategori`, `pesan`, `status` bernilai `BARU` / `DIBACA`, `timestamps`).
6. **Tabel `contacts`:** Penampung pesan formulir kontak (`id`, `nama`, `email`, `telepon`, `topik`, `pesan`, `status` bernilai `baru` / `dibaca`, `timestamps`).
7. **Tabel Infrastruktur Laravel:** `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, dan `password_reset_tokens`.

---

## 7. Peta Alur Lengkap Routing (`routes/web.php` & `routes/auth.php`)

Seluruh lalu lintas HTTP kini dipisahkan secara tegas antara blok publik, blok interaksi terproteksi *rate limiter*, dan blok admin terproteksi autentikasi serta status aktif. Rute duplikat `GET /hubungi-kami` pada `PageController` dan rute kosong `program_content` telah dihapus.

### A. Grup Halaman Publik (`PageController`)
| Metode | URI | Method Controller | Nama Rute | Keterangan Alur |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `home` | Menampilkan beranda utama kawasan KRM Surabaya. |
| `GET` | `/program` | `program` | `program` | Menampilkan katalog seluruh program lingkungan. |
| `GET` | `/biodiversitas` | `biodiversitas` | `biodiversitas` | Mengambil program Biodiversitas beserta relasi konten secara dinamis. |
| `GET` | `/produk-olahan` | `produkOlahan` | `produk-olahan` | Menampilkan halaman program Produk Olahan Mangrove. |
| `GET` | `/csr` | `csr` | `csr` | Menampilkan informasi program CSR dan formulir pengajuan. |
| `GET` | `/karbon-trading` | `karbonTrading` | `karbon-trading` | Menampilkan informasi program Karbon Trading. |
| `GET` | `/pirolisis` | `pirolisis` | `pirolisis` | Mengambil program Pirolisis beserta relasi konten secara dinamis. |
| `GET` | `/solar-cell` | `solarCell` | `solar-cell` | Menampilkan informasi program Solar Cell. |
| `GET` | `/silvo-fishery` | `silvoFishery` | `silvo-fishery` | Menampilkan informasi program Silvo Fishery. |
| `GET` | `/terangin` | `terangin` | `terangin` | Menampilkan informasi program Terangin. |

### B. Alur Interaksi Publik (`ContactController` & `MitraController`)
| Metode | URI | Controller & Method | Nama Rute | Perlindungan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/hubungi-kami` | `ContactController@index` | `hubungi-kami` | Terbuka untuk publik (definisi tunggal). |
| `POST` | `/hubungi-kami` | `ContactController@store` | `hubungi-kami.store` | `throttle:5,1` (maks. 5 kiriman/menit per IP). |
| `POST` | `/csr/pengajuan` | `MitraController@submitPengajuan` | `csr.pengajuan.store` | `throttle:5,1` (maks. 5 kiriman/menit per IP). |

### C. Alur Terproteksi Panel Admin & Profil (`middleware(['auth', 'active'])`)
Seluruh rute berikut wajib memiliki sesi login sah sekaligus berstatus `aktif`, serta pengalihan rute `/dashboard` menuju `/admin-dashboard` bagi pengguna terautentikasi:

1. **Dashboard & Pintasan Program:**
   * `GET /admin-dashboard` → `AdminController@Dasboard` (`admin.dashboard`)
   * `GET /tambah-program` → `ProgramAdminController@index` (`tambah-program`)
2. **Manajemen Profil Pribadi (`ProfileController`):**
   * `GET /profile` → `edit` (`profile.edit`)
   * `PATCH /profile` → `update` (`profile.update`)
   * `DELETE /profile` → `destroy` (`profile.destroy`)
   * `PUT /admin/profile` → `updateAdminProfile` (`admin.profile.update`)
3. **Manajemen Pengguna (`prefix('admin/manajemen')` → `UserController`):**
   * `GET /admin/manajemen` → `index` (`manajemen`)
   * `POST /admin/manajemen` → `store` (`manajemen.store`)
   * `PUT /admin/manajemen/{id}` → `update` (`manajemen.update`)
   * `DELETE /admin/manajemen/{id}` → `destroy` (`manajemen.destroy`)
4. **Manajemen Mitra CSR & Pengajuan (`prefix('admin/csr')` → `MitraController`):**
   * `GET /admin/csr` → `index` (`admin.csr`)
   * `POST /admin/csr` → `store` (`admin.csr.store`)
   * `PUT /admin/csr/{id}` → `update` (`admin.csr.update`)
   * `DELETE /admin/csr/{id}` → `destroy` (`admin.csr.destroy`)
   * `PUT /admin/csr/pengajuan/{id}/read` → `readPengajuan` (`admin.csr.pengajuan.read`)
   * `DELETE /admin/csr/pengajuan/{id}` → `destroyPengajuan` (`admin.csr.pengajuan.destroy`)
5. **Manajemen Kotak Masuk Pesan (`prefix('admin/pesan')` → `ContactController`):**
   * `GET /admin/pesan` → `adminIndex` (`admin.contact`)
   * `PATCH /admin/pesan/{contact}/dibaca` → `markAsRead` (`admin.contact.read`)
   * `DELETE /admin/pesan/{contact}` → `destroy` (`admin.contact.destroy`)
6. **Manajemen Aktivitas Lapangan (`prefix('admin/aktivitas')` → `AdminController`):**
   * `GET /admin/aktivitas` → `activityIndex` (`activity.index`)
   * `POST /admin/aktivitas` → `activityStore` (`activity.store`)
   * `PUT /admin/aktivitas/{id}` → `activityUpdate` (`activity.update`)
   * `DELETE /admin/aktivitas/{id}` → `activityDestroy` (`activity.destroy`)
7. **Manajemen Program KRM (`prefix('admin/program')` → `ProgramAdminController`):**
   * `GET /admin/program` → `index` (`admin.program`)
   * `GET /admin/program/api/{id}` → `getProgramData`
   * `POST /admin/program/save` → `save` (`admin.program.save`)
   * `DELETE /admin/program/{id}` → `destroy` (`admin.program.destroy`)

### D. Alur Autentikasi Breeze (`routes/auth.php`)
Mengatur rute registrasi (`GET/POST /register`), masuk (`GET/POST /login`), lupa kata sandi, reset kata sandi, verifikasi email (dengan `throttle:6,1`), konfirmasi kata sandi, pembaruan kata sandi, dan keluar (`POST /logout`). *(Catatan: penutupan registrasi publik dan implementasi RBAC Spatie masuk ke tahap implementasi revisi mitra berikutnya).*

---

## 8. Bedah Fungsi Komponen Aplikasi (Controller, Request, Middleware & Layanan)

### 1. `PageController` (Penyaji Portal Publik)
* Bertindak sebagai pengambil data terpusat untuk halaman publik sehingga tidak ada lagi kueri Eloquent di dalam berkas Blade.
* Menyediakan helper privat `renderProgram` untuk mencari program berdasarkan nama secara *case-insensitive* beserta relasi `contents` secara aman (*null-safe*).

### 2. `AdminController` (Dashboard & Manajemen Aktivitas)
* **`Dasboard()`:** Mengambil total program, total mitra, serta seluruh catatan aktivitas tahun berjalan dalam satu kueri lalu mengelompokkannya per bulan di PHP (memangkas 12 kueri terpisah menjadi 1 kueri), ditambah 5 program terbaru dan 5 aktivitas terbaru.
* **Manajemen Aktivitas:** Menyediakan daftar terpaginasi (15 baris per halaman) serta operasi tambah, ubah, dan hapus aktivitas lapangan. Seluruh method duplikat pengelolaan pengguna (`manajemen*`) sudah dihapus dari kelas ini.

### 3. `ProgramAdminController` (CMS Program Dinamis & Anti-IDOR)
* Menggunakan `SaveProgramRequest` untuk validasi induk program, file gambar utama, daftar ID konten yang dihapus (`deleted_contents`), dan larik sub-konten (`contents[]`).
* Proses penyimpanan (`save`) dan penghapusan (`destroy`) dibungkus dalam transaksi database (`DB::transaction`) untuk mencegah data tersimpan setengah (*partial save*).
* Pembaruan dan penghapusan sub-konten (`deleteRemovedContents` dan `syncContents`) membatasi pencarian berdasarkan pasangan `id` dan `program_id` induk sehingga menutup celah *Insecure Direct Object Reference* (IDOR).
* Seluruh unggahan dan penghapusan berkas gambar (baik saat ganti gambar, hapus sub-konten, maupun hapus program) ditangani melalui layanan `AssetManager`.

### 4. `MitraController` (Mitra CSR & Pengajuan Publik)
* Memisahkan logika pengelolaan mitra terverifikasi (validasi terpusat melalui `MitraRequest` menggunakan nama kolom `nama_instansi`, terpaginasi 10 baris dengan parameter `mitra_page`) dan pengelolaan pengajuan masuk dari publik (`submitPengajuan`, `readPengajuan`, `destroyPengajuan`, terpaginasi 10 baris dengan parameter `pengajuan_page`).

### 5. `ContactController` (Kotak Masuk Layanan Informasi)
* Menerima pesan publik dengan validasi terpusat melalui `StoreContactRequest`, menampilkan daftar kotak masuk admin secara terpaginasi (15 baris per halaman), serta menyediakan aksi penandaan dibaca dan penghapusan menggunakan *Route Model Binding*.

### 6. `UserController` & `ProfileController` (Manajemen Akun & Profil)
* **`UserController`:** Menggunakan `UserRequest` untuk validasi tambah/ubah pengguna, pengurungan filter pencarian (`search`, `role`, `status`), paginasi 10 baris, hashing kata sandi kondisional saat pembaruan, serta pencegahan agar pengguna yang login tidak dapat menonaktifkan atau menghapus akunnya sendiri.
* **`ProfileController`:** Menangani halaman profil standar Breeze sekaligus method `updateAdminProfile` untuk modal Edit Profil di sidebar admin dengan mengikat langsung akun `auth()->user()`.

### 7. `LoginRequest` & Middleware `EnsureUserIsActive`
* **`LoginRequest`:** Memeriksa kecocokan kredensial, memverifikasi status akun aktif melalui metode model `isActive()`, menolak akun `nonaktif` disertai *logout* segera dan pesan validasi, serta memperbarui kolom `last_seen` saat login berhasil. Dilengkapi pembatasan percobaan login sebanyak 5 kali per kombinasi email dan alamat IP.
* **`EnsureUserIsActive` (alias `active`):** Didaftarkan pada `bootstrap/app.php`. Pada setiap permintaan panel admin, middleware ini memutus sesi pengguna secara otomatis jika status akun berubah menjadi `nonaktif`, sekaligus memperbarui `last_seen` secara hemat kueri (maksimal 1 kali setiap 5 menit).

### 8. Layanan `AssetManager` (`app/Services/AssetManager.php`)
* Menstandarkan seluruh unggahan gambar admin agar tersimpan langsung di direktori `public/assets/` dengan format penamaan `timestamp-prefix-slug-nama-asli.ext` (huruf kecil tanpa spasi).
* Menghapus file fisik lama secara aman dari `public/assets/` menggunakan `File::exists` dan `File::delete` setiap kali aset diganti atau entitas dihapus.

---

## 9. Manajemen Storage, Aset Media & Kebersihan Repositori

* **Standarisasi Penamaan Aset (26 Berkas):** Seluruh berkas gambar di direktori `public/assets/` kini menggunakan huruf kecil tanpa spasi (format *kebab-case*, antara lain `home.jpg`, `home2.jpg`, `logo-krm.jpg`, `biodiversitas-hero.jpg`, `pirolisis-utama.jpg`, `silvo-fishery.jpg`, `solar-cell-hero.jpg`, dan `terangin-hero.jpg`).
* **Sinkronisasi Referensi:** Seluruh pemanggilan aset pada tampilan Blade (`resources/views/`) dan pengisi data awal (`ProgramSeeder` dan `ProgramContentSeeder`) telah diselaraskan dan dipastikan merujuk ke berkas yang tersedia di `public/assets/`.
* **Pembersihan Berkas Sampah & Duplikat:** Berkas tidak terpakai dan controller kosong (`PengajuanCsr.php` kosong, `ProgramContentController.php`, `ActivityController.php`, `ProgramController.php`, arsip `admin.zip`, `program.blade.zip`, tangkapan layar pada root proyek, serta view duplikat `dokumentasi.blade.php`, `dashboard.blade.php`, `welcome.blade.php`, `navigation.blade.php`) telah dihapus.
* **Migrasi Paket ke `pnpm`:** Lockfile `package-lock.json` telah digantikan oleh `pnpm-lock.yaml`, skrip `setup` dan `dev` di `composer.json` sudah menggunakan `pnpm`, dan berkas `.env.example` tersedia utuh untuk proses penyiapan awal.

---

## 10. Pengujian & Verifikasi Sistem

Aplikasi telah dilengkapi pengujian otomatis menggunakan Pest PHP (`tests/Feature/Fase1SecurityTest.php` beserta suite Breeze dan `ProfileTest`) yang memverifikasi:
1. Seluruh rute panel admin menolak akses tamu dan mengarahkan ke `/login`.
2. Akun berstatus `nonaktif` tidak dapat masuk melalui `/login` dan langsung dikeluarkan jika dinonaktifkan saat sesi berjalan.
3. Kolom `last_seen` otomatis terisi saat login pengguna aktif dan tampil di halaman Manajemen Pengguna.
4. Pembaruan profil melalui modal sidebar admin (`admin.profile.update`) berjalan normal tanpa error 404.
5. Formulir publik *Hubungi Kami* dan *Pengajuan CSR* menerapkan pembatasan laju dan mengembalikan status `429 Too Many Requests` jika melebihi 5 pengiriman per menit.
6. Rute usang `program_content` sudah tidak aktif (404).
7. Kompilasi aset *frontend* melalui `pnpm run build` serta validasi `composer.json`/`composer.lock` berjalan sukses tanpa kesalahan.

---

## 11. Status Pelaksanaan Optimasi & Kesiapan Tahap Lanjutan

| Tahap Optimasi | Status | Ringkasan Pencapaian |
| :--- | :--- | :--- |
| **Fase 1 — Pengamanan Akses & Perbaikan Rute** | Selesai | Rute admin terproteksi `auth` + `active`, `throttle` form publik aktif, cek status aktif di login & middleware, modal profil admin & highlight sidebar `admin.csr*` diperbaiki. |
| **Fase 2 — Integritas Data & Keamanan Transaksi** | Selesai | Kolom `mitras` diseragamkan ke `nama_instansi`, ejaan `PERTAMINA` diperbaiki, transaksi DB + anti-IDOR diterapkan di `ProgramAdminController`, cleanup file fisik disinkronkan. |
| **Fase 3 — Optimasi Performa & Clean Code MVC** | Selesai | Method duplikat di `AdminController` dihapus, grafik dashboard diringkas menjadi 1 kueri agregasi, paginasi aktif di semua tabel admin, kueri Blade dipindah ke `PageController`, 4 *Form Request* diekstrak. |
| **Fase 4 — Standarisasi Media, Paket & Migrasi `pnpm`** | Selesai | Seluruh 26 aset `public/assets/` berformat *lowercase* tanpa spasi, `AssetManager` aktif untuk upload baru, berkas sampah & paket tak terpakai dihapus, `pnpm-lock.yaml` aktif dan build sukses. |

Dengan selesainya seluruh Fase 1–4, basis kode berada dalam kondisi bersih, aman, dan siap memasuki implementasi **10 poin revisi mitra** sebagaimana dirinci pada dokumen `03_panduan_teknis_implementasi_revisi_mitra.md` dan `04_rencana_teknis_implementasi_revisi_mitra.md`.
