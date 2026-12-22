# Panduan Pelaksanaan Revisi Mitra (Dashboard-KRM) — Satu Commit per Revisi di Main

> **Status Dokumen:** Panduan pelaksanaan revisi mitra. Disusun ulang dari revisi-mitra.txt dan dokumentasi proyek, tanpa menampilkan kode mentah. Setiap revisi disimpan sebagai satu komit Git langsung di branch `main` — tidak ada cabang baru.

## 1. Alur Git yang Digunakan (tanpa cabang baru)
1. **Edit file-file terkait satu revisi** — hanya file yang relevan dengan revisi itu.
2. **`git add <file-file>`** — tambahkan file yang telah diubah.
3. **`git commit -m "Pesan singkat (misal: Revisi 1: hapus fitur register publik)"`** — buat satu komit Git dengan pesan jelas.
4. **`git push origin main`** — kirim komit ke branch utama (main).
5. Ulangi langkah 1-4 untuk revisi berikutnya. Setiap revisi = satu komit, langsung di main.

### Contoh Pesan Komit (Conventional Commits Ringkas)
- `fix(security): audit dan isolasi rute admin`
- `feat(auth): hapus fitur register publik`
- `feat(rbac): user CRUD, role-based access`
- `feat(mitra): standardisasi skema dan logo mitra`
- `feat(biodiversity): pencarian dan filter spesies`
- `feat(maps): integrasi peta interaktif`
- `feat(reports): manajemen dokumen laporan PDF`
- `feat(education): pendaftaran kegiatan edukasi`
- `feat(shop): e-commerce produk olahan`
- `feat(gallery): galeri foto & video`
- `feat(i18n): multi-bahasa full bilingual`
- `test(qa): database seeder dan pengujian end-to-end`

## 2. Daftar Revisi (dari revisi-mitra.txt)
1. **Hapus fitur register publik** — publik tidak dapat mendaftar akun, hanya super admin.
2. **User CRUD & role-based access** — manajemen user, role, permission, status akun aktif/nonaktif.
3. **Pendaftaran kegiatan edukasi** — jadwal kegiatan, formulir pendaftaran, validasi kuota.
4. **Toko online produk olahan** — katalog produk, keranjang, checkout, integrasi pembayaran.
5. **Pencarian & filter spesies** — pencarian nama, filter kategori (flora/fauna), hasil responsif.
5. **Galeri foto & video** — koleksi foto, video, filter jenis media, embed video.
6. **Peta lokasi** — peta interaktif lokasi Kebun Raya Mangrove Gunung Anyar.
7. **Daftar mitra CSR & pendidikan** — daftar mitra dengan kategori (csr/pendidikan) dan logo.
8. **Versi bahasa Inggris** — seluruh teks UI dan konten tersedia dalam Bahasa Inggris.
9. **Laporan unduhable** — PDF laporan resmi, tombol unduh, statistik unduhan.
10. **Audit keamanan fondasi** — isolasi rute admin, fix upload file, bersihkan dead code.

## 3. Penjelasan Alur & File yang Disentuh (per revisi)
Setiap revisi hanya menyentuh file yang relevan, menjelaskan perubahan teknis secara sederhana tanpa kode.

### Revisi 1: Hapus Fitur Register Publik
- **Apa yang dilakukan:** Menghapus rute `/register` dan form pendaftaran, sehingga publik tidak dapat mendaftar akun.
- **Mengapa:** Untuk mencegah penembakan keamanan (pengguna publik masuk ke modul administrasi).
- **File yang diubah:** `routes/auth.php`, `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php` (hapus), `database/seeders/UserSeeder.php` (hapus).
- **Cara verifikasi:** Coba buka URL `http://127.0.0.1:8000/register` → harus muncul halaman 404.

