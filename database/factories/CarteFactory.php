<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CarteFactory extends Factory
{
    public function definition(): array
    {
        return ['french' => fake()->unique()->sentence(3), 'italian' => fake()->sentence(3), 'difficulty' => 'hard', 'unknown' => false];
    }
}
