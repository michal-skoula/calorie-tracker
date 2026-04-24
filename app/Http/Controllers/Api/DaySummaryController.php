<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MealResource;
use App\Http\Resources\WorkoutResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DaySummaryController extends Controller
{
    public function show(Request $request, string $date): JsonResponse
    {
        $day = Carbon::parse($date)->startOfDay();

        $user = $request->user();

        $meals = $user->meals()
            ->whereDate('logged_at', $day)
            ->orderBy('logged_at')
            ->get();

        $workouts = $user->workouts()
            ->whereDate('logged_at', $day)
            ->orderBy('logged_at')
            ->get();

        $totalCaloriesEaten = $meals->sum('calories');
        $totalCaloriesBurned = $workouts->sum('calories_burned');
        $netCalories = $totalCaloriesEaten - $totalCaloriesBurned;

        return response()->json([
            'date' => $day->toDateString(),
            'meals' => MealResource::collection($meals),
            'workouts' => WorkoutResource::collection($workouts),
            'total_calories_eaten' => $totalCaloriesEaten,
            'total_calories_burned' => $totalCaloriesBurned,
            'net_calories' => $netCalories,
            'protein_total' => $meals->sum('protein'),
            'carbs_total' => $meals->sum('carbs'),
            'fat_total' => $meals->sum('fat'),
            'calorie_goal' => $user->calorieGoal(),
            'calories_remaining' => max(0, $user->calorieGoal() - $netCalories),
        ]);
    }
}
