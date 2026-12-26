<?php

namespace Database\Factories;

use App\Models\Artwork;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Artwork>
 */
class ArtworkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'artist' => fake()->name(),
            'year' => fake()->numberBetween(2000, CarbonImmutable::now()->year),
            'medium' => fake()->words(4, true),
            'dimensions' => fake()->numberBetween(30, 200).' × '.fake()->numberBetween(30, 200).' cm',
            'category' => fake()->randomElement(Artwork::CATEGORIES),
            'description' => fake()->paragraphs(2, true),
            'image' => 'karya_'.fake()->numberBetween(1, 9).'.jpg',
            'is_featured' => fake()->boolean(25),
            'status' => Artwork::STATUS_PUBLISHED,
        ];
    }

    /**
     * Indicate that the artwork is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Artwork::STATUS_DRAFT,
        ]);
    }

    /**
     * Indicate that the artwork is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Indicate the category of the artwork.
     */
    public function category(string $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => $category,
        ]);
    }
}
