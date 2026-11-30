<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MitraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $mitras = [
            ['nama_perusahaan/instansi' => 'PERTAMΙΝΑ', 'jenis_kontribusi' => 'Perahu Fiber + Mesin', 'jumlah' => '2 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'IKATAN DOKTER INDONESIA', 'jenis_kontribusi' => 'Sepeda Air', 'jumlah' => '1 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'RSUD Dr. SOEWANDI', 'jenis_kontribusi' => 'Gazebo GELUGU', 'jumlah' => '6 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'PT.RUDY JAYA', 'jenis_kontribusi' => 'Sepeda Air', 'jumlah' => '1 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'PERSATUAN DOKTER GIGI INDONESIA', 'jenis_kontribusi' => 'Sepeda Air', 'jumlah' => '1 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'PT.CALVARY ABADI', 'jenis_kontribusi' => 'Sepeda Air', 'jumlah' => '2 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'PT.BANGUN KONTRUKSI PERSADA', 'jenis_kontribusi' => 'Sepeda Air', 'jumlah' => '1 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'PT.MULTI TEKNIK', 'jenis_kontribusi' => 'Sepeda Air', 'jumlah' => '1 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'PT.BUMINDOSAKTI', 'jenis_kontribusi' => 'Sepeda Air', 'jumlah' => '1 Unit', 'tahun' => '2019'],
            ['nama_perusahaan/instansi' => 'IKA PLN REGINAL JATIM', 'jenis_kontribusi' => 'Bibit mangrove', 'jumlah' => '20.000 Pohon', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'IKA PLN REGINAL JATIM', 'jenis_kontribusi' => 'Kipas gantung', 'jumlah' => '8 Unit', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'PERSATUAN PERAWAT NASIONAL INDONESIA', 'jenis_kontribusi' => 'Buggy Seat 6', 'jumlah' => '1 Unit', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'PERSATUAN PERAWAT NASIONAL INDONESIA', 'jenis_kontribusi' => 'Buggy Seat 3', 'jumlah' => '1 Unit', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'PT.SAMPOERNA', 'jenis_kontribusi' => 'ATV', 'jumlah' => '10 Unit', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'PT.SAMPOERNA', 'jenis_kontribusi' => 'Cemara Udang', 'jumlah' => '50 Pohon', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'BUMI BHAKTI FOUNDATION', 'jenis_kontribusi' => 'Sagu Murni', 'jumlah' => '100 Pohon', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'BUMI BHAKTI FOUNDATION', 'jenis_kontribusi' => 'Kontribusi HUT', 'jumlah' => '-', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'DINAS KEHUTANAN PROV JATIM', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Pongamia pinnata', 'jumlah' => '100 Biji', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'DINAS KEHUTANAN PROV JATIM', 'jenis_kontribusi' => 'Cemara Udang', 'jumlah' => '100 Pohon', 'tahun' => '2022'],
            ['nama_perusahaan/instansi' => 'DINAS LINGKUNGAN HIDUP JATIM', 'jenis_kontribusi' => 'Bantuan penanaman MANGROVE', 'jumlah' => '8500 Pohon', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'UNIV MERDEKA SURABAYA', 'jenis_kontribusi' => 'NIB dan Sertifikat HALAL di UKM', 'jumlah' => '-', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'BPDAS SOLO', 'jenis_kontribusi' => 'Kontribusi HUT', 'jumlah' => '-', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'BPDAS SOLO', 'jenis_kontribusi' => 'Kajian Keanekaragaman Hayati', 'jumlah' => 'Dokumen', 'tahun' => '2019-2025'],
            ['nama_perusahaan/instansi' => 'BPDAS SOLO', 'jenis_kontribusi' => 'Papan Intrepretasi', 'jumlah' => '50 Unit', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'UNITED TRACTORS', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Heritiera Littolaris', 'jumlah' => '10 pohon', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'UNITED TRACTORS', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Kandelia Candel', 'jumlah' => '124 Pohon', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'UNITED TRACTORS', 'jenis_kontribusi' => 'Sound System', 'jumlah' => '1 Unit', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'UNITED TRACTORS', 'jenis_kontribusi' => 'Smart TV', 'jumlah' => '1 Unit', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Sepeda Angin', 'jumlah' => '1 Unit', 'tahun' => '2023'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Kontribusi HUT', 'jumlah' => '-', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'WAHANA VISI INDONESIA', 'jenis_kontribusi' => 'Silvo Fishery', 'jumlah' => '1 demplot', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'WAHANA VISI INDONESIA', 'jenis_kontribusi' => 'Pelatihan2', 'jumlah' => '-', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'PT.GRAHA AGUNG GROUP', 'jenis_kontribusi' => 'Sepeda Angin', 'jumlah' => '1 Unit', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'PERSATUAN AHLI FARMASI INDONESIA', 'jenis_kontribusi' => 'Sepeda Listrik', 'jumlah' => '2 Unit', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'PT.ALFAMIDI', 'jenis_kontribusi' => 'Rombong PKL', 'jumlah' => '5 Unit', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Oven Tepung Mangrove', 'jumlah' => '1 Unit', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Bantuan penanaman MANGROVE', 'jumlah' => '-', 'tahun' => '2024'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Ceriops zippeliana Blume', 'jumlah' => '5 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Dolicandrone Canarona', 'jumlah' => '20 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Intsia bijuga (Colebr.) Kuntze', 'jumlah' => '13 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'UPN VETERAN JATIM', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Aegiceras floridum Roem. & Schult.', 'jumlah' => '21 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'YAYASAN KEBUN RAYA INDONESIA', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Scyphiphora hydrophylacea C.F. Gaertn.', 'jumlah' => '3 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'YAYASAN KEBUN RAYA INDONESIA', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Merope angulata (Willd.) Swingle', 'jumlah' => '13 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'YAYASAN KEBUN RAYA INDONESIA', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Ficus sp.', 'jumlah' => '5 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'YAYASAN KEBUN RAYA INDONESIA', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Osbornia octodonta', 'jumlah' => '1 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'YAYASAN KEBUN RAYA INDONESIA', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Aegialitis Annulata', 'jumlah' => '3 Pohon', 'tahun' => '2025'],
            ['nama_perusahaan/instansi' => 'PENGGIAT MANGROVE GRESIK (ABDUL MUHNI)', 'jenis_kontribusi' => 'Penambahan Koleksi Baru Jenis Lumnitzera Littorea', 'jumlah' => '10 Pohon', 'tahun' => '2025'],
        ];

        // Tambahkan default 'AKTIF' dan timestamps untuk setiap data
        $dataToInsert = array_map(function ($item) use ($now) {
            $item['status'] = 'AKTIF';
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
            return $item;
        }, $mitras);

        DB::table('mitras')->insert($dataToInsert);
    }
}