<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PageSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            HeroSlideSeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            PostSeeder::class,
            ArtworkSeeder::class,
            ExhibitionSeeder::class,
        ]);
    }
}