### Revisi 2: User CRUD & Role-Based Access Control
- **Apa yang dilakukan:** Menambahkan manajemen user (CRUD), role (`super-admin`, `operator-field`), permission granular, dan status akun (`aktif`/`nonaktif`).
- **Mengapa:** Kontrol akses ke panel admin harus terbatas, pengguna nonaktif tidak boleh masuk.
- **File yang diubah:** `composer.json` (tambah `spatie/laravel-permission`), `app/Models/User.php`, `app/Http/Middleware/EnsureUserIsActive.php`, `app/Http/Controllers/UserController.php`, `routes/web.php` (restrukturisasi grup middleware), `resources/views/pages/admin/manajemen.blade.php`.
- **Cara verifikasi:** Login sebagai user nonaktif → harus diarahkan ke login dan muncul error. Login sebagai user dengan role `operator-field` → tidak dapat akses menu User Management.

### Revisi 3: Pendaftaran Kegiatan Edukasi
- **Apa yang dilakukan:** Membuat tabel jadwal kegiatan, formulir pendaftaran publik, dan mekanisme validasi kuota (anti-race condition).
- **Mengapa:** Pengunjung harus dapat mendaftar kegiatan edukasi dengan batasan kuota.
- **File yang diubah:** `database/migrations/create_education_events_table.php`, `database/migrations/create_education_registrations_table.php`, `app/Models/EducationEvent.php`, `app/Models/EducationRegistration.php`, `app/Http/Controllers/EducationController.php`, `resources/views/pages/terangin.blade.php`.
- **Cara verifikasi:** Lakukan pendaftaran lebih dari sisa kuota → sistem menolak dengan pesan jelas. Data pendaftaran muncul di menu Admin Edukasi dengan status "Menunggu".

### Revisi 4: Toko Online Produk Olahan
- **Apa yang dilakukan:** Membuat katalog produk, keranjang belanja, kalkulasi harga, dan integrasi pembayaran Midtrans.
- **Mengapa:** Pengguna dapat membeli produk olahan mangrove secara online dengan proses checkout.
- **File yang diubah:** `database/migrations/create_products_table.php`, `database/migrations/create_orders_table.php`, `database/migrations/create_order_items_table.php`, `app/Models/Product.php`, `app/Models/Order.php`, `app/Models/OrderItem.php`, `app/Http/Controllers/CartController.php`, `app/Http/Controllers/CheckoutController.php`, `routes/web.php`, `resources/views/pages/produk-olahan.blade.php`, `resources/views/pages/cart.blade.php`, `resources/views/pages/checkout.blade.php`, `resources/views/components/navbar.blade.php`.
- **Cara verifikasi:** Tambah produk ke keranjang → badge jumlah item di navbar bertambah. Lakukan checkout → popup Midtrans muncul, lalu simulasi bayar → status order berubah menjadi `paid`.

### Revisi 5: Pencarian & Filter Spesies
- **Apa yang dilakukan:** Menambahkan kolom `kategori` dan `nama_ilmiah` pada tabel `program_contents`, serta fitur pencarian dan filter kategori di halaman `/biodiversitas`.
- **Mengapa:** Pengunjung dapat mencari spesies tertentu dan menyaring hasil berdasarkan kategori.
- **File yang diubah:** `database/migrations/add_category_and_scientific_name_to_program_contents.php`, `app/Models/ProgramContent.php`, `app/Http/Controllers/PageController.php`, `resources/views/pages/biodiversitas.blade.php`, `resources/views/pages/admin/tambahprogram.blade.php`.
- **Cara verifikasi:** Buka `/biodiversitas?kategori=flora` → hanya menampilkan spesies tumbuhan. Ketik nama ilmiah (misal: "Rhizophora") → hasil tersaring.

