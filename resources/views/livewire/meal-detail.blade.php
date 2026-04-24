<div class="flex flex-col gap-6">

    <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to today</a>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        @if ($meal->image_path)
            <img src="{{ route('meals.image', $meal) }}" class="w-full h-56 object-cover">
        @else
            <div class="w-full h-32 bg-gray-100 flex items-center justify-center text-4xl">🍽</div>
        @endif

        <div class="p-5 flex flex-col gap-4">
            @if ($meal->description)
                <p class="text-gray-800 font-medium">{{ $meal->description }}</p>
            @endif

            <div class="text-sm text-gray-400">
                Logged {{ $meal->logged_at->format('M j, Y \a\t g:i A') }}
            </div>

            {{-- Calorie highlight --}}
            <div class="text-4xl font-bold text-gray-900">
                {{ $meal->calories }} <span class="text-lg font-normal text-gray-400">kcal</span>
            </div>

            {{-- Macros --}}
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-blue-50 rounded-xl p-3 text-center">
                    <div class="text-xl font-bold text-blue-600">{{ $meal->protein }}g</div>
                    <div class="text-xs text-gray-500 mt-0.5">Protein</div>
                </div>
                <div class="bg-yellow-50 rounded-xl p-3 text-center">
                    <div class="text-xl font-bold text-yellow-600">{{ $meal->carbs }}g</div>
                    <div class="text-xs text-gray-500 mt-0.5">Carbs</div>
                </div>
                <div class="bg-red-50 rounded-xl p-3 text-center">
                    <div class="text-xl font-bold text-red-500">{{ $meal->fat }}g</div>
                    <div class="text-xs text-gray-500 mt-0.5">Fat</div>
                </div>
            </div>

            {{-- AI Notes --}}
            @if ($meal->aiAnalysisLog)
                <div class="border-t border-gray-100 pt-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">AI Notes</span>
                        @php
                            $raw = json_decode($meal->aiAnalysisLog->raw_response, true);
                            $confidence = $raw['confidence'] ?? null;
                            $notes = $raw['notes'] ?? $meal->aiAnalysisLog->raw_response;
                        @endphp
                        @if ($confidence)
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $confidence === 'high' ? 'bg-green-100 text-green-700' : ($confidence === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ ucfirst($confidence) }} confidence
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600">{{ $notes }}</p>
                    <p class="text-xs text-gray-400 mt-1">Model: {{ $meal->aiAnalysisLog->model_used }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
