<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkoutRequest;
use App\Http\Resources\WorkoutResource;
use App\Models\Workout;
use Illuminate\Http\JsonResponse;

class WorkoutController extends Controller
{
    public function store(StoreWorkoutRequest $request): WorkoutResource
    {
        $validated = $request->validated();

        $workout = $request->user()->workouts()->create([
            'name' => $validated['name'],
            'calories_burned' => $validated['calories_burned'],
            'logged_at' => $validated['logged_at'] ?? now(),
        ]);

        return new WorkoutResource($workout);
    }

    public function destroy(Workout $workout): JsonResponse
    {
        abort_if($workout->user_id !== auth()->id(), 403);

        $workout->delete();

        return response()->json(null, 204);
    }
}
