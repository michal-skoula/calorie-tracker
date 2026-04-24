<?php

namespace App\Livewire;

use App\Models\AiAnalysisLog;
use App\Services\MealAnalysisService;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddMeal extends Component
{
    use WithFileUploads;

    public $image;

    public string $description = '';

    public bool $isAnalyzing = false;

    public ?string $error = null;

    public function save(MealAnalysisService $analysisService): void
    {
        $this->validate([
            'image' => ['required', 'image', 'max:10240'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $this->isAnalyzing = true;
        $this->error = null;

        try {
            $base64 = base64_encode(file_get_contents($this->image->getRealPath()));
            $mimeType = $this->image->getMimeType() ?? 'image/jpeg';

            $result = $analysisService->analyze($base64, $this->description ?: null, $mimeType);
            $nutrition = $result['nutrition'];

            $imagePath = $this->image->store('meals', 'local');

            $meal = auth()->user()->meals()->create([
                'description' => $this->description ?: null,
                'image_path' => $imagePath,
                'calories' => $nutrition['calories'],
                'protein' => $nutrition['protein'],
                'carbs' => $nutrition['carbs'],
                'fat' => $nutrition['fat'],
                'logged_at' => now(),
            ]);

            AiAnalysisLog::create([
                'meal_id' => $meal->id,
                'model_used' => $result['model_used'],
                'prompt' => $result['prompt'],
                'raw_response' => $result['raw_response'],
            ]);

            $this->reset(['image', 'description', 'isAnalyzing', 'error']);
            $this->dispatch('meal-added');
        } catch (\Throwable $e) {
            $this->error = 'Analysis failed: '.$e->getMessage();
            $this->isAnalyzing = false;
        }
    }

    public function render()
    {
        return view('livewire.add-meal');
    }
}
