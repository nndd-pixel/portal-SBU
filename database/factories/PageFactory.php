<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $key = fake()->unique()->slug(2);

        return [
            'key' => $key,
            'title' => Str::title(str_replace('-', ' ', $key)),
            'content' => fake()->paragraphs(3, true),
            'image' => 'rektor_portrait.jpg',
            'leader_name' => fake()->name(),
            'leader_position' => 'Rektor '.fake()->company(),
        ];
    }

    /**
     * Indicate that the page contains the vision and mission.
     */
    public function visionMission(): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => Page::KEY_VISION_MISSION,
            'title' => 'Visi dan Misi',
        ]);
    }

    /**
     * Indicate that the page contains the leader's greeting.
     */
    public function greeting(): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => Page::KEY_GREETING,
            'title' => 'Sambutan Pimpinan',
        ]);
    }
}
