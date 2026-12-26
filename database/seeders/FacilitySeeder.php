<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Seed the sample campus facilities.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Galeri Utama',
                'description' => 'Ruang pamer seluas 600 m² dengan pencahayaan museum untuk pameran tunggal, biennale, dan proyek kuratorial mahasiswa.',
                'image' => 'fasilitas_1.jpg',
            ],
            [
                'name' => 'Studio Seni Rupa',
                'description' => 'Studio lukis, patung, keramik, dan grafis yang buka hingga malam dengan peralatan kerja profesional.',
                'image' => 'fasilitas_2.jpg',
            ],
            [
                'name' => 'Teater Arena',
                'description' => 'Panggung pertunjukan berkapasitas 450 penonton dengan tata cahaya, tata suara, dan ruang kendali produksi.',
                'image' => 'fasilitas_3.jpg',
            ],
            [
                'name' => 'Laboratorium Musik',
                'description' => 'Ruang latihan gamelan, kuartet, dan rekaman audio dengan koleksi instrumen Nusantara serta perangkat digital.',
                'image' => 'fasilitas_4.jpg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }
    }
}
