<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Dishes</h1>
            <a href="{{ route('admin.dishes.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New dish</a>
        </div>

        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="border-b">
                    <th class="p-3 text-left">Image</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Category</th>
                    <th class="p-3 text-left">Price</th>
                    <th class="p-3 text-left">Allergens</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dishes as $dish)
                    <tr class="border-b">
                        <td class="p-3">
                            @if ($dish->image)
                                <img src="{{ asset('storage/' . $dish->image) }}" class="h-12 w-12 object-cover rounded">
                            @else
                                <span class="text-gray-400 text-sm">—</span>
                            @endif
                        </td>
                        <td class="p-3">{{ $dish->name }}</td>
                        <td class="p-3">{{ $dish->category->name }}</td>
                        <td class="p-3">{{ number_format($dish->price, 2) }} €</td>
                        <td class="p-3 text-sm text-gray-600">
                            {{ $dish->allergens->pluck('name')->join(', ') ?: '—' }}
                        </td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.dishes.edit', $dish) }}" class="text-blue-600">Edit</a>

                            <form action="{{ route('admin.dishes.destroy', $dish) }}" method="POST" class="inline"
                                onsubmit="return confirm('Delete this dish?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 ml-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-3 text-gray-500">No dishes yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>