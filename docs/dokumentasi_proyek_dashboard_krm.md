# Dokumentasi Proyek: Dashboard-KRM

## 1. Gambaran Umum Proyek

**Dashboard-KRM** adalah aplikasi web berbasis **Laravel 12** yang berfungsi sebagai platform informasi publik program lingkungan Kebun Raya Mangrove (KRM) Surabaya sekaligus sistem manajemen internal (panel admin) untuk pengelolaan data program, aktivitas lapangan, kemitraan, pesan kontak, serta pengajuan program *Corporate Social Responsibility* (CSR).

Aplikasi ini menerapkan pola arsitektur **MVC (Model-View-Controller)** dengan pemisahan yang jelas antara antarmuka pengunjung (*frontend* publik) yang bersifat edukatif-interaktif dan panel pengelolaan (*backend* admin) yang berfungsi sebagai *Content Management System* (CMS) dinamis.

---

## 2. Teknologi & Paket Utama

* **Backend Framework:** Laravel `^12.0` (PHP `^8.2`)
* **Autentikasi:** Laravel Breeze `^2.4` (dengan kustomisasi atribut `role`, `status`, dan `last_seen`)
* **Frontend & Styling:** Blade Templating Engine, Tailwind CSS, PostCSS, Vite, dan JavaScript (`public/js/main.js`)
* **Database:** Relational Database (MySQL `dashboard_krm` / SQLite / PostgreSQL via Laravel Migrations & Seeders)
* **Testing & Tooling:** Pest PHP `^4.7`, Laravel Pint `^1.24`, Laravel Pail `^1.2.2`

---

## 3. Panduan Instalasi & Menjalankan Proyek (*Local Setup Guide*)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi **Dashboard-KRM** di lingkungan pengembangan lokal:

