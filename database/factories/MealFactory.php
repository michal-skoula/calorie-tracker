<?php

namespace Database\Factories;

use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Meal>
 */
class MealFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'description' => fake()->sentence(4),
            'image_path' => null,
            'calories' => fake()->numberBetween(100, 900),
            'protein' => fake()->numberBetween(5, 60),
            'carbs' => fake()->numberBetween(10, 120),
            'fat' => fake()->numberBetween(3, 40),
            'logged_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
