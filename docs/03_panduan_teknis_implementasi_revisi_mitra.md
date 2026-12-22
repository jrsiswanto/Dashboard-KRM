# Panduan Rencana & Analisis Perubahan Revisi Mitra (Dashboard-KRM)

Dokumen ini menjelaskan secara terperinci konsep perubahan, alur sistem baru, struktur data yang dibutuhkan, serta daftar berkas proyek yang perlu dimodifikasi atau ditambahkan untuk menyelesaikan **10 poin revisi** dari mitra tanpa langsung masuk ke penulisan kode.

---

## 1. Penghapusan Fitur Registrasi Publik

### Tujuan & Masalah Saat Ini
Saat ini rute pendaftaran akun baru masih terbuka untuk publik melalui Laravel Breeze. Hal ini berisiko karena siapa pun dapat membuat akun sendiri, masuk ke sistem, dan mengubah konten CMS di panel admin.

### Alur Baru yang Diharapkan
Pintu pendaftaran mandiri ditutup sepenuhnya. Pembuatan akun baru hanya bisa dilakukan secara terpusat dari dalam panel admin oleh pengelola yang berwenang.

### Apa Saja yang Diganti / Ditambah
* **Routing (`routes/auth.php`):** Menonaktifkan atau menghapus rute pendaftaran publik (`GET` dan `POST` untuk halaman register) sehingga URL `/register` tidak lagi dapat diakses (akan menghasilkan halaman *404 Not Found*).
* **Antarmuka Autentikasi (`resources/views/auth/login.blade.php`):** Menghapus tautan atau tombol ajakan *"Belum punya akun? Daftar"* pada halaman login.
* **Navigasi Publik (`resources/views/components/navbar.blade.php`):** Memastikan tidak ada tautan menuju halaman registrasi di menu navigasi utama.

---

## 2. Manajemen Pengguna (User CRUD) & Pembatasan Hak Akses (Role-Based Access Control)

### Tujuan & Masalah Saat Ini
Pada `routes/web.php` saat ini, beberapa grup rute admin (seperti manajemen program, aktivitas, CSR, dan pesan) belum terbungkus perlindungan login (`middleware auth`), serta belum ada pembatasan antara hak akses `super-admin` dan `operator-field`.

### Alur Baru yang Diharapkan
1. Seluruh halaman di bawah panel admin wajib melewati proses login dan pengecekan status akun (`aktif` atau `nonaktif`). Akun berstatus `nonaktif` otomatis ditolak saat mencoba masuk.
2. Hak akses dibagi berdasarkan peran (`role`):
   * **`super-admin`:** Memiliki akses penuh ke seluruh fitur sistem, termasuk **Manajemen Pengguna (CRUD User)**, pengelolaan mitra & pengajuan CSR, kotak masuk pesan, laporan, program, hingga aktivitas.
   * **`operator-field`:** Hanya dapat mengakses dashboard ringkasan, pengelolaan program/konten, aktivitas lapangan, galeri, pendaftaran edukasi, dan pesanan produk. Tidak dapat melihat atau mengubah data pengguna, CSR, maupun pesan kontak.

### Apa Saja yang Diganti / Ditambah
* **Middleware Baru (`app/Http/Middleware/`):** Menambahkan lapisan filter baru (*Role Middleware*) untuk memeriksa peran pengguna dan status keaktifannya sebelum memuat halaman admin, lalu mendaftarkannya pada konfigurasi aplikasi (`bootstrap/app.php`).
* **Routing (`routes/web.php`):** Memindahkan seluruh rute admin yang masih terbuka ke dalam grup perlindungan login, lalu mengelompokkan rute manajemen user (`UserController`), CSR, pesan, dan laporan ke dalam sub-grup khusus `super-admin`.
* **Controller (`UserController.php`):** Memastikan validasi hak akses di sisi server agar hanya `super-admin` yang dapat menambah, mengubah peran, menonaktifkan, atau menghapus akun pengguna lain.
* **Tampilan Sidebar Admin (`resources/views/layouts/admin.blade.php`):** Menyembunyikan menu *Manajemen Pengguna*, *CSR*, dan *Kotak Masuk Pesan* secara visual apabila pengguna yang login memiliki peran `operator-field`.

---

## 3. Pendaftaran Kegiatan Edukasi

### Tujuan & Masalah Saat Ini
Jadwal atau informasi kegiatan edukasi saat ini hanya bersifat informatif (satu arah). Pengunjung sekolah, instansi, atau umum tidak memiliki tombol untuk langsung mendaftarkan rombongannya.

