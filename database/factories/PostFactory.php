<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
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
        $title = fake()->unique()->sentence(rand(3, 8));
        $content = fake()->paragraphs(rand(3, 7), true);
        return [
            'user_id' => User::factory(),
            'title' => $title,
            'content' => $content,
            'excerpt' => mb_substr($content, 0, 200),
            'views' => fake()->numberBetween(0, 5000),
            'category' => fake()->randomElement(['news', 'tech', 'lifestyle', 'education', 'sports']),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-1 years', 'now'),
            'is_published' => fake()->boolean(80),
        ];
    }
}

