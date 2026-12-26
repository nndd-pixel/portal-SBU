<?php

namespace Database\Factories;

use App\Models\Exhibition;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Exhibition>
 */
class ExhibitionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));
        $startDate = CarbonImmutable::today()->addDays(fake()->numberBetween(5, 30));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraphs(2, true),
            'start_date' => $startDate->toDateString(),
            'end_date' => $startDate->addDays(fake()->numberBetween(3, 20))->toDateString(),
            'location' => 'Galeri '.fake()->randomElement(['Utama', 'Timur', 'DKV']).' INSBUD',
            'poster' => 'pameran_'.fake()->numberBetween(1, 4).'.jpg',
            'status' => Exhibition::STATUS_PUBLISHED,
        ];
    }

    /**
     * Indicate that the exhibition is currently ongoing.
     */
    public function ongoing(): static
    {
        return $this->state(function (array $attributes) {
            $startDate = CarbonImmutable::today()->subDays(fake()->numberBetween(2, 10));

            return [
                'start_date' => $startDate->toDateString(),
                'end_date' => $startDate->addDays(fake()->numberBetween(15, 30))->toDateString(),
            ];
        });
    }

    /**
     * Indicate that the exhibition is upcoming.
     */
    public function upcoming(): static
    {
        return $this->state(function (array $attributes) {
            $startDate = CarbonImmutable::today()->addDays(fake()->numberBetween(3, 15));

            return [
                'start_date' => $startDate->toDateString(),
                'end_date' => $startDate->addDays(fake()->numberBetween(5, 20))->toDateString(),
            ];
        });
    }

    /**
     * Indicate that the exhibition has finished.
     */
    public function finished(): static
    {
        return $this->state(function (array $attributes) {
            $startDate = CarbonImmutable::today()->subDays(fake()->numberBetween(45, 75));

            return [
                'start_date' => $startDate->toDateString(),
                'end_date' => $startDate->addDays(fake()->numberBetween(5, 15))->toDateString(),
            ];
        });
    }

    /**
     * Indicate that the exhibition is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Exhibition::STATUS_DRAFT,
        ]);
    }
}
