<div class="mb-4">
    <label class="block mb-1">Name</label>
    <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $category->name ?? '') }}">
    @error('name')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Description</label>
    <textarea name="description"
        class="w-full border rounded p-2">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Sort order</label>
    <input type="number" name="sort_order" class="w-full border rounded p-2"
        value="{{ old('sort_order', $category->sort_order ?? 0) }}">
    @error('sort_order')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Category</label>
    <select name="category_id" class="w-full border rounded p-2">
        <option value="">-- select --</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}"
                @selected(old('category_id', $dish->category_id ?? '') == $cat->id)>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Allergens</label>
    @foreach ($allergens as $allergen)
        <label class="inline-flex items-center mr-4">
            <input type="checkbox" name="allergens[]" value="{{ $allergen->id }}"
                @checked(in_array($allergen->id, old('allergens', $dish?->allergens->pluck('id')->toArray() ?? [])))>
            <span class="ml-1">{{ $allergen->name }}</span>
        </label>
    @endforeach
</div>

<div class="mb-4">
    <label class="block mb-1">Image</label>
    <input type="file" name="image">
    @if (!empty($dish?->image))
        <img src="{{ asset('storage/' . $dish->image) }}" class="mt-2 h-24">
    @endif
    @error('image') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>