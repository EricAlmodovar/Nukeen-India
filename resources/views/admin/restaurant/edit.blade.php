<x-app-layout>
    <div class="max-w-xl mx-auto py-8 px-4">

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <h1 class="text-2xl font-bold mb-4">Restaurant settings</h1>

        <form action="{{ route('admin.restaurant.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block mb-1">Weekly closing day</label>
                <select name="closing_day" class="w-full border rounded p-2">
                    <option value="">Open every day</option>
                    @foreach (\App\Models\Restaurant::DAYS as $number => $name)
                        <option value="{{ $number }}" @selected(old('closing_day', $restaurant->closing_day) == $number)>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-sm text-gray-500 mt-1">No reservations can start on this day.</p>
                @error('closing_day')
                <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
        </form>
    </div>
</x-app-layout>