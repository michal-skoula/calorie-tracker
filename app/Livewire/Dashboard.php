<?php

namespace App\Livewire;

use App\Models\Meal;
use App\Models\Workout;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class Dashboard extends Component
{
    public string $date;

    public bool $showAddMeal = false;

    public bool $showAddWorkout = false;

    /** @var Collection<int, Meal> */
    public Collection $meals;

    /** @var Collection<int, Workout> */
    public Collection $workouts;

    public function mount(): void
    {
        $this->date = Carbon::today()->toDateString();
        $this->loadData();
    }

    public function loadData(): void
    {
        $user = auth()->user();

        $this->meals = $user->meals()
            ->whereDate('logged_at', $this->date)
            ->orderBy('logged_at', 'desc')
            ->get();

        $this->workouts = $user->workouts()
            ->whereDate('logged_at', $this->date)
            ->orderBy('logged_at', 'desc')
            ->get();
    }

    public function deleteMeal(int $mealId): void
    {
        $meal = Meal::findOrFail($mealId);
        abort_if($meal->user_id !== auth()->id(), 403);
        $meal->delete();
        $this->loadData();
    }

    public function deleteWorkout(int $workoutId): void
    {
        $workout = Workout::findOrFail($workoutId);
        abort_if($workout->user_id !== auth()->id(), 403);
        $workout->delete();
        $this->loadData();
    }

    public function totalCaloriesEaten(): int
    {
        return $this->meals->sum('calories');
    }

    public function totalCaloriesBurned(): int
    {
        return $this->workouts->sum('calories_burned');
    }

    public function netCalories(): int
    {
        return $this->totalCaloriesEaten() - $this->totalCaloriesBurned();
    }

    public function caloriesRemaining(): int
    {
        return max(0, auth()->user()->calorieGoal() - $this->netCalories());
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'calorieGoal' => auth()->user()->calorieGoal(),
            'totalCaloriesEaten' => $this->totalCaloriesEaten(),
            'totalCaloriesBurned' => $this->totalCaloriesBurned(),
            'netCalories' => $this->netCalories(),
            'caloriesRemaining' => $this->caloriesRemaining(),
            'proteinTotal' => $this->meals->sum('protein'),
            'carbsTotal' => $this->meals->sum('carbs'),
            'fatTotal' => $this->meals->sum('fat'),
        ])->layout('layouts.app');
    }
}
