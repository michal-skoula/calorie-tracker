<div class="flex flex-col gap-6">

    {{-- Calorie Ring --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 flex flex-col items-center gap-4">
        <div class="relative w-48 h-48">
            <canvas id="calorieChart" width="192" height="192"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-3xl font-bold text-gray-900">{{ $caloriesRemaining }}</span>
                <span class="text-xs text-gray-500 uppercase tracking-wide">remaining</span>
            </div>
        </div>
        <div class="flex gap-6 text-sm text-center">
            <div>
                <div class="font-semibold text-gray-900">{{ $totalCaloriesEaten }}</div>
                <div class="text-gray-400 text-xs">eaten</div>
            </div>
            <div>
                <div class="font-semibold text-orange-500">{{ $totalCaloriesBurned }}</div>
                <div class="text-gray-400 text-xs">burned</div>
            </div>
            <div>
                <div class="font-semibold text-gray-900">{{ $calorieGoal }}</div>
                <div class="text-gray-400 text-xs">goal</div>
            </div>
        </div>
        {{-- Macros --}}
        <div class="w-full grid grid-cols-3 gap-2 text-center text-xs border-t border-gray-100 pt-4">
            <div>
                <div class="font-semibold text-blue-600">{{ $proteinTotal }}g</div>
                <div class="text-gray-400">Protein</div>
            </div>
            <div>
                <div class="font-semibold text-yellow-500">{{ $carbsTotal }}g</div>
                <div class="text-gray-400">Carbs</div>
            </div>
            <div>
                <div class="font-semibold text-red-500">{{ $fatTotal }}g</div>
                <div class="text-gray-400">Fat</div>
            </div>
        </div>
    </div>

    {{-- Workouts --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-gray-800">Workouts</h2>
            <button wire:click="$set('showAddWorkout', true)"
                class="text-xs bg-orange-50 text-orange-600 border border-orange-200 rounded-lg px-3 py-1.5 hover:bg-orange-100 transition-colors">
                + Add
            </button>
        </div>

        @forelse ($workouts as $workout)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <div class="text-sm font-medium text-gray-800">{{ $workout->name }}</div>
                    <div class="text-xs text-gray-400">{{ $workout->logged_at->format('g:i A') }}</div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-orange-500">-{{ $workout->calories_burned }} kcal</span>
                    <button wire:click="deleteWorkout({{ $workout->id }})" wire:confirm="Delete this workout?"
                        class="text-gray-300 hover:text-red-400 transition-colors text-lg leading-none">
                        &times;
                    </button>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400 py-2">No workouts logged yet.</p>
        @endforelse
    </div>

    {{-- Meals --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-4">
        <h2 class="font-semibold text-gray-800 mb-3">Meals</h2>

        @forelse ($meals as $meal)
            <div class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
                @if ($meal->image_path)
                    <a href="{{ route('meals.show', $meal) }}">
                        <img src="{{ route('meals.image', $meal) }}"
                            class="w-12 h-12 rounded-xl object-cover shrink-0" alt="meal">
                    </a>
                @else
                    <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-xl shrink-0">🍽</div>
                @endif
                <div class="flex-1 min-w-0">
                    <a href="{{ route('meals.show', $meal) }}" class="text-sm font-medium text-gray-800 hover:text-indigo-600 block truncate">
                        {{ $meal->description ?? 'Meal' }}
                    </a>
                    <div class="flex gap-2 text-xs text-gray-400 mt-0.5">
                        <span>{{ $meal->protein }}g P</span>
                        <span>{{ $meal->carbs }}g C</span>
                        <span>{{ $meal->fat }}g F</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="text-sm font-semibold text-gray-900">{{ $meal->calories }}</span>
                    <button wire:click="deleteMeal({{ $meal->id }})" wire:confirm="Delete this meal?"
                        class="text-gray-300 hover:text-red-400 transition-colors text-lg leading-none">
                        &times;
                    </button>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400 py-2">No meals logged today.</p>
        @endforelse
    </div>

    {{-- FAB --}}
    <button wire:click="$set('showAddMeal', true)"
        class="fixed bottom-6 right-6 w-14 h-14 bg-indigo-600 text-white rounded-full shadow-lg text-2xl flex items-center justify-center hover:bg-indigo-700 transition-colors z-20">
        +
    </button>

    {{-- Add Meal Modal --}}
    @if ($showAddMeal)
        <div class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-30 px-4 pb-4 sm:pb-0"
            wire:click.self="$set('showAddMeal', false)">
            <div class="bg-white rounded-2xl w-full max-w-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900">Log a Meal</h3>
                    <button wire:click="$set('showAddMeal', false)" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>
                <livewire:add-meal key="add-meal-{{ $showAddMeal }}" />
            </div>
        </div>
    @endif

    {{-- Add Workout Modal --}}
    @if ($showAddWorkout)
        <div class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-30 px-4 pb-4 sm:pb-0"
            wire:click.self="$set('showAddWorkout', false)">
            <div class="bg-white rounded-2xl w-full max-w-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900">Log a Workout</h3>
                    <button wire:click="$set('showAddWorkout', false)" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>
                <livewire:add-workout key="add-workout-{{ $showAddWorkout }}" />
            </div>
        </div>
    @endif
</div>

@script
<script>
    const eaten = @json($totalCaloriesEaten);
    const burned = @json($totalCaloriesBurned);
    const goal = @json($calorieGoal);
    const net = eaten - burned;
    const remaining = Math.max(0, goal - net);

    const ctx = document.getElementById('calorieChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: net > 0 ? [net, remaining] : [0, goal],
                backgroundColor: ['#6366f1', '#e5e7eb'],
                borderWidth: 0,
                hoverOffset: 0,
            }]
        },
        options: {
            cutout: '75%',
            plugins: { legend: { display: false }, tooltip: { enabled: false } },
            animation: { animateRotate: true, duration: 600 },
        }
    });

    $wire.on('meal-added', () => { $wire.$refresh(); $wire.$set('showAddMeal', false); });
    $wire.on('workout-added', () => { $wire.$refresh(); $wire.$set('showAddWorkout', false); });
</script>
@endscript
