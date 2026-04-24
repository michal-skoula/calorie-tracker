<?php

namespace App\Livewire;

use App\Models\Meal;
use Livewire\Component;

class MealDetail extends Component
{
    public Meal $meal;

    public function mount(Meal $meal): void
    {
        abort_if($meal->user_id !== auth()->id(), 403);
        $this->meal = $meal->load('aiAnalysisLog');
    }

    public function render()
    {
        return view('livewire.meal-detail')->layout('layouts.app');
    }
}