### Alur Baru yang Diharapkan
1. Pada setiap jadwal atau kartu kegiatan edukasi di halaman publik, tersedia tombol **"Daftar Kegiatan"**.
2. Saat diklik, muncul formulir pendaftaran (nama penanggung jawab, asal sekolah/instansi, nomor WhatsApp/email, jumlah peserta, dan tanggal rencana kunjungan).
3. Data pendaftaran masuk ke panel admin dengan status `Menunggu Konfirmasi`. Admin dapat meninjau, menyetujui, atau menolak pendaftaran tersebut.

### Apa Saja yang Diganti / Ditambah
* **Database & Model Baru:** Membuat tabel baru `edukasi_registrations` beserta model dan migrasinya untuk menyimpan identitas pendaftar, jumlah peserta, tanggal kunjungan, dan status persetujuan.
* **Routing (`routes/web.php`):** Menambahkan rute publik untuk mengirim formulir pendaftaran serta rute admin untuk melihat dan memperbarui status pendaftaran peserta.
* **Controller (`PageController` & `AdminController` atau Controller khusus Edukasi):** Menambahkan logika penyimpanan data pendaftaran dari publik dan pengelolaan daftar peserta di halaman admin.
* **Tampilan Publik & Admin:** Menambahkan tombol aksi dan modal formulir pendaftaran di halaman kegiatan publik, serta menambahkan halaman/tab baru di panel admin untuk memantau daftar peserta yang mendaftar.

---

## 4. Toko Online Produk Olahan (Keranjang Belanja & Checkout)

### Tujuan & Masalah Saat Ini
Pada halaman `/produk-olahan`, tombol **"Beli Sekarang"** hanya mengarahkan pengunjung ke formulir kontak umum. Pengunjung belum bisa melihat harga satuan, memilih jumlah pembelian, mengumpulkan beberapa produk dalam keranjang, maupun melakukan *checkout*.

### Alur Baru yang Diharapkan
1. Setiap item produk olahan menampilkan harga satuan dan status ketersediaan stok.
2. Pengunjung dapat menentukan jumlah pembelian dan menekan tombol **"Tambah ke Keranjang"** tanpa perlu membuat akun terlebih dahulu (menggunakan penyimpanan sesi browser).
3. Pengunjung dapat membuka halaman/panel **Keranjang Belanja** untuk mengubah jumlah item, menghapus item, melihat total biaya otomatis, lalu melanjutkan ke proses **Checkout** (mengisi nama pembeli, nomor WhatsApp aktif, dan alamat pengiriman).
4. Sistem menghasilkan kode pesanan unik dan menyimpan rincian transaksi ke database agar dapat dipantau dan diproses oleh admin.

### Apa Saja yang Diganti / Ditambah
* **Database & Model:**
  * Memperbarui tabel `program_contents` (atau membuat tabel terpisah `products`) dengan menambahkan kolom `harga` dan `stok`.
  * Membuat dua tabel baru: `orders` (menyimpan data pembeli, kode pesanan, total nominal, dan status pesanan) serta `order_items` (menyimpan rincian produk dan jumlah yang dibeli pada setiap pesanan).
* **Controller Baru (`CartController` / `OrderController`):** Menangani logika sesi keranjang belanja (tambah, ubah kuantitas, hapus item), kalkulasi total harga, penyimpanan pesanan saat *checkout*, serta manajemen status pesanan di sisi admin.
* **Routing (`routes/web.php`):** Menambahkan rute untuk interaksi keranjang belanja, proses *checkout*, halaman ringkasan pesanan sukses, dan daftar pesanan masuk di panel admin.
* **Tampilan (`produk-olahan.blade.php`, komponen Navbar, & Admin):** Memperbarui kartu produk dengan informasi harga dan tombol keranjang, menambahkan ikon indikator jumlah keranjang pada navbar, membuat halaman keranjang & *checkout*, serta menambah menu manajemen pesanan di panel admin.

---

## 5. Pencarian dan Filter Spesies (Biodiversitas)

### Tujuan & Masalah Saat Ini
Halaman `/biodiversitas` menampilkan seluruh daftar spesies secara berurutan tanpa alat bantu pencarian. Jika koleksi flora dan fauna bertambah banyak, pengunjung akan kesulitan mencari spesies tertentu.

### Alur Baru yang Diharapkan
Pengunjung dapat mengetikkan nama lokal atau nama ilmiah spesies pada kotak pencarian (*search bar*) dan/atau memilih filter kategori (misalnya: *Semua*, *Flora Mangrove*, *Fauna Pesisir*) untuk menyaring tampilan secara instan.

### Apa Saja yang Diganti / Ditambah
* **Database (`program_contents`):** Menambahkan kolom `kategori` pada tabel `program_contents` untuk membedakan kelompok spesies (misalnya flora vs fauna).
* **Controller (`PageController@biodiversitas` & `ProgramAdminController`):** Memodifikasi pengambilan data agar menerima parameter pencarian teks dan filter kategori dari URL, serta menambahkan input pilihan kategori saat admin menambah/mengedit konten biodiversitas.
* **Tampilan (`resources/views/pages/biodiversitas.blade.php` & Admin):** Menambahkan komponen kotak pencarian dan tombol filter kategori di bagian atas katalog spesies.

