<div class="flex flex-col gap-4">
    @if ($error)
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
            {{ $error }}
        </div>
    @endif

    <div class="flex flex-col gap-1">
        <label class="text-sm font-medium text-gray-700">Photo</label>
        <input wire:model="image" type="file" accept="image/*" capture="environment"
            class="text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100 transition-colors">
        @error('image')
            <p class="text-xs text-red-600">{{ $message }}</p>
        @enderror
        @if ($image)
            <img src="{{ $image->temporaryUrl() }}" class="mt-2 h-40 w-full object-cover rounded-xl">
        @endif
    </div>

    <div class="flex flex-col gap-1">
        <label class="text-sm font-medium text-gray-700">Description <span class="text-gray-400 font-normal">(optional)</span></label>
        <textarea wire:model="description" rows="2" placeholder="e.g. Chicken salad with avocado"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
    </div>

    <button wire:click="save" wire:loading.attr="disabled" wire:target="save"
        class="bg-indigo-600 text-white rounded-lg py-2.5 text-sm font-medium hover:bg-indigo-700 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
        <span wire:loading.remove wire:target="save">Analyze & Save</span>
        <span wire:loading wire:target="save">Analyzing...</span>
    </button>
</div>
