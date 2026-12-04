<x-public-layout :restaurant="$restaurant">
    <div class="max-w-3xl mx-auto px-4 py-16 text-center">
        <p class="uppercase tracking-widest text-sm text-stone-500">{{ $restaurant->cuisine_type }}</p>
        <h1 class="text-5xl font-bold mt-2">{{ $restaurant->name }}</h1>
        <p class="mt-6 text-lg leading-relaxed">{{ $restaurant->description }}</p>

        <a href="{{ route('menu') }}" class="inline-block mt-8 px-6 py-3 bg-stone-800 text-white rounded">See the
            menu</a>
    </div>

    <div class="max-w-3xl mx-auto px-4 pb-16 grid sm:grid-cols-3 gap-6 text-sm">
        <div>
            <h3 class="font-semibold mb-1">Address</h3>
            <p>{{ $restaurant->address }}</p>
        </div>
        <div>
            <h3 class="font-semibold mb-1">Contact</h3>
            <p>{{ $restaurant->phone }}<br>{{ $restaurant->email }}</p>
        </div>
        <div>
            <h3 class="font-semibold mb-1">Opening hours</h3>
            <p class="whitespace-pre-line">{{ $restaurant->opening_hours }}</p>
        </div>
    </div>
</x-public-layout>