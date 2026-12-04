<x-public-layout :restaurant="$restaurant">
    <div class="max-w-3xl mx-auto px-4 py-12">
        <h1 class="text-4xl font-bold mb-10 text-center">Menu</h1>

        @foreach ($categories as $category)
            @if ($category->dishes->count())
                <section class="mb-12">
                    <h2 class="text-2xl font-semibold border-b pb-2 mb-6">{{ $category->name }}</h2>

                    @if ($category->description)
                        <p class="text-stone-500 mb-6">{{ $category->description }}</p>
                    @endif

                    @foreach ($category->dishes as $dish)
                        <article class="flex gap-4 mb-6">
                            @if ($dish->image)
                                <img src="{{ asset('storage/' . $dish->image) }}" class="h-20 w-20 object-cover rounded shrink-0">
                            @endif

                            <div class="flex-1">
                                <div class="flex justify-between items-baseline gap-4">
                                    <h3 class="font-semibold">{{ $dish->name }}</h3>
                                    <span class="font-semibold whitespace-nowrap">{{ number_format($dish->price, 2) }} €</span>
                                </div>

                                <p class="text-stone-600 text-sm mt-1">{{ $dish->description }}</p>

                                @if ($dish->allergens->count())
                                    <p class="text-xs text-stone-500 mt-2">
                                        Allergens: {{ $dish->allergens->pluck('name')->join(', ') }}
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif
        @endforeach
    </div>
</x-public-layout>