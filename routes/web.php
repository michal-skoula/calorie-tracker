<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Livewire\Dashboard;
use App\Livewire\MealDetail;
use App\Models\Meal;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/meals/{meal}', MealDetail::class)->name('meals.show');

    Route::get('/meals/{meal}/image', function (Meal $meal) {
        abort_if($meal->user_id !== auth()->id(), 403);
        abort_unless($meal->image_path && Storage::disk('local')->exists($meal->image_path), 404);

        return response()->file(Storage::disk('local')->path($meal->image_path));
    })->name('meals.image');
});
