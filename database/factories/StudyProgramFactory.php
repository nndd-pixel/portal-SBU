<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'degree' => fake()->randomElement(['Sarjana (S1)', 'Sarjana Terapan (D4)']),
            'accreditation' => fake()->randomElement(['Akreditasi Unggul', 'Akreditasi Baik Sekali']),
            'description' => fake()->paragraphs(2, true),
            'image' => null,
        ];
    }
}
