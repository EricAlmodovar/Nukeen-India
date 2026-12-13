<div class="mb-4">
    <label class="block mb-1">Name</label>
    <input type="text" name="name" class="w-full border rounded p-2" placeholder="e.g. Lunch 1"
        value="{{ old('name', $shift->name ?? '') }}">
    @error('name')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4 mb-1">
    <div>
        <label class="block mb-1">Start time</label>
        <input type="time" name="start_time" class="w-full border rounded p-2 disabled:bg-gray-100"
            value="{{ old('start_time', $shift?->startLabel()) }}" @disabled($shift)>
    </div>
    <div>
        <label class="block mb-1">Duration (minutes)</label>
        <input type="number" name="duration_minutes" min="15" max="720" step="5"
            class="w-full border rounded p-2 disabled:bg-gray-100"
            value="{{ old('duration_minutes', $shift->duration_minutes ?? 90) }}" @disabled($shift)>
    </div>
</div>
@error('start_time')
<p class="text-red-600 text-sm">{{ $message }}</p> @enderror
@error('duration_minutes')
<p class="text-red-600 text-sm">{{ $message }}</p> @enderror

@if ($shift)
    <p class="text-sm text-gray-500 mt-1 mb-4">
        Ends at {{ $shift->endLabel() }}. Start time and duration can't be changed.
        To change the schedule, disable this shift and create a new one.
    </p>
@else
    <div class="mb-4"></div>
@endif

<div class="mb-6">
    <label class="inline-flex items-center">
        <input type="checkbox" name="is_enabled" value="1" @checked(old('is_enabled', $shift->is_enabled ?? true))>
        <span class="ml-2">Enabled</span>
    </label>
    @error('is_enabled')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>