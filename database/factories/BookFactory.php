<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'year' => fake()->numberBetween(1990, 2024),
            'status' => fake()->randomElement(['ingin_dibaca', 'sedang_dibaca', 'selesai']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}