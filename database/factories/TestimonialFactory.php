<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'status' => fake()->randomElement([
                'Alumni Seni Rupa 2021',
                'Mahasiswa DKV Semester 6',
                'Alumni Seni Tari 2019',
            ]),
            'content' => fake()->paragraph(),
            'photo' => 'testimoni_'.fake()->numberBetween(1, 3).'.jpg',
        ];
    }
}
