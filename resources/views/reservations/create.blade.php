<x-public-layout :restaurant="$restaurant">
    <div class="max-w-xl mx-auto px-6 py-16">
        <p class="text-xs uppercase tracking-widest text-amber-700">Step 1 of 2</p>
        <h1 class="text-4xl mt-2 mb-8" style="font-family: 'Fraunces', serif;">Book a table</h1>

        @error('availability')
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded">{{ $message }}</div>
        @enderror

        @if ($shifts->isEmpty())
            <p class="text-stone-500">Reservations are not available right now.</p>
        @else
            <form action="{{ route('reservations.check') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block mb-1 font-medium">Date</label>
                    <input type="date" name="date" min="{{ now()->toDateString() }}"
                        value="{{ old('date', now()->addDay()->toDateString()) }}"
                        class="w-full border border-stone-300 rounded p-2">
                    @if ($restaurant->closingDayName())
                        <p class="text-sm text-stone-500 mt-1">We're closed on {{ $restaurant->closingDayName() }}s.</p>
                    @endif
                    @error('date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Shift</label>
                    <select name="shift_id" class="w-full border border-stone-300 rounded p-2">
                        @foreach ($shifts as $shift)
                            <option value="{{ $shift->id }}" @selected(old('shift_id') == $shift->id)>
                                {{ $shift->name }} · {{ $shift->startLabel() }} – {{ $shift->endLabel() }}
                            </option>
                        @endforeach
                    </select>
                    @error('shift_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Guests</label>
                    <input type="number" name="guests" min="1" max="20" value="{{ old('guests', 2) }}"
                        class="w-full border border-stone-300 rounded p-2">
                    @error('guests')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 bg-stone-900 text-stone-50 rounded-full hover:bg-stone-700 transition">
                    Check availability
                </button>
            </form>
        @endif
    </div>
</x-public-layout>