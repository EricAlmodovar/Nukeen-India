<x-public-layout :restaurant="$restaurant">
    <div class="max-w-xl mx-auto px-6 py-16">
        <p class="text-xs uppercase tracking-widest text-amber-700">Step 2 of 2</p>
        <h1 class="text-4xl mt-2 mb-8" style="font-family: 'Fraunces', serif;">Almost there</h1>

        <div class="mb-8 p-5 bg-stone-100 rounded-lg">
            <p class="font-medium">Good news — we have a table for you.</p>
            <p class="text-stone-600 mt-1">
                {{ \Carbon\Carbon::parse($pending['date'])->format('l, j F Y') }}<br>
                {{ $shift->name }} · {{ $shift->startLabel() }} – {{ $shift->endLabel() }}<br>
                {{ $pending['guests'] }} {{ $pending['guests'] == 1 ? 'guest' : 'guests' }}
            </p>
            <a href="{{ route('reservations.create') }}"
                class="text-sm text-amber-700 underline mt-2 inline-block">Change</a>
        </div>

        <form action="{{ route('reservations.store') }}" method="POST" class="space-y-5">
            @csrf

            @if ($user)
                <p class="text-sm text-stone-500">We've filled in your details from your profile.</p>
            @endif

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user?->name) }}"
                        class="w-full border border-stone-300 rounded p-2">
                    @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block mb-1 font-medium">Lastname</label>
                    <input type="text" name="lastname" value="{{ old('lastname', $user?->lastname) }}"
                        class="w-full border border-stone-300 rounded p-2">
                    @error('lastname')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user?->email) }}"
                    class="w-full border border-stone-300 rounded p-2">
                @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Phone</label>
                <input type="tel" name="phone" value="{{ old('phone', $user?->phone) }}"
                    class="w-full border border-stone-300 rounded p-2">
                @error('phone')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="w-full py-3 bg-amber-500 text-stone-900 font-medium rounded-full hover:bg-amber-400 transition">
                Confirm reservation
            </button>
        </form>
    </div>
</x-public-layout>