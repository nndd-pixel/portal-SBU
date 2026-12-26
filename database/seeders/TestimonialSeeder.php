<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed sample testimonials from students and alumni.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Nadia Paramita',
                'status' => 'Alumni Seni Rupa 2021',
                'content' => 'Kebebasan berkarya di studio dan bimbingan kuratorial dosen membentuk karakter artistik saya hingga menembus pameran internasional.',
                'photo' => 'testimoni_1.jpg',
            ],
            [
                'name' => 'Bagas Prasetyo',
                'status' => 'Mahasiswa DKV Semester 6',
                'content' => 'Kolaborasi lintas prodi antara DKV, Film, dan Karawitan membuat setiap proyek tugas akhir terasa hidup dan relevan dengan industri kreatif.',
                'photo' => 'testimoni_2.jpg',
            ],
            [
                'name' => 'Ratna Dewi',
                'status' => 'Alumni Seni Tari 2019',
                'content' => 'Di INSBUD, tradisi tari Nusantara tidak hanya dipelajari sebagai hafalan gerak, tetapi digali maknanya untuk panggung masa kini.',
                'photo' => 'testimoni_3.jpg',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial,
            );
        }
    }
}
