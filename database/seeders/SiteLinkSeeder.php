<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Seed the system information links shown in the footer.
     */
    public function run(): void
    {
        $links = [
            [
                'label' => 'Portal Akademik (SIAKAD)',
                'url' => 'https://siakad.insbud.ac.id',
                'sort_order' => 1,
            ],
            [
                'label' => 'Penerimaan Mahasiswa Baru',
                'url' => 'https://pmb.insbud.ac.id',
                'sort_order' => 2,
            ],
            [
                'label' => 'Perpustakaan Digital',
                'url' => 'https://perpustakaan.insbud.ac.id',
                'sort_order' => 3,
            ],
            [
                'label' => 'Repositori Karya Ilmiah',
                'url' => 'https://repositori.insbud.ac.id',
                'sort_order' => 4,
            ],
            [
                'label' => 'E-Jurnal Seni Nusantara',
                'url' => 'https://jurnal.insbud.ac.id',
                'sort_order' => 5,
            ],
        ];

        foreach ($links as $link) {
            SiteLink::query()->updateOrCreate(
                ['url' => $link['url']],
                $link,
            );
        }
    }
}
