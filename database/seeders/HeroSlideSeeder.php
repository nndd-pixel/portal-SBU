<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed the sample hero slider.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Merawat Tradisi, Mencipta Masa Depan',
                'subtitle' => 'Institut Seni dan Budaya Nusantara menghadirkan ruang dialog kreatif antara warisan budaya adiluhung dan praktik seni kontemporer dunia.',
                'image' => 'hero_slide_1.jpg',
                'link' => '/galeri',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Panggung Gerak & Bunyi Nusantara',
                'subtitle' => 'Saksikan kolaborasi koreografer muda dan maestro karawitan dalam rangkaian pentas akhir tahun di Teater Arena.',
                'image' => 'hero_slide_2.jpg',
                'link' => '/pameran',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Ruang Eksplorasi Gagasan Tanpa Batas',
                'subtitle' => 'Didukung enam program studi terakreditasi dan fasilitas studio berstandar galeri internasional bagi sivitas akademika.',
                'image' => 'hero_slide_3.jpg',
                'link' => '/fasilitas',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                $slide,
            );
        }
    }
}
