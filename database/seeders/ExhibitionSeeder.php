<?php

namespace Database\Seeders;

use App\Models\Artwork;
use App\Models\Exhibition;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class ExhibitionSeeder extends Seeder
{
    /**
     * Seed the sample exhibitions with dates relative to today so all
     * agenda statuses (berlangsung, akan datang, selesai) are represented.
     */
    public function run(): void
    {
        $today = CarbonImmutable::today();

        $exhibitions = [
            [
                'title' => 'Biennale Seni Rupa Nusantara 2026',
                'slug' => 'biennale-seni-rupa-nusantara-2026',
                'description' => [
                    'Pameran dua tahunan yang mempertemukan karya mahasiswa, dosen, dan perupa tamu dari berbagai daerah. Tahun ini mengangkat tema "Arsip Hidup" dan menempati seluruh ruang Galeri Utama INSBUD.',
                    'Pengunjung dapat mengikuti tur kuratorial terjadwal, lokakarya keluarga, serta diskusi terbuka bersama seniman dan kurator setiap akhir pekan.',
                ],
                'start_offset' => -14,
                'end_offset' => 23,
                'location' => 'Galeri Utama INSBUD',
                'poster' => 'pameran_1.jpg',
                'artwork_slugs' => [
                    'senja-di-lembah-baliem',
                    'penjaga-angin',
                    'harmoni-parang',
                    'akar-langit',
                    'fajar-di-pesisir-selatan',
                ],
            ],
            [
                'title' => 'Arsip Batu & Cahaya: Fotografi Arsitektur',
                'slug' => 'arsip-batu-cahaya-fotografi-arsitektur',
                'description' => [
                    'Pameran fotografi arsitektur yang mendokumentasikan candi, masjid tua, dan rumah adat Nusantara melalui permainan cahaya alami. Karya-karya dalam pameran ini dihasilkan dari riset lapangan mahasiswa dan dosen.',
                    'Pameran berlangsung di Ruang Pamer Timur dengan katalog digital yang dapat diakses melalui portal ini.',
                ],
                'start_offset' => -8,
                'end_offset' => 10,
                'location' => 'Ruang Pamer Timur',
                'poster' => 'pameran_4.jpg',
                'artwork_slugs' => [
                    'jejak-tenun',
                    'kabut-pagi-danau',
                ],
            ],
            [
                'title' => 'Simfoni & Gerak: Malam Tari Kontemporer',
                'slug' => 'simfoni-gerak-malam-tari-kontemporer',
                'description' => [
                    'Kolaborasi mahasiswa Seni Tari, Seni Karawitan, dan Seni Musik dalam tiga babak pertunjukan yang mengeksplorasi tubuh, bunyi, dan ruang. Pementasan berlangsung di Teater Arena Kampus.',
                    'Tiket dapat dipesan melalui sekretariat prodi satu minggu sebelum pertunjukan.',
                ],
                'start_offset' => 14,
                'end_offset' => 16,
                'location' => 'Teater Arena Kampus',
                'poster' => 'pameran_2.jpg',
                'artwork_slugs' => [
                    'topeng-sutra-panji',
                    'gema-bambu',
                ],
            ],
            [
                'title' => 'Retrospektif Batik & Tekstil Muda',
                'slug' => 'retrospektif-batik-tekstil-muda',
                'description' => [
                    'Pameran yang menelusuri perkembangan batik dan tekstil karya mahasiswa selama lima tahun terakhir. Karya ditata berdasarkan tema pewarna alam, motif, dan eksperimen material.',
                    'Pengunjung dapat mengikuti demonstrasi membatik pada pembukaan pameran di Pendopo Kriya Nusantara.',
                ],
                'start_offset' => 29,
                'end_offset' => 50,
                'location' => 'Pendopo Kriya Nusantara',
                'poster' => 'pameran_3.jpg',
                'artwork_slugs' => [
                    'harmoni-parang',
                    'riak-waktu',
                ],
            ],
            [
                'title' => 'Pekan Tipografi & Desain Grafis 2027',
                'slug' => 'pekan-tipografi-desain-grafis-2027',
                'description' => [
                    'Pekan pameran desain grafis yang menampilkan poster, identitas visual, dan eksperimen tipografi mahasiswa DKV. Program ini juga menghadirkan pasar zine dan sesi portofolio bersama praktisi.',
                    'Pameran berlangsung di Galeri DKV Lantai 2 dan terbuka untuk umum tanpa biaya.',
                ],
                'start_offset' => 39,
                'end_offset' => 56,
                'location' => 'Galeri DKV Lantai 2',
                'poster' => 'karya_7.jpg',
                'artwork_slugs' => [
                    'tipografi-aksara-baru',
                    'riak-waktu',
                ],
            ],
            [
                'title' => 'Dialog Bentuk: Patung & Ruang',
                'slug' => 'dialog-bentuk-patung-ruang',
                'description' => [
                    'Pameran patung yang menempatkan karya di ruang terbuka Taman Patung INSBUD. Karya-karya hadir berdialog dengan pepohonan, cahaya, dan aktivitas harian sivitas akademika.',
                    'Pameran telah selesai dan dokumentasinya tetap dapat diakses melalui arsip digital portal ini.',
                ],
                'start_offset' => -83,
                'end_offset' => -59,
                'location' => 'Taman Patung INSBUD',
                'poster' => 'karya_2.jpg',
                'artwork_slugs' => [
                    'penjaga-angin',
                    'akar-langit',
                    'bejana-tanah',
                ],
            ],
            [
                'title' => 'Tanah & Api: Pameran Keramik',
                'slug' => 'tanah-api-pameran-keramik',
                'description' => [
                    'Pameran keramik yang menampilkan hasil eksperimen pembakaran tinggi dan glasir abu sekam. Karya-karya dalam pameran ini lahir dari kelas keramik lintas prodi.',
                    'Arsip foto dan katalog pameran tersedia untuk keperluan pembelajaran.',
                ],
                'start_offset' => -105,
                'end_offset' => -87,
                'location' => 'Galeri Utama INSBUD',
                'poster' => 'karya_6.jpg',
                'artwork_slugs' => [
                    'bejana-tanah',
                ],
            ],
        ];

        foreach ($exhibitions as $exhibitionData) {
            $exhibition = Exhibition::query()->updateOrCreate(
                ['slug' => $exhibitionData['slug']],
                [
                    'title' => $exhibitionData['title'],
                    'description' => implode("\n\n", $exhibitionData['description']),
                    'start_date' => $today->addDays($exhibitionData['start_offset'])->toDateString(),
                    'end_date' => $today->addDays($exhibitionData['end_offset'])->toDateString(),
                    'location' => $exhibitionData['location'],
                    'poster' => $exhibitionData['poster'],
                    'status' => Exhibition::STATUS_PUBLISHED,
                ],
            );

            $artworkIds = Artwork::query()
                ->whereIn('slug', $exhibitionData['artwork_slugs'])
                ->pluck('id')
                ->all();

            $exhibition->artworks()->sync($artworkIds);
        }
    }
}
