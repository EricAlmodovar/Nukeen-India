<div class="mb-4">
    <label class="block mb-1">Category</label>
    <select name="category_id" class="w-full border rounded p-2">
        <option value="">-- select --</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('category_id', $dish->category_id ?? '') == $cat->id)>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Name</label>
    <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $dish->name ?? '') }}">
    @error('name')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Description</label>
    <textarea name="description" rows="3"
        class="w-full border rounded p-2">{{ old('description', $dish->description ?? '') }}</textarea>
    @error('description')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Price (€)</label>
    <input type="number" step="0.01" min="0" name="price" class="w-full border rounded p-2"
        value="{{ old('price', $dish->price ?? '') }}">
    @error('price')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Allergens</label>
    <div class="flex flex-wrap gap-3">
        @foreach ($allergens as $allergen)
            <label class="inline-flex items-center">
                <input type="checkbox" name="allergens[]" value="{{ $allergen->id }}" @checked(in_array($allergen->id, old('allergens', isset($dish) && $dish ? $dish->allergens->pluck('id')->toArray() : [])))>
                <span class="ml-1">{{ $allergen->name }}</span>
            </label>
        @endforeach
    </div>
    @error('allergens')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Image</label>
    <input type="file" name="image" accept="image/*">
    @if (isset($dish) && $dish && $dish->image)
        <img src="{{ asset('storage/' . $dish->image) }}" class="mt-2 h-24 rounded">
        <p class="text-xs text-gray-500 mt-1">Uploading a new file replaces this one.</p>
    @endif
    @error('image')
    <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>