### A. Prasyarat Sistem
* PHP $\ge 8.2$ dengan ekstensi standar Laravel (`BCMath`, `Ctype`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PDO`, `Tokenizer`, `XML`)
* Composer $\ge 2.x$
* Node.js & NPM (untuk kompilasi aset Tailwind CSS & Vite)
* Database Server (MySQL / MariaDB)

### B. Langkah Instalasi
1. **Clone Repositori & Masuk ke Direktori Proyek:**
   ```bash
   git clone <url-repositori-anda> dashboard-krm
   cd dashboard-krm
   ```

2. **Instal Dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment (`.env`):**
   Salin berkas `.env.example` menjadi `.env`, lalu hasilkan *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Koneksi Database:**
   Sesuaikan kredensial database pada berkas `.env` (pastikan database `dashboard_krm` sudah dibuat di MySQL):
   ```env
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dashboard_krm
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migrasi Skema & Pengisian Data Awal (*Seeding*):**
   Jalankan perintah berikut untuk membuat seluruh tabel beserta data awal (6 program utama, sub-konten program, 47 data historis mitra CSR 2019–2025, aktivitas lapangan, contoh pesan kontak, pengajuan CSR, dan akun pengguna):
   ```bash
   php artisan migrate --seed
   ```

6. **Menjalankan Server Pengembangan:**
   Buka dua terminal terpisah untuk menjalankan server Laravel dan *bundler* Vite:
   ```bash
   # Terminal 1: Backend Server
   php artisan serve

   # Terminal 2: Frontend Asset Compiler
   npm run dev
   ```
   Akses portal publik di `http://localhost:8000` dan halaman login admin di `http://localhost:8000/login`.

---

## 4. Kredensial Akun Default (Hasil *Seeder*)

Setelah menjalankan `php artisan migrate --seed`, sistem secara otomatis membuat akun uji coba melalui `DatabaseSeeder.php` dan `UserSeeder.php` sebagai berikut:

| Nama Pengguna | Email | Password | Role | Status Akun | Keterangan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Admin KRM** | `admin@krm.com` | `123456` | *(Default Factory)* | Aktif | Akun uji coba login utama dari `DatabaseSeeder`. |
| **Budi Raharjo** | `budi.raharjo@surabaya.go.id` | `password` | `super-admin` | `aktif` | Akses penuh administrator utama. |
| **Siti Aminah** | `siti.aminah@krm.id` | `password` | `operator-field` | `aktif` | Akun operator lapangan aktif. |
| **Dodi Widodo** | `d.widodo@krm.id` | `password` | `operator-field` | `nonaktif` | Contoh akun dengan status nonaktif untuk pengujian manajemen user. |

---

## 5. Fitur Utama Aplikasi

### A. Portal Publik (Halaman Pengguna)
Menyajikan informasi edukatif dan layanan interaksi bagi pengunjung umum:
* **Halaman Utama & Profil:** Beranda (`home.blade.php`), informasi program unggulan (`program.blade.php`), dan komponen UI modular (`hero`, `about-strip`, `statistic-card`, `cta`).
* **Katalog Program Lingkungan & Energi Terbarukan:**
  * **Biodiversitas** (`biodiversitas.blade.php`) — Koleksi spesies mangrove seperti *Rhizophora mucronata*, *Excoecaria agallocha*, dan *Avicennia marina*.
  * **Produk Olahan** (`produk-olahan.blade.php`) — Ragam minuman kesehatan alami, Sirup Mangrove Bogem (*Sonneratia caseolaris*), dan camilan mangrove lokal.
  * **Karbon Trading** (`karbon-trading.blade.php`) — Informasi penyerapan karbon biru (*blue carbon*).
  * **Pirolisis** (`pirolisis.blade.php`) — Konversi limbah biomassa menjadi *biochar*, *bio-oil*, dan *syngas*.
  * **Silvo Fishery** (`silvo-fishery.blade.php`) — Integrasi tambak ramah lingkungan dengan sabuk hijau mangrove.
  * **Solar Cell** (`solar-cell.blade.php`) — Pemanfaatan panel surya untuk operasional kawasan.
  * **Terangin** (`terangin.blade.php`) — Pembangkit listrik tenaga angin pesisir mandiri.
* **Layanan Interaksi Publik:**
  * **Pengajuan CSR (`csr.blade.php`):** Menampilkan rekam jejak kontribusi mitra CSR sejak 2019–2025 serta formulir pengajuan kerja sama CSR baru.
  * **Hubungi Kami (`hubungi-kami.blade.php`):** Formulir pengiriman pesan/pertanyaan pengunjung.

### B. Panel Admin (Back-Office)
Dashboard terpadu untuk pengelolaan operasional dan pembaruan konten:
* **Dashboard Ringkasan (`pages/admin/dashboard.blade.php`):** Menampilkan statistik utama sistem menggunakan komponen terpisah (`stat-card`, `page-header`, `table`).
* **Manajemen Program & Konten (`tambahprogram.blade.php`, `dokumentasi.blade.php`):** Pengelolaan data program utama beserta konten rinciannya secara dinamis.
* **Monitoring Aktivitas (`aktivitas.blade.php`):** Pencatatan dan pelaporan kegiatan lapangan beserta unggahan dokumentasi foto.
* **Manajemen Mitra (`mitras`):** Pendataan institusi atau perusahaan mitra kerja sama CSR resmi.
* **Pengelolaan Pengajuan CSR (`pages/admin/csr.blade.php`):** Peninjauan, penandaan status baca, dan tindak lanjut permohonan CSR yang masuk dari publik.
* **Kotak Masuk Kontak (`pages/admin/contact.blade.php`):** Pengelolaan pesan dari halaman *Hubungi Kami*.
* **Manajemen Pengguna (`manajemen.blade.php`):** Pengaturan akun, peran (`role`), status aktif (`aktif`/`nonaktif`), dan pemantauan aktivitas terakhir (`last_seen`).

---

## 6. Diagram Relasi Entitas Database (*ERD*)

Berikut visualisasi skema database dan relasi antar entitas pada **Dashboard-KRM**:

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "super-admin / operator-field"
        string status "aktif / nonaktif"
        timestamp last_seen
        timestamps created_at_updated_at
    }

    PROGRAMS ||--o{ PROGRAM_CONTENTS : "memiliki banyak sub-konten"
    PROGRAMS {
        bigint id PK
        string nama "Pirolisis, Solar Cell, Biodiversitas, dll."
        string judul
        text deskripsi
        string gambar_utama
        boolean status
        timestamps created_at_updated_at
    }

    PROGRAM_CONTENTS {
        bigint id PK
        bigint program_id FK
        string judul
        text deskripsi
        string gambar
        timestamps created_at_updated_at
    }

    ACTIVITIES {
        bigint id PK
        text deskripsi
        date tanggal
        string gambar
        timestamps created_at_updated_at
    }

    MITRAS {
        bigint id PK
        string nama_perusahaan_instansi
        string jenis_kontribusi
        string jumlah
        string tahun
        string status "AKTIF / NONAKTIF"
        timestamps created_at_updated_at
    }

    PENGAJUAN_CSRS {
        bigint id PK
        string nama
        string perusahaan
        string email
        string kategori "bibit / edukasi / dll."
        text pesan
        string status "BARU / DIBACA"
        timestamps created_at_updated_at
    }

    CONTACTS {
        bigint id PK
        string nama
        string email
        string telepon
        string topik
        text pesan
        string status "baru / dibaca"
        timestamps created_at_updated_at
    }
```

---

## 7. Peta Alur Lengkap Routing (`routes/web.php`)

Seluruh lalu lintas permintaan HTTP pada aplikasi diatur melalui berkas `routes/web.php` dan `routes/auth.php`. Berikut pemetaan lengkap alur eksekusi rute berdasarkan kelompok aksesnya:

### A. Grup Halaman Publik (`PageController`)
Menggunakan `Route::controller(PageController::class)->group(...)` untuk merender seluruh halaman informasi statis maupun dinamis pengunjung:

| Metode | URI | Method Controller | Nama Rute | Keterangan Alur |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `home` | Menampilkan beranda utama beserta ringkasan program, statistik, dan aktivitas terbaru. |
| `GET` | `/program` | `program` | `program` | Menampilkan katalog seluruh program lingkungan yang tersimpan di database. |
| `GET` | `/biodiversitas` | `biodiversitas` | `biodiversitas` | Menampilkan halaman detail program Biodiversitas beserta sub-kontennya. |
| `GET` | `/produk-olahan` | `produkOlahan` | `produk-olahan` | Menampilkan halaman detail program Produk Olahan Mangrove. |
| `GET` | `/csr` | `csr` | `csr` | Menampilkan informasi skema CSR, daftar mitra aktif, dan formulir pengajuan CSR. |
| `GET` | `/karbon-trading` | `karbonTrading` | `karbon-trading` | Menampilkan halaman detail program Karbon Trading. |
| `GET` | `/pirolisis` | `pirolisis` | `pirolisis` | Menampilkan halaman detail program Pirolisis (pengolahan limbah). |
| `GET` | `/solar-cell` | `solarCell` | `solar-cell` | Menampilkan halaman detail program Solar Cell. |
| `GET` | `/silvo-fishery` | `silvoFishery` | `silvo-fishery` | Menampilkan halaman detail program Silvo Fishery. |
| `GET` | `/terangin` | `terangin` | `terangin` | Menampilkan halaman detail program Terangin. |
| `GET` | `/hubungi-kami` | `hubungiKami` | `hubungi-kami` | *(Catatan: Rute ini ditimpa oleh rute di bawahnya pada `ContactController`)*. |

### B. Alur Interaksi Publik (`ContactController` & `MitraController`)
Menangani pengiriman data dari formulir pengunjung ke dalam database:

| Metode | URI | Controller & Method | Nama Rute | Keterangan Alur |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/hubungi-kami` | `ContactController@index` | `hubungi-kami` | Menimpa rute `PageController@hubungiKami` dan menampilkan halaman formulir kontak. |
| `POST` | `/hubungi-kami` | `ContactController@store` | `hubungi-kami.store` | Memvalidasi dan menyimpan pesan masuk pengunjung ke tabel `contacts`. |
| `POST` | `/csr/pengajuan` | `MitraController@submitPengajuan` | `csr.pengajuan.store` | Menerima pengiriman proposal/permohonan CSR publik dan menyimpannya ke tabel `pengajuan_csrs`. |

### C. Alur Terproteksi Autentikasi (`middleware('auth')`)
Rute-rute ini mewajibkan pengguna memiliki sesi login yang valid. Jika belum login, sistem otomatis mengarahkan ke `/login`:

1. **Dashboard Utama:**
   * `GET /admin-dashboard` $\rightarrow$ `AdminController@Dasboard` (`admin.dashboard`)
2. **Manajemen Pengguna (`prefix('admin/manajemen')` $\rightarrow$ `UserController`):**
   * `GET /admin/manajemen` $\rightarrow$ `index` (`manajemen`) : Menampilkan daftar akun pengguna.
   * `POST /admin/manajemen` $\rightarrow$ `store` (`manajemen.store`) : Menambahkan akun admin/operator baru.
   * `PUT /admin/manajemen/{id}` $\rightarrow$ `update` (`manajemen.update`) : Memperbarui data, `role`, atau `status` pengguna.
   * `DELETE /admin/manajemen/{id}` $\rightarrow$ `destroy` (`manajemen.destroy`) : Menghapus akun pengguna.
3. **Manajemen Profil Pribadi (`ProfileController`):**
   * `GET /profile` $\rightarrow$ `edit` (`profile.edit`) : Form ubah profil pengguna yang sedang login.
   * `PATCH /profile` $\rightarrow$ `update` (`profile.update`) : Simpan perubahan nama/email.
   * `DELETE /profile` $\rightarrow$ `destroy` (`profile.destroy`) : Hapus akun pribadi.

### D. Alur Panel Admin (Operasional Konten, Mitra, Aktivitas & Pesan)
Rute-rute administrasi di bawah ini terdaftar di luar blok `middleware('auth')` pada `web.php`:

1. **Manajemen Mitra CSR (`prefix('admin/csr')` $\rightarrow$ `MitraController`):**
   * `GET /admin/csr` $\rightarrow$ `index` (`admin.csr`) : Menampilkan daftar mitra resmi sekaligus daftar pengajuan CSR masuk.
   * `POST /admin/csr` $\rightarrow$ `store` (`admin.csr.store`) : Menambah data mitra CSR baru.
   * `PUT /admin/csr/{id}` $\rightarrow$ `update` (`admin.csr.update`) : Mengubah data mitra CSR.
   * `DELETE /admin/csr/{id}` $\rightarrow$ `destroy` (`admin.csr.destroy`) : Menghapus data mitra CSR.
   * `PUT /admin/csr/pengajuan/{id}/read` $\rightarrow$ `readPengajuan` (`admin.csr.pengajuan.read`) : Menandai pengajuan CSR telah dibaca/ditinjau admin.
   * `DELETE /admin/csr/pengajuan/{id}` $\rightarrow$ `destroyPengajuan` (`admin.csr.pengajuan.destroy`) : Menghapus data pengajuan CSR.
2. **Manajemen Kotak Masuk Pesan (`prefix('admin')` $\rightarrow$ `ContactController`):**
   * `GET /admin/pesan` $\rightarrow$ `adminIndex` (`admin.contact`) : Menampilkan seluruh pesan masuk dari tabel `contacts`.
   * `PATCH /admin/pesan/{contact}/dibaca` $\rightarrow$ `markAsRead` (`admin.contact.read`) : Mengubah status pesan menjadi `dibaca`.
   * `DELETE /admin/pesan/{contact}` $\rightarrow$ `destroy` (`admin.contact.destroy`) : Menghapus pesan dari kotak masuk.
3. **Manajemen Aktivitas Lapangan (`prefix('admin/aktivitas')` $\rightarrow$ `AdminController`):**
   * `GET /admin/aktivitas` $\rightarrow$ `activityIndex` (`activity.index`) : Menampilkan daftar kegiatan dan dokumentasi.
   * `POST /admin/aktivitas` $\rightarrow$ `activityStore` (`activity.store`) : Menyimpan kegiatan baru beserta file gambar dokumentasi.
   * `PUT /admin/aktivitas/{id}` $\rightarrow$ `activityUpdate` (`activity.update`) : Memperbarui detail kegiatan dan mengganti gambar jika diunggah ulang.
   * `DELETE /admin/aktivitas/{id}` $\rightarrow$ `activityDestroy` (`activity.destroy`) : Menghapus kegiatan beserta file fisiknya.
4. **Manajemen Program & Konten Dinamis (`ProgramAdminController` & `ProgramContentController`):**
   * `GET /tambah-program` $\rightarrow$ `ProgramAdminController@index` (`tambah-program`) : Pintasan akses menuju halaman pengelolaan program.
   * `GET /admin/program` $\rightarrow$ `ProgramAdminController@index` (`admin.program`) : Menampilkan antarmuka manajemen program.
   * `GET /admin/program/api/{id}` $\rightarrow$ `ProgramAdminController@getProgramData` : *Endpoint* JSON internal untuk mengambil detail program beserta relasi `ProgramContent` saat admin memilih program untuk diedit.
   * `POST /admin/program/save` $\rightarrow$ `ProgramAdminController@save` (`admin.program.save`) : Logika *upsert* (membuat baru atau memperbarui program dan konten rinciannya sekaligus).
   * `DELETE /admin/program/{id}` $\rightarrow$ `ProgramAdminController@destroy` (`admin.program.destroy`) : Menghapus program dan konten turunannya.
   * `Route::resource('program_content', ProgramContentController::class)` : Menyediakan 7 rute standar RESTful (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) untuk pengelolaan granular sub-konten program.
5. **Autentikasi Laravel Breeze (`require __DIR__.'/auth.php'`):**
   * Mengatur alur registrasi, login (`AuthenticatedSessionController`), lupa kata sandi (`PasswordResetLinkController`), reset kata sandi (`NewPasswordController`), verifikasi email, dan konfirmasi kata sandi.

---

## 8. Bedah Fungsi Tiap Controller & Logika Bisnis

### 1. `PageController` (Penyaji Portal Publik)
* **Fungsi:** Bertindak sebagai *data aggregator* untuk halaman-halaman publik.
* **Logika:** Setiap metode (`home`, `program`, `biodiversitas`, `csr`, dll.) mengambil data yang relevan dari model `Program` (beserta relasi `contents`), `Activity`, dan `Mitra`, lalu mengirimkannya ke tampilan Blade di folder `resources/views/pages/`. Dengan pendekatan ini, konten teks, gambar, dan statistik di halaman publik dapat berubah secara dinamis mengikuti pembaruan dari panel admin tanpa perlu mengubah kode HTML.

### 2. `AdminController` (Dashboard & Manajemen Aktivitas)
* **Fungsi `Dasboard()`:** Melakukan agregasi statistik cepat menggunakan metode Eloquent seperti `count()` dari model `Program`, `Activity`, `Mitra`, `PengajuanCsr`, `Contact`, dan `User` untuk ditampilkan pada komponen `<x-admin.stat-card>` di halaman utama admin.
* **Fungsi CRUD Aktivitas (`activityIndex`, `activityStore`, `activityUpdate`, `activityDestroy`):**
  * **Validasi & Unggah Media:** Memvalidasi input deskripsi, tanggal, dan file gambar (`mimes:jpeg,png,jpg,webp`). File dipindahkan ke folder publik `public/assets` dan nama filenya dicatat di database.
  * **Pembaruan Aman:** Pada `activityUpdate`, jika admin mengunggah gambar baru, logika sistem akan menghapus file gambar lama terlebih dahulu agar tidak terjadi penumpukan file yatim (*orphan files*) di server, baru kemudian menyimpan nama file gambar terbaru.

### 3. `ProgramAdminController` & `ProgramContentController` (CMS Program Dinamis)
* **Fungsi `getProgramData($id)`:** Mengembalikan respons JSON (`response()->json(...)`) berisi data induk `Program` beserta koleksi `ProgramContent` yang berelasi. Digunakan oleh JavaScript di sisi klien untuk mengisi formulir edit secara dinamis tanpa memuat ulang halaman (*seamless editing*).
* **Fungsi `save(Request $request)`:** Menerapkan pola *Create-or-Update* dalam satu alur. Jika `id` program dikirimkan, sistem memperbarui data `Program` yang ada; jika kosong, sistem membuat record `Program` baru. Selanjutnya, blok-blok sub-konten (judul bagian, deskripsi, dan gambar pendukung) disinkronkan ke tabel `program_contents` dengan memindahkan file gambar langsung ke `public_path('assets')`.
* **Fungsi `destroy($id)`:** Menghapus data `Program` beserta seluruh record `ProgramContent` terkait dan file medianya.

### 4. `MitraController` (Pengelolaan Mitra Resmi & Pengajuan CSR Publik)
Controller ini menggabungkan dua alur bisnis yang saling berkaitan dalam satu siklus kemitraan CSR:
* **Alur 1 — Pengajuan Masuk dari Publik (`submitPengajuan`, `readPengajuan`, `destroyPengajuan`):**
  * Pengunjung mengisi form di `/csr` $\rightarrow$ `submitPengajuan` memvalidasi data pemohon (`nama`, `perusahaan`, `email`, `kategori` seperti *bibit* atau *edukasi*, dan `pesan`), lalu menyimpannya ke `pengajuan_csrs` dengan status awal `'BARU'`.
  * Di halaman `/admin/csr`, admin meninjau daftar pengajuan masuk. Ketika ditindaklanjuti, `readPengajuan` mengubah status dari `'BARU'` menjadi `'DIBACA'`.
* **Alur 2 — Manajemen Mitra Resmi (`index`, `store`, `update`, `destroy`):**
  * Jika permohonan CSR disetujui atau ada kerja sama langsung, admin mendaftarkan instansi tersebut ke tabel `mitras` melalui `store` (mencatat `nama_perusahaan/instansi`, `jenis_kontribusi`, `jumlah`, `tahun`, dan status `'AKTIF'`) agar tampil di etalase mitra pada halaman publik.

### 5. `ContactController` (Layanan Pesan & Kotak Masuk)
* **Fungsi Publik (`index`, `store`):** Menampilkan halaman kontak dan menyimpan pesan pengunjung (`nama`, `email`, `telepon`, `topik`, `pesan`) ke tabel `contacts` dengan status awal `'baru'`, diikuti *flash message* konfirmasi kepada pengunjung.
* **Fungsi Admin (`adminIndex`, `markAsRead`, `destroy`):** Mengurutkan pesan terbaru di atas (`latest()`), memungkinkan admin menandai pesan sudah dibaca menggunakan *Route Model Binding* (`Contact $contact`) pada `markAsRead`, serta menghapus pesan spam atau yang sudah selesai ditangani.

### 6. `UserController` & `ProfileController` (Otorisasi & Manajemen Akun)
* **Logika `UserController`:** Mengelola akun staf/admin internal. Saat `store` dijalankan, kata sandi dienkripsi menggunakan `Hash::make()`. Saat `update` dijalankan, kata sandi hanya diperbarui jika kolom password diisi (menggunakan `filled('password')`) agar kata sandi lama tidak tertimpa nilai kosong. Controller ini juga mengatur kolom kustom `role` (`super-admin`, `operator-field`) dan `status` (`aktif`/`nonaktif`).
* **Logika `ProfileController`:** Memungkinkan pengguna yang sedang terautentikasi memperbarui informasi profil miliknya sendiri dan mengatur ulang status verifikasi email jika alamat email diubah.

---

## 9. Manajemen Storage & Aset Media

Aplikasi ini menggunakan pendekatan penyimpanan aset langsung ke direktori publik (`public/assets/`) alih-alih *symlink* `storage/app/public`:

* **Lokasi Penyimpanan:** Seluruh gambar awal (dari *seeder*) maupun gambar yang diunggah melalui panel admin (`ProgramAdminController` dan `AdminController`) disimpan langsung di direktori `public/assets/` menggunakan metode `$file->move(public_path('assets'), $filename)`.
* **Keuntungan Operasional:** File media dapat langsung dipanggil di tampilan Blade menggunakan helper `asset('assets/' . $nama_file)` tanpa memerlukan konfigurasi `php artisan storage:link` tambahan pada server.
* **Catatan Teknis Penghapusan File:** Pada `ProgramAdminController`, pengecekan penghapusan file lama saat ini menggunakan `Storage::disk('public')->exists('assets/...')`, sedangkan penyimpanan barunya menggunakan `public_path('assets')`. Pastikan direktori `public/assets/` memiliki izin tulis (*write permission* `755` atau `775`) saat dideploy ke server produksi Linux.

---

## 10. Arsitektur, Skema Database & Alasan Pemilihan Desain

Struktur basis data dirancang menggunakan relasi rasional yang terpisah berdasarkan siklus hidup dan sifat datanya:

### 1. Tabel `users` (Autentikasi & Hak Akses)
* **Struktur Utama:** `id`, `name`, `email`, `password`, `role`, `status`, `last_seen`, `remember_token`, `timestamps`.
* **Alasan Desain:** Penambahan kolom `role`, `status`, dan `last_seen` (melalui migrasi `add_role_and_status_to_users_table`) memungkinkan pembagian wewenang antar pengelola sistem (`super-admin` vs `operator-field`), pemantauan aktivitas terakhir pengguna, serta fitur penonaktifan akun (`nonaktif`) tanpa menghapus riwayat akun dari sistem.

### 2. Tabel `programs` & `program_contents` (Relasi *One-to-Many* / Master-Detail)
* **Struktur `programs`:** Menyimpan identitas utama program (`nama`, `judul`, `deskripsi`, `gambar_utama`, `status`, `timestamps`).
* **Struktur `program_contents`:** Menyimpan bagian-bagian konten rinci yang memiliki `program_id` (*Foreign Key* ke `programs.id`), `judul`, `deskripsi`, dan `gambar`.
* **Alasan Desain:** Setiap program lingkungan (seperti *Pirolisis*, *Solar Cell*, hingga *Biodiversitas* dan *Produk Olahan*) memiliki jumlah bagian penjelasan, spesies/produk, dan foto pendukung yang berbeda-beda. Memisahkan `program_contents` dari `programs` membuat struktur CMS menjadi sangat fleksibel (1 program dapat memiliki $N$ blok konten) tanpa perlu membuat puluhan kolom statis yang sebagian besar bernilai `NULL` pada satu tabel tunggal.

### 3. Tabel `activities` (Log Kegiatan & Dokumentasi Lapangan)
* **Struktur Utama:** `id`, `deskripsi`, `tanggal`, `gambar`, `timestamps`.
* **Alasan Desain:** Dipisahkan dari `programs` karena `programs` bersifat konseptual/jangka panjang, sedangkan `activities` bersifat kronologis dan transaksional (pencatatan peristiwa lapangan dari waktu ke waktu sebagai bukti transparansi kegiatan).

### 4. Tabel `mitras` vs Tabel `pengajuan_csrs` (Pemisahan Data Terverifikasi & *Inbound Leads*)
* **Struktur `mitras`:** `id`, `nama_perusahaan/instansi`, `jenis_kontribusi`, `jumlah`, `tahun`, `status` (`AKTIF`), `timestamps`.
* **Struktur `pengajuan_csrs`:** `id`, `nama`, `perusahaan`, `email`, `kategori` (`bibit`, `edukasi`, dll.), `pesan`, `status` (`BARU` / `DIBACA`), `timestamps`.
* **Alasan Desain:** Keduanya sengaja dipisahkan ke dalam dua tabel berbeda karena memiliki tingkat validitas dan fungsi tampilan yang bertolak belakang. Data pada `pengajuan_csrs` berasal dari input publik yang belum terverifikasi dan bersifat privat untuk ditinjau admin; sedangkan data pada `mitras` adalah data rekam jejak kontribusi resmi terkurasi (tercatat 47 entri kontribusi historis 2019–2025) yang layak ditampilkan secara terbuka kepada publik.

### 5. Tabel `contacts` (Kotak Masuk Layanan Informasi)
* **Struktur Utama:** `id`, `nama`, `email`, `telepon`, `topik`, `pesan`, `status` (`baru` / `dibaca`), `timestamps`.
* **Alasan Desain:** Menampung komunikasi dua arah umum dari pengunjung (seperti pertanyaan kunjungan edukasi) di luar konteks pengajuan CSR formal, dilengkapi penanda status baca untuk memudahkan pelacakan respons admin.

### 6. Tabel Infrastruktur Bawaan Laravel (`sessions`, `cache`, `jobs`, `password_reset_tokens`)
* **Alasan Desain:** Sesuai konfigurasi `.env.example` (`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`), seluruh sesi login pengguna, *cache* aplikasi, dan antrean pekerjaan dikelola secara persisten di dalam database tanpa memerlukan layanan tambahan seperti Redis pada tahap awal deployment.

---

## 11. Riwayat Pengembangan (Git Timeline)

1. **Inisialisasi Proyek (`9e4c033`):** Setup awal kerangka kerja Laravel.
2. **Antarmuka Publik (`ad473ad`):** Pembuatan halaman publik program-program lingkungan, komponen tampilan, serta aset gambar dan styling awal.
3. **Autentikasi & Kerangka Admin (`c7386a0` & `1b48f8e`):** Instalasi Laravel Breeze, konfigurasi Tailwind CSS/Vite, dan kerangka dasar layout admin.
4. **Implementasi CRUD & Panel Admin (`4d3de7a`):** Pembuatan migrasi database, model, seeder, controller, dan halaman admin untuk manajemen program, aktivitas, mitra, serta pengguna.
5. **Fitur Interaksi Publik & Revisi (`bca7ffa`):** Penambahan modul `Contact` dan `PengajuanCsr` beserta integrasinya di sisi publik dan admin.
6. **Modularisasi Komponen Admin (`032ebe7`):** Pemecahan elemen UI admin menjadi komponen Blade yang dapat digunakan ulang (`page-header`, `stat-card`, `table`) serta pembaruan modul mitra dan dashboard.

---

## 12. Catatan Audit Teknis & Rekomendasi Pemeliharaan

Berdasarkan peninjauan kode `routes/web.php`, *seeders*, dan *controllers*, berikut rekomendasi peningkatan keamanan dan kebersihan kode (*code hygiene*) sebelum naik ke server produksi:

1. **Pengamanan Rute Admin (`middleware('auth')`):**
   * Pada `routes/web.php`, grup rute `/admin/csr`, `/admin/pesan`, `/admin/aktivitas`, `/admin/program`, `/tambah-program`, dan `program_content` saat ini berada di luar blok `Route::middleware('auth')->group(...)`. Pindahkan seluruh rute administrasi tersebut ke dalam grup `middleware('auth')` agar tidak dapat diakses langsung melalui URL tanpa login.
2. **Penghapusan Duplikasi Rute `/hubungi-kami`:**
   * Rute `GET /hubungi-kami` didefinisikan dua kali: pertama di dalam grup `PageController` dan kedua pada `ContactController@index`. Hapus definisi pada `PageController` agar definisi rute tetap tunggal dan bersih.
3. **Sinkronisasi Penghapusan File Gambar pada `ProgramAdminController`:**
   * Pada baris 50–55 `ProgramAdminController.php`, penyimpanan gambar menggunakan `$file->move(public_path('assets'), $filename)`, namun pengecekan hapus file lama menggunakan `Storage::disk('public')->exists('assets/...')`. Sesuaikan penghapusan menggunakan `File::delete(public_path('assets/' . $program->gambar_utama))` agar file lama benar-benar terhapus saat gambar diperbarui.
4. **Perbaikan Encoding Karakter pada `MitraSeeder.php`:**
   * Pada baris pertama data `MitraSeeder.php`, terdapat karakter *mojibake* `'PERTAMÎ™ÎÎ‘'`. Perbaiki menjadi `'PERTAMINA'` agar tampilan nama mitra bersih saat di-*seed*.
5. **Pembersihan Arsip & Standarisasi Penamaan:**
   * Hapus berkas arsip `resources/views/pages/program.blade.zip` dan `resources/views/pages/admin.zip`.
   * Hapus atau ubah nama berkas kosong `app/Http/Controllers/PengajuanCsr.php` menjadi `PengajuanCsrController.php`.
   * Ubah nama berkas gambar di `public/assets/` yang mengandung spasi dan huruf kapital (contoh: `Biodiversitas Hero.jpg`) menjadi huruf kecil tanpa spasi (`biodiversitas-hero.jpg`) untuk mencegah masalah *case-sensitivity* pada server produksi Linux.