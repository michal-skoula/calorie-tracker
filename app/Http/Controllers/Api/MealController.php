<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMealRequest;
use App\Http\Resources\MealResource;
use App\Models\AiAnalysisLog;
use App\Models\Meal;
use App\Services\MealAnalysisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MealController extends Controller
{
    public function __construct(private readonly MealAnalysisService $mealAnalysisService) {}

    public function store(StoreMealRequest $request): MealResource
    {
        $validated = $request->validated();

        $base64 = $validated['image'];
        $mimeType = 'image/jpeg';

        if (str_contains($base64, ';base64,')) {
            [$meta, $base64] = explode(';base64,', $base64, 2);
            $mimeType = str_replace('data:', '', $meta);
        }

        $extension = match ($mimeType) {
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $imagePath = 'meals/'.Str::uuid().'.'.$extension;
        Storage::disk('local')->put($imagePath, base64_decode($base64));

        $result = $this->mealAnalysisService->analyze($base64, $validated['description'] ?? null, $mimeType);
        $nutrition = $result['nutrition'];

        $meal = $request->user()->meals()->create([
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'calories' => $nutrition['calories'],
            'protein' => $nutrition['protein'],
            'carbs' => $nutrition['carbs'],
            'fat' => $nutrition['fat'],
            'logged_at' => $validated['logged_at'] ?? now(),
        ]);

        AiAnalysisLog::create([
            'meal_id' => $meal->id,
            'model_used' => $result['model_used'],
            'prompt' => $result['prompt'],
            'raw_response' => $result['raw_response'],
        ]);

        return new MealResource($meal->load('aiAnalysisLog'));
    }

    public function show(Meal $meal): MealResource
    {
        $this->authorizeOwnership($meal);

        return new MealResource($meal->load('aiAnalysisLog'));
    }

    public function destroy(Meal $meal): JsonResponse
    {
        $this->authorizeOwnership($meal);

        if ($meal->image_path) {
            Storage::disk('local')->delete($meal->image_path);
        }

        $meal->delete();

        return response()->json(null, 204);
    }

    private function authorizeOwnership(Meal $meal): void
    {
        abort_if($meal->user_id !== auth()->id(), 403);
    }
}
