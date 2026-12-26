<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slug = fake()->unique()->slug(4);
        $type = fake()->randomElement([Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT]);

        return [
            'user_id' => User::factory(),
            'title' => Str::title(str_replace('-', ' ', $slug)),
            'slug' => $slug,
            'image' => 'berita_'.fake()->numberBetween(1, 5).'.jpg',
            'content' => fake()->paragraphs(3, true),
            'type' => $type,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => CarbonImmutable::now()->subDays(fake()->numberBetween(1, 60)),
            'expired_at' => $type === Post::TYPE_ANNOUNCEMENT
                ? CarbonImmutable::now()->addDays(fake()->numberBetween(7, 60))
                : null,
        ];
    }

    /**
     * Indicate that the post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_DRAFT,
        ]);
    }

    /**
     * Indicate that the post is a news article.
     */
    public function news(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_NEWS,
            'expired_at' => null,
        ]);
    }

    /**
     * Indicate that the post is an announcement.
     */
    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_ANNOUNCEMENT,
        ]);
    }
}
