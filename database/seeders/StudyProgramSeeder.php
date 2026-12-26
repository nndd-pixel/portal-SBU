<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Seed the sample study programs.
     */
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Seni Rupa Murni',
                'slug' => 'seni-rupa-murni',
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Mendalami lukisan, patung, grafis, keramik, dan seni instalasi dengan pendekatan material, konsep, serta kurasi pameran.',
                'image' => null,
            ],
            [
                'name' => 'Seni Tari Nusantara',
                'slug' => 'seni-tari-nusantara',
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Menggali gerak tradisi Nusantara, komposisi tari, dramaturgi, dan produksi pertunjukan panggung kontemporer.',
                'image' => null,
            ],
            [
                'name' => 'Seni Musik',
                'slug' => 'seni-musik',
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Mengembangkan kemampuan komposisi, aransemen, pertunjukan, dan teknologi rekaman untuk karier musik yang berkelanjutan.',
                'image' => null,
            ],
            [
                'name' => 'Film dan Televisi',
                'slug' => 'film-dan-televisi',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Memproduksi film fiksi, dokumenter, dan karya layar lain melalui pembelajaran penulisan, penyutradaraan, sinematografi, dan pascaproduksi.',
                'image' => null,
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'slug' => 'desain-komunikasi-visual',
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Menggabungkan tipografi, ilustrasi, fotografi, desain identitas, dan media digital untuk menjawab persoalan komunikasi masa kini.',
                'image' => null,
            ],
            [
                'name' => 'Seni Karawitan',
                'slug' => 'seni-karawitan',
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Merawat gamelan dan tradisi vokal Nusantara sambil membuka ruang eksperimen komposisi, garap, dan kolaborasi lintas disiplin.',
                'image' => null,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                $program,
            );
        }
    }
}
