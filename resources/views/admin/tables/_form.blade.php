<div class="mb-4">
    <label class="block mb-1">Name</label>
    <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $table->name ?? '') }}">
    @error('name')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Location <span class="text-gray-400 text-sm">(optional)</span></label>
    <input type="text" name="location" class="w-full border rounded p-2"
        value="{{ old('location', $table->location ?? '') }}">
    @error('location')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4 mb-1">
    <div>
        <label class="block mb-1">Min. capacity</label>
        <input type="number" name="min_capacity" min="1" class="w-full border rounded p-2 disabled:bg-gray-100"
            value="{{ old('min_capacity', $table->min_capacity ?? '') }}" @disabled($table)>
        @error('min_capacity')
        <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block mb-1">Max. capacity</label>
        <input type="number" name="max_capacity" min="1" class="w-full border rounded p-2 disabled:bg-gray-100"
            value="{{ old('max_capacity', $table->max_capacity ?? '') }}" @disabled($table)>
        @error('max_capacity')
        <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>

@if ($table)
    <p class="text-sm text-gray-500 mb-4">Capacity can't be changed. To change it, create a new table.</p>
@else
    <div class="mb-4"></div>
@endif

<div class="mb-6">
    <label class="inline-flex items-center">
        <input type="checkbox" name="is_enabled" value="1" @checked(old('is_enabled', $table->is_enabled ?? true))>
        <span class="ml-2">Enabled</span>
    </label>
</div>