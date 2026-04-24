<?php

namespace App\Livewire;

use Livewire\Component;

class AddWorkout extends Component
{
    public string $name = '';

    public string $caloriesBurned = '';

    public ?string $error = null;

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'caloriesBurned' => ['required', 'integer', 'min:1'],
        ]);

        $this->error = null;

        auth()->user()->workouts()->create([
            'name' => $this->name,
            'calories_burned' => (int) $this->caloriesBurned,
            'logged_at' => now(),
        ]);

        $this->reset(['name', 'caloriesBurned', 'error']);
        $this->dispatch('workout-added');
    }

    public function render()
    {
        return view('livewire.add-workout');
    }
}
