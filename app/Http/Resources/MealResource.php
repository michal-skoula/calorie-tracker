<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MealResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'calories' => $this->calories,
            'protein' => $this->protein,
            'carbs' => $this->carbs,
            'fat' => $this->fat,
            'logged_at' => $this->logged_at->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'ai_notes' => $this->whenLoaded('aiAnalysisLog', fn () => $this->aiAnalysisLog?->raw_response),
        ];
    }
}
