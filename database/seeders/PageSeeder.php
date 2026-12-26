<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed static pages such as vision/mission and the leader's greeting.
     */
    public function run(): void
    {
        $pages = [
            [
                'key' => Page::KEY_VISION_MISSION,
                'title' => 'Visi dan Misi',
                'content' => implode("\n\n", [
                    'Visi:',
                    'Menjadi pusat unggulan pendidikan seni dan budaya Nusantara yang berdaya cipta global, berakar pada nilai luhur bangsa, dan memberi kontribusi nyata bagi peradaban.',
                    'Misi:',
                    "1. Menyelenggarakan pendidikan seni yang kolaboratif, reflektif, dan adaptif terhadap perkembangan teknologi.\n"
                    ."2. Mengembangkan penelitian dan penciptaan karya yang menjunjung etika budaya serta pelestarian tradisi.\n"
                    ."3. Menyelenggarakan pengabdian masyarakat melalui program seni yang inklusif dan berkelanjutan.\n"
                    ."4. Membangun ekosistem karier kreatif melalui kemitraan dengan galeri, festival, industri, dan komunitas.\n"
                    .'5. Menjadi ruang dialog lintas budaya yang terbuka bagi sivitas akademika dan masyarakat luas.',
                ]),
                'image' => null,
                'leader_name' => null,
                'leader_position' => null,
            ],
            [
                'key' => Page::KEY_GREETING,
                'title' => 'Sambutan Pimpinan',
                'content' => implode("\n\n", [
                    'Selamat datang di portal resmi Institut Seni dan Budaya Nusantara (INSBUD). Sejak berdiri, kami berkomitmen menjaga kekayaan ekspresi budaya Nusantara sekaligus membuka ruang seluas-luasnya bagi inovasi penciptaan lintas medium—mulai dari seni rupa, pertunjukan, musik, hingga sinema dan desain.',
                    'Melalui etalase karya digital dan agenda pameran terbuka ini, kami mengundang masyarakat luas, kurator, dan mitra budaya untuk menyaksikan denyut kreativitas mahasiswa dan dosen kami secara langsung.',
                    'Seni bukan sekadar cermin zaman, melainkan kompas nurani yang menuntun peradaban menuju kepekaan dan kemanusiaan.',
                ]),
                'image' => 'rektor_portrait.jpg',
                'leader_name' => 'Prof. Dr. Hendra Wijaya, M.Sn.',
                'leader_position' => 'Rektor Institut Seni dan Budaya Nusantara',
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['key' => $page['key']],
                $page,
            );
        }
    }
}
