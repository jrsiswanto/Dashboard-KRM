<?php

namespace Database\Seeders;

use App\Models\EducationEvent;
use Illuminate\Database\Seeder;

class EducationEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'judul' => 'Eksplorasi Jalur Kayu',
                'judul_en' => 'Boardwalk Exploration',
                'deskripsi' => 'Menelusuri jalur kayu kawasan mangrove untuk mengenal ekosistem pesisir secara langsung.',
                'deskripsi_en' => 'Explore the mangrove boardwalk trail to learn about the coastal ecosystem firsthand.',
                'tanggal' => '2026-10-24',
                'waktu' => '08:00 – 11:00 WIB',
                'lokasi' => 'Zona Utara',
                'tipe' => 'Tur Sekolah',
                'kuota' => 30,
                'is_active' => true,
            ],
            [
                'judul' => 'Pembibitan Mangrove',
                'judul_en' => 'Mangrove Nursery',
                'deskripsi' => 'Praktik langsung pembibitan dan penanaman mangrove bersama pengelola kawasan.',
                'deskripsi_en' => 'Hands-on mangrove seedling and planting practice with the area management team.',
                'tanggal' => '2026-10-26',
                'waktu' => '13:00 – 15:00 WIB',
                'lokasi' => 'Pusat Konservasi',
                'tipe' => 'Workshop',
                'kuota' => 25,
                'is_active' => true,
            ],
            [
                'judul' => 'Peran Mangrove Cegah Abrasi',
                'judul_en' => 'Mangrove Role in Preventing Abrasion',
                'deskripsi' => 'Webinar edukasi mengenai fungsi mangrove dalam melindungi pantai dari abrasi.',
                'deskripsi_en' => 'Educational webinar on how mangroves protect coastlines from abrasion.',
                'tanggal' => '2026-11-01',
                'waktu' => '19:00 – 20:30 WIB',
                'lokasi' => 'Online via Zoom',
                'tipe' => 'Webinar',
                'kuota' => 100,
                'is_active' => true,
            ],
        ];

        foreach ($events as $event) {
            EducationEvent::create($event);
        }
    }
}