### Revisi 6: Galeri Foto & Video
- **Apa yang dilakukan:** Membuat tabel `galleries`, fitur upload foto, embed video YouTube, dan filter media (foto/video).
- **Mengapa:** Dokumentasi kegiatan menjadi lebih visual dan interaktif.
- **File yang diubah:** `database/migrations/create_galleries_table.php`, `app/Models/Gallery.php`, `app/Http/Controllers/GalleryController.php`, `routes/web.php`, `resources/views/pages/galeri.blade.php`, `resources/views/pages/admin/galeri.blade.php`, `resources/views/components/navbar.blade.php`.
- **Cara verifikasi:** Unggah foto dan embed video YouTube di admin galeri. Halaman `/galeri` menampilkan filter Foto/Video dan preview media.

### Revisi 6: (continued) Peta Lokasi
- **Apa yang dilakukan:** Menyisipkan peta Google Maps interaktif di halaman `/hubungi-kami`.
- **Mengapa:** Pengunjung dapat melihat lokasi fisik Kebun Raya Mangrove Gunung Anyar.
- **File yang diubah:** `resources/views/pages/hubungi-kami.blade.php`.
- **Cara verifikasi:** Buka halaman `/hubungi-kami` → peta muncul, tombol "Buka Petunjuk Arah" membuka Google Maps.

### Revisi 6: (continued) Laporan Unduhable
- **Apa yang dilakukan:** Membuat tabel `reports`, rute unduh aman, dan statistik download.
- **Mengapa:** Pengguna dapat mengunduh laporan resmi (CSR, karbon trading) secara aman.
- **File yang diubah:** `database/migrations/create_reports_table.php`, `app/Models/Report.php`, `app/Http/Controllers/ReportController.php`, `routes/web.php`, `resources/views/pages/admin/laporan.blade.php`, `resources/views/pages/csr.blade.php`, `resources/views/pages/karbon-trading.blade.php`, `resources/views/pages/home.blade.php`.
- **Cara verifikasi:** Unggah PDF di admin laporan. Klik tombol "Unduh Laporan" di halaman publik → file terunduh dan angka `download_count` di database bertambah +1.

### Revisi 6: (continued) Versi Bahasa Inggris
- **Apa yang dilakukan:** Menyediakan versi bahasa Inggris (ID/EN) untuk seluruh konten UI dan narasi program.
- **Mengapa:** Target audiens internasional (CSR, karbon trading) memerlukan teks bilingual.
- **File yang diubah:** `database/migrations/add_bilingual_columns.php`, `app/Models/Concerns/HasLocalizedAttributes.php`, `app/Models/Program.php`, `app/Models/Product.php`, dll., `app/Http/Middleware/SetLocale.php`, `routes/web.php`, `lang/id/*.php`, `lang/en/*.php`, `resources/views/components/navbar.blade.php`, semua view publik.
- **Cara verifikasi:** Klik tombol "EN" di navbar → seluruh teks berubah ke Bahasa Inggris.

### Revisi 6: (continued) Audit Keamanan Fondasi
- **Apa yang dilakukan:** Mengamankan rute admin, memastikan upload gambar dilakukan dengan benar, dan bersihkan file sampah (dead code).
- **Mengapa:** Rute admin yang terbuka secara publik dapat diakses oleh siapa saja; file sampah menumpuk dan menguras ruang.
- **File yang diubah:** `routes/web.php` (restrukturisasi grup auth), `app/Http/Controllers/ProgramAdminController.php`, `resources/views/layouts/admin.blade.php`, `database/seeders/MitraSeeder.php` (fix typo), hapus file sampah (`program.zip`, `admin.zip`, dll.).
- **Cara verifikasi:** Coba akses `/admin/program` tanpa login → harus diarahkan ke login (302). Ganti gambar program di admin → file lama di `public/assets/` terhapus, file baru tersimpan.

### Revisi 7: Galeri Foto & Video (ulang - sudah ada di Revisi 6)
- Lihat penjelasan di Revisi 6 (di atas).

