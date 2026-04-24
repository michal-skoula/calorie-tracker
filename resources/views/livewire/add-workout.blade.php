<div class="flex flex-col gap-4">
    @if ($error)
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
            {{ $error }}
        </div>
    @endif

    <div class="flex flex-col gap-1">
        <label class="text-sm font-medium text-gray-700">Workout name</label>
        <input wire:model="name" type="text" placeholder="e.g. Running, Cycling"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-400 @enderror">
        @error('name')
            <p class="text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1">
        <label class="text-sm font-medium text-gray-700">Calories burned</label>
        <input wire:model="caloriesBurned" type="number" min="1" placeholder="e.g. 350"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('caloriesBurned') border-red-400 @enderror">
        @error('caloriesBurned')
            <p class="text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <button wire:click="save" wire:loading.attr="disabled" wire:target="save"
        class="bg-orange-500 text-white rounded-lg py-2.5 text-sm font-medium hover:bg-orange-600 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
        <span wire:loading.remove wire:target="save">Log Workout</span>
        <span wire:loading wire:target="save">Saving...</span>
    </button>
</div>
