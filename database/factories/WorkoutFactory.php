<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workout>
 */
class WorkoutFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $workouts = ['Running', 'Cycling', 'Swimming', 'Weight Training', 'Yoga', 'HIIT', 'Walking'];

        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement($workouts),
            'calories_burned' => fake()->numberBetween(100, 800),
            'logged_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