### Revisi 8: Daftar Mitra CSR & Pendidikan
- **Apa yang dilakukan:** Menambahkan kolom `kategori_mitra` (`csr`/`pendidikan`) dan `logo`, serta menyesuaikan skema.
- **Mengapa:** Halaman publik menyebut "24+ mitra" tetapi tidak ada daftar nama atau logo.
- **File yang diubah:** `database/migrations/upgrade_mitras_table.php`, `app/Models/Mitra.php`, `app/Http/Controllers/MitraController.php`, `resources/views/pages/admin/csr.blade.php`, `resources/views/pages/csr.blade.php`, `resources/views/pages/home.blade.php`.
- **Cara verifikasi:** Tambah mitra baru dengan kategori "pendidikan" dan upload logo di admin → halaman `/csr` menampilkan dua section terpisah (CSR & Pendidikan) dengan grid logo.

### Revisi 9: Versi Bahasa Inggris
- **Apa yang dilakukan:** Menyediakan teks bilingual (ID/EN) untuk seluruh konten UI dan narasi program.
- **Mengapa:** Target audiens internasional memerlukan teks dalam Bahasa Inggris.
- **File yang diubah:** `database/migrations/add_bilingual_columns.php`, `app/Models/Concerns/HasLocalizedAttributes.php`, `app/Models/Program.php`, `app/Models/Product.php`, dll., `app/Http/Middleware/SetLocale.php`, `routes/web.php`, `lang/id/*.php`, `lang/en/*.php`, `resources/views/components/navbar.blade.php`, semua view publik.
- **Cara verifikasi:** Klik tombol "EN" di navbar → menu dan teks berubah ke Bahasa Inggris.

### Revisi 10: Laporan Unduhable
- **Apa yang dilakukan:** Membuat tabel `reports`, rute unduh, dan statistik download.
- **Mengapa:** Pengguna dapat mengunduh laporan resmi (CSR, karbon trading) secara aman.
- **File yang diubah:** `database/migrations/create_reports_table.php`, `app/Models/Report.php`, `app/Http/Controllers/ReportController.php`, `routes/web.php`, `resources/views/pages/admin/laporan.blade.php`, `resources/views/pages/csr.blade.php`, `resources/views/pages/karbon-trading.blade.php`, `resources/views/pages/home.blade.php`.
- **Cara verifikasi:** Unggah PDF di admin laporan. Klik tombol "Unduh Laporan" di halaman publik → file terunduh, angka `download_count` bertambah +1.

## 4. Dependensi & Konfigurasi Baru
- **`spatie/laravel-permission` (^6.0):** Digunakan untuk RBAC (role & permission) pada revisi 2.
- **`midtrans/midtrans-php` (^2.6):** Digunakan untuk gateway pembayaran produk olahan (Midtrans Snap).
- **`.env` konfigurasi Midtrans:**
  ```env
  MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxx
  MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxx
  MIDTRANS_IS_PRODUCTION=false
  MIDTRANS_IS_SANITIZED=true
  MIDTRANS_IS_3DS=true
  ```
- **Middleware `SetLocale` dan `EnsureUserIsActive`** perlu di-register di `bootstrap/app.php`.

## 5. Catatan tentang Repomix-Output.xml
File `repomix-output.xml` adalah representasi lengkap kode repositori dalam satu XML, digunakan untuk analisis AI. **JANGAN di-edit atau di-commit ulang.** Edit langsung file asli di proyek (`docs/05...`, `app/`, `resources/`, dll.), lalu komit per revisi sesuai alur di atas.

## 6. Checklist Pengembang
- Setiap revisi = satu komit Git, pesan jelas (Conventional Commits).
- Jalankan `vendor/bin/pint --dirty` sebelum komit.
- Uji fitur terkait secara manual sebelum melanjutkan ke revisi berikutnya.
- Pastikan perubahan hanya di file yang relevan (single responsibility).
- Jangan membuat branch baru — semua komit langsung di `main`.

> **Catatan Penting:** Gunakan `git add` dan `git commit` secara konsisten. Pastikan semua perubahan sudah diuji sebelum commit. Riwayat komit harus rapi dan mudah diaudit oleh tim mitra.