---

## 6. Galeri Foto dan Video Kegiatan

### Tujuan & Masalah Saat Ini
Dokumentasi kegiatan saat ini hanya terikat pada daftar log aktivitas singkat di database tanpa halaman galeri terdedikasi yang mampu menampung kumpulan foto resolusi penuh maupun tautan video dokumentasi kegiatan kawasan.

### Alur Baru yang Diharapkan
1. Tersedia halaman atau bagian **Galeri** khusus di portal publik yang menampilkan dokumentasi visual kegiatan dalam bentuk grid rapi.
2. Pengunjung dapat memfilter tampilan berdasarkan jenis media (**Foto** atau **Video**) dan kategori kegiatan, serta dapat memperbesar foto (*lightbox*) atau memutar video langsung di halaman tersebut.
3. Admin dapat mengunggah foto baru atau menempelkan tautan video (seperti YouTube) melalui panel admin.

### Apa Saja yang Diganti / Ditambah
* **Database & Model Baru:** Membuat tabel `galleries` yang menyimpan judul dokumentasi, tipe media (`foto` atau `video`), lokasi file foto atau URL video, kategori kegiatan, dan tanggal.
* **Routing & Controller:** Menambahkan rute publik galeri dan rute CRUD galeri di panel admin beserta logika unggah/hapus file gambar ke folder `public/assets/galeri/`.
* **Tampilan Publik & Admin:** Membuat halaman/seksi tampilan galeri interaktif lengkap dengan filter media dan pratinjau modal, serta menambahkan menu pengelolaan galeri di panel admin.

---

## 7. Peta Lokasi Interaktif pada Halaman Kontak

### Tujuan & Masalah Saat Ini
Halaman `/hubungi-kami` saat ini hanya mencantumkan alamat lokasi dalam bentuk teks biasa sehingga pengunjung harus membuka aplikasi peta secara manual untuk mengetahui titik koordinat dan rute menuju Kebun Raya Mangrove Surabaya.

### Alur Baru yang Diharapkan
Halaman kontak menampilkan peta interaktif tertanam (*embedded map*) yang langsung menunjuk titik lokasi resmi Kebun Raya Mangrove Surabaya, lengkap dengan fitur perbesar/perkecil dan tombol petunjuk arah (*Directions*).

### Apa Saja yang Diganti / Ditambah
* **Tampilan Publik (`resources/views/pages/hubungi-kami.blade.php`):** Menambahkan wadah tata letak responsif (*responsive container*) yang memuat komponen peta interaktif Google Maps di bawah atau di samping kartu informasi alamat dan jam operasional. *(Perubahan ini murni pada lapisan tampilan dan tidak memerlukan perubahan tabel database).*

---

## 8. Daftar Mitra CSR dan Mitra Pendidikan (Beserta Nama & Logo)

### Tujuan & Masalah Saat Ini
Halaman publik menyebutkan angka *"24+ Mitra"*, namun belum menampilkan jajaran logo instansi maupun pengelompokan yang jelas antara mitra perusahaan (CSR) dan mitra akademik/riset (Pendidikan), meskipun tabel `mitras` di database sebenarnya sudah menyimpan 47 data historis.

### Alur Baru yang Diharapkan
1. Setiap data mitra di database dapat dilengkapi dengan unggahan file **logo instansi** dan **kategori kemitraan** (`Mitra CSR` atau `Mitra Pendidikan`).
2. Halaman `/csr` dan beranda menampilkan etalase visual (*logo grid*) yang terpisah rapi antara Mitra CSR (perusahaan/BUMN) dan Mitra Pendidikan (universitas/lembaga penelitian), disertai daftar kontribusi mereka.

### Apa Saja yang Diganti / Ditambah
* **Database (`mitras`):** Menambahkan dua kolom baru pada tabel `mitras`, yaitu `logo` (untuk menyimpan nama file gambar logo) dan `kategori_mitra` (untuk membedakan `CSR` dan `Pendidikan`).
* **Controller (`MitraController` & `PageController`):** Memperbarui proses simpan dan ubah data mitra agar mendukung unggah file logo ke folder `public/assets/mitra/`, serta mengelompokkan data mitra berdasarkan kategorinya saat dikirim ke halaman publik.
* **Tampilan Admin & Publik (`pages/admin/csr.blade.php`, `pages/csr.blade.php`, `pages/home.blade.php`):** Menambahkan kolom unggah logo dan pilihan kategori pada form admin, serta merancang tampilan *grid* logo mitra pada halaman publik.

---

## 9. Versi Bahasa Inggris (Multi-bahasa ID / EN)

### Tujuan & Masalah Saat Ini
Seluruh teks antarmuka dan konten saat ini hanya tersedia dalam Bahasa Indonesia. Karena program **CSR** dan **Karbon Trading** menargetkan perusahaan multinasional dan lembaga internasional, diperlukan dukungan Bahasa Inggris.

### Alur Baru yang Diharapkan
1. Pada bagian atas navigasi (Navbar) tersedia tombol pengalih bahasa (**ID | EN**).
2. Saat pengunjung memilih **EN**, sistem menyimpan preferensi bahasa ke dalam sesi dan secara otomatis mengubah seluruh label menu, tombol, judul bagian, serta narasi utama ke dalam Bahasa Inggris.

### Apa Saja yang Diganti / Ditambah
* **Kamus Bahasa Laravel (`lang/id/` & `lang/en/`):** Membuat berkas kamus terjemahan terstruktur untuk seluruh teks statis antarmuka (menu navigasi, tombol aksi, label formulir, dan *footer*).
* **Middleware & Routing (`SetLocale` & `routes/web.php`):** Membuat *middleware* untuk mendeteksi pilihan bahasa dari sesi pengguna dan menambahkan rute khusus untuk pergantian bahasa (`/lang/{locale}`).
* **Database Konten Dinamis (Opsional/Disarankan):** Menambahkan kolom terjemahan bahasa Inggris (`judul_en`, `deskripsi_en`) pada tabel `programs` dan `program_contents` agar narasi program utama juga ikut berubah saat bahasa dialihkan ke Inggris.
* **Tampilan Blade (`navbar.blade.php` & seluruh halaman publik):** Mengganti teks statis yang tertulis langsung (*hardcoded*) menjadi pemanggilan kunci kamus bahasa serta memasang tombol sakelar bahasa di navbar.

---

## 10. Laporan yang Dapat Diunduh (PDF Downloadable Reports)

### Tujuan & Masalah Saat Ini
Tombol **"Unduh Laporan"** sudah terpasang di beberapa halaman publik (seperti halaman CSR dan Karbon Trading), tetapi belum terhubung ke berkas dokumen apa pun (tautan masih kosong).

### Alur Baru yang Diharapkan
1. Admin memiliki menu khusus untuk mengunggah dokumen laporan resmi dalam format **PDF** (misalnya Laporan Keberlanjutan Tahunan, Laporan Serapan Karbon, atau Laporan Realisasi CSR) beserta judul, kategori, dan tahun terbitnya.
2. Ketika pengunjung menekan tombol **"Unduh Laporan"** di halaman publik, browser langsung mengunduh berkas PDF resmi yang sesuai dengan kategori halaman tersebut, dan sistem mencatat jumlah total unduhan sebagai statistik.

### Apa Saja yang Diganti / Ditambah
* **Database & Model Baru:** Membuat tabel `reports` untuk menyimpan judul laporan, kategori penempatan (`csr`, `karbon-trading`, `tahunan`), tahun laporan, nama file PDF di direktori `public/assets/laporan/`, serta penghitung jumlah unduhan (`jumlah_unduhan`).
* **Controller Baru (`ReportController`):** Menangani unggah/hapus file PDF di panel admin serta menangani permintaan unduh file secara aman di sisi publik.
* **Routing (`routes/web.php`):** Menambahkan rute publik pengunduhan laporan dan rute CRUD laporan di panel admin (khusus `super-admin`).
* **Tampilan Publik & Admin:** Menghubungkan seluruh tombol **"Unduh Laporan"** pada halaman publik (`csr.blade.php`, `karbon-trading.blade.php`, `home.blade.php`) ke rute unduhan dinamis yang terhubung dengan database, serta menambahkan antarmuka unggah laporan di panel admin.

---

## Ringkasan Peta Dampak Perubahan pada Proyek

| Komponen Proyek | Rincian Perubahan Utama |
| :--- | :--- |
| **Tabel Database Baru (5 Tabel)** | `edukasi_registrations`, `orders`, `order_items`, `galleries`, `reports` |
| **Tabel Database Dimodifikasi (3 Tabel)** | `program_contents` (+harga, +stok, +kategori), `mitras` (+logo, +kategori_mitra), `programs` (+kolom terjemahan EN) |
| **Middleware Baru (2 File)** | `RoleMiddleware` (pembatasan hak akses admin) & `SetLocale` (pengaturan multi-bahasa ID/EN) |
| **Controller Baru / Diperbarui** | Penambahan `CartController` & `ReportController`; pembaruan pada `UserController`, `PageController`, `MitraController`, `AdminController`, dan `ProgramAdminController` |
| **Direktori Aset Baru** | `public/assets/galeri/`, `public/assets/mitra/`, `public/assets/laporan/` |