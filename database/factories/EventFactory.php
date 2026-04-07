<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence();
        return [
            'organizer_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => $this->faker->paragraphs(3, true),
            'category' => $this->faker->randomElement(['Seminar', 'Workshop', 'Conference', 'Competition']),
            'level' => $this->faker->randomElement(['Nasional', 'Internasional', 'Lokal']),
            'status' => 'PUBLISHED',
            'thumbnail' => null,
        ];
    }
}
