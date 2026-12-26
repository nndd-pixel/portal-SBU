<?php

namespace Database\Seeders;

use App\Models\Artwork;
use Illuminate\Database\Seeder;

class ArtworkSeeder extends Seeder
{
    /**
     * Seed the sample artworks.
     */
    public function run(): void
    {
        $artworks = [
            [
                'title' => 'Senja di Lembah Baliem',
                'slug' => 'senja-di-lembah-baliem',
                'artist' => 'Raden Bagus Pratomo',
                'year' => 2026,
                'medium' => 'Cat minyak & daun emas di atas kanvas',
                'dimensions' => '140 × 180 cm',
                'category' => 'Lukisan',
                'image' => 'karya_1.jpg',
                'is_featured' => true,
                'description' => [
                    'Karya ini merekam peralihan cahaya senja di dataran tinggi Papua melalui sapuan kuas ekspresif berwarna terakota hangat dan oker. Lapisan tipis emas tua menjadi metafora kesakralan alam yang terus berdialog dengan waktu.',
                    'Pelukis mengolah lanskap bukan sebagai pemandangan, melainkan sebagai ruang ingatan kolektif yang menghubungkan tubuh, tanah, dan leluhur.',
                ],
            ],
            [
                'title' => 'Penjaga Angin',
                'slug' => 'penjaga-angin',
                'artist' => 'Ni Luh Putu Sari',
                'year' => 2025,
                'medium' => 'Perunggu dan kayu jati ukir',
                'dimensions' => '85 × 40 × 40 cm',
                'category' => 'Patung',
                'image' => 'karya_2.jpg',
                'is_featured' => true,
                'description' => [
                    'Sosok spiral yang bertumpu pada balok kayu jati menghadirkan gerak angin sebagai kekuatan yang tak terlihat namun selalu terasa. Perunggu dipilih karena mampu merekam detail lipatan sekaligus memberi bobot monumental pada karya.',
                ],
            ],
            [
                'title' => 'Jejak Tenun',
                'slug' => 'jejak-tenun',
                'artist' => 'Arya Kusuma',
                'year' => 2026,
                'medium' => 'Cetak arsip di atas kertas katun',
                'dimensions' => '60 × 90 cm',
                'category' => 'Fotografi',
                'image' => 'karya_3.jpg',
                'is_featured' => true,
                'description' => [
                    'Seri fotografis ini mendokumentasikan tangan-tangan penenun di sentra tenun tradisional. Cahaya jendela yang jatuh dari samping menegaskan tekstur benang dan ritme kerja yang sabar.',
                ],
            ],
            [
                'title' => 'Harmoni Parang',
                'slug' => 'harmoni-parang',
                'artist' => 'Sekar Ayu Larasati',
                'year' => 2026,
                'medium' => 'Batik tulis sutra pewarna alam',
                'dimensions' => '200 × 110 cm',
                'category' => 'Desain',
                'image' => 'karya_4.jpg',
                'is_featured' => true,
                'description' => [
                    'Motif parang yang terkenal dikomposisikan ulang dalam bidang tegak, dipadukan dengan palet soga dan indigo alami. Karya ini menawarkan bacaan baru atas batik sebagai bahasa visual yang terus hidup.',
                ],
            ],
            [
                'title' => 'Akar Langit',
                'slug' => 'akar-langit',
                'artist' => 'I Made Wirawan',
                'year' => 2024,
                'medium' => 'Panel relief kayu jati',
                'dimensions' => '180 × 120 cm',
                'category' => 'Patung',
                'image' => 'karya_5.jpg',
                'is_featured' => true,
                'description' => [
                    'Relief ini memadukan figur tumbuhan, akar, dan penari dalam satu bidang padat. Permainan kedalaman ukiran mengajak penonton melihat karya dari berbagai sudut cahaya.',
                ],
            ],
            [
                'title' => 'Tipografi Aksara Baru',
                'slug' => 'tipografi-aksara-baru',
                'artist' => 'Nadia Paramita',
                'year' => 2026,
                'medium' => 'Cetak saring di atas kertas arsip',
                'dimensions' => '70 × 100 cm',
                'category' => 'Desain',
                'image' => 'karya_7.jpg',
                'is_featured' => false,
                'description' => [
                    'Eksperimen tipografi yang mengambil struktur aksara daerah sebagai titik tolak. Huruf-huruf disusun seperti poster pertunjukan dengan warna tanah dan aksen merah bata.',
                ],
            ],
            [
                'title' => 'Bejana Tanah',
                'slug' => 'bejana-tanah',
                'artist' => 'Dimas Adi Nugroho',
                'year' => 2025,
                'medium' => 'Keramik stoneware bakar tinggi',
                'dimensions' => '45 × 30 × 30 cm',
                'category' => 'Patung',
                'image' => 'karya_6.jpg',
                'is_featured' => true,
                'description' => [
                    'Tiga bejana dengan bentuk dasar geometris disusun dalam dialog volume dan bayangan. Permukaan tanah yang dibiarkan kasar mengingatkan pada proses pembentukan awal dari lumpur.',
                ],
            ],
            [
                'title' => 'Topeng & Sutra Panji',
                'slug' => 'topeng-sutra-panji',
                'artist' => 'Ratna Dewi',
                'year' => 2026,
                'medium' => 'Dokumentasi kostum & topeng kayu',
                'dimensions' => 'Dimensi variatif',
                'category' => 'Seni Pertunjukan',
                'image' => 'karya_8.jpg',
                'is_featured' => false,
                'description' => [
                    'Dokumentasi pertunjukan yang memadukan kostum sutra, topeng kayu, dan gerak tari kontemporer. Karya ini menjadi arsip visual bagi proses kreatif pementasan akhir tahun.',
                ],
            ],
            [
                'title' => 'Fajar di Pesisir Selatan',
                'slug' => 'fajar-di-pesisir-selatan',
                'artist' => 'Bagas Prasetyo',
                'year' => 2026,
                'medium' => 'Film dokumenter 16mm / digital 4K',
                'dimensions' => 'Durasi 18 menit',
                'category' => 'Film',
                'image' => 'karya_9.jpg',
                'is_featured' => false,
                'description' => [
                    'Film dokumenter pendek yang merekam kehidupan nelayan di pesisir selatan saat fajar. Kamera diam dan bunyi alam menjadi cara untuk menghadirkan waktu yang berjalan lambat.',
                ],
            ],
            [
                'title' => 'Riak Waktu',
                'slug' => 'riak-waktu',
                'artist' => 'Larasati Putri',
                'year' => 2025,
                'medium' => 'Akrilik di atas kanvas',
                'dimensions' => '120 × 150 cm',
                'category' => 'Lukisan',
                'image' => 'karya_1.jpg',
                'is_featured' => false,
                'description' => [
                    'Lukisan lanskap abstrak yang menyusun ulang kenangan perjalanan menjadi lapisan warna dan gestur. Riak-riak kecil di permukaan kanvas menjadi penanda waktu yang mengendap.',
                ],
            ],
            [
                'title' => 'Kabut Pagi Danau',
                'slug' => 'kabut-pagi-danau',
                'artist' => 'Anindya Kirana',
                'year' => 2025,
                'medium' => 'Cetak Pigmen di atas kertas rag',
                'dimensions' => '50 × 75 cm',
                'category' => 'Fotografi',
                'image' => 'karya_9.jpg',
                'is_featured' => false,
                'description' => [
                    'Kabut tipis di permukaan danau membingkai perahu kayu yang bergerak pelan menuju tengah pagi. Warna dingin dan ruang kosong memberi ketenangan pada komposisi.',
                ],
            ],
            [
                'title' => 'Gema Bambu',
                'slug' => 'gema-bambu',
                'artist' => 'Yuga Pratama',
                'year' => 2024,
                'medium' => 'Instalasi bambu & rekaman bunyi',
                'dimensions' => '300 × 200 cm',
                'category' => 'Seni Pertunjukan',
                'image' => 'karya_8.jpg',
                'is_featured' => false,
                'description' => [
                    'Instalasi bambu yang berfungsi sebagai instrumen sekaligus ruang pertunjukan. Penonton diajak mendengarkan gema yang lahir dari tabrakan batang bambu dan rekaman lingkungan.',
                ],
            ],
        ];

        foreach ($artworks as $artwork) {
            Artwork::query()->updateOrCreate(
                ['slug' => $artwork['slug']],
                [
                    'title' => $artwork['title'],
                    'artist' => $artwork['artist'],
                    'year' => $artwork['year'],
                    'medium' => $artwork['medium'],
                    'dimensions' => $artwork['dimensions'],
                    'category' => $artwork['category'],
                    'description' => implode("\n\n", $artwork['description']),
                    'image' => $artwork['image'],
                    'is_featured' => $artwork['is_featured'],
                    'status' => Artwork::STATUS_PUBLISHED,
                ],
            );
        }
    }
}
