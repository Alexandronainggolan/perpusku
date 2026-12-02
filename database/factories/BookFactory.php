<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'category' => fake()->randomElement(['Fiksi', 'Sains', 'Teknologi', 'Sejarah', 'Bisnis', 'Pendidikan']),
            'year' => fake()->numberBetween(1990, 2024),
            'stock' => fake()->numberBetween(2, 6),
            'description' => fake()->paragraph(),
        ];
    }
}