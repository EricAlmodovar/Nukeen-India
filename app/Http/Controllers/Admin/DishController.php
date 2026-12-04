<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Allergen;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $dishes = Dish::with('category')->orderBy('name')->get();
    return view('admin.dishes.index', compact('dishes'));
}

public function create()
{
    return view('admin.dishes.create', [
        'categories' => Category::orderBy('sort_order')->get(),
        'allergens'  => Allergen::orderBy('name')->get(),
    ]);
}

public function store(Request $request)
{
    $data = $request->validate([
        'category_id'  => 'required|exists:categories,id',
        'name'         => 'required|string|max:255',
        'description'  => 'nullable|string',
        'price'        => 'required|numeric|min:0',
        'image'        => 'nullable|image|max:2048',
        'allergens'    => 'array',
        'allergens.*'  => 'exists:allergens,id',
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('dishes', 'public');
    }

    $dish = Dish::create($data);
    $dish->allergens()->sync($request->input('allergens', []));

    return redirect()->route('admin.dishes.index')->with('success', 'Dish created.');
}

public function edit(Dish $dish)
{
    return view('admin.dishes.edit', [
        'dish'       => $dish,
        'categories' => Category::orderBy('sort_order')->get(),
        'allergens'  => Allergen::orderBy('name')->get(),
    ]);
}

public function update(Request $request, Dish $dish)
{
    $data = $request->validate([ /* lo mismo que en store */ ]);

    if ($request->hasFile('image')) {
        if ($dish->image) {
            Storage::disk('public')->delete($dish->image);
        }
        $data['image'] = $request->file('image')->store('dishes', 'public');
    }

    $dish->update($data);
    $dish->allergens()->sync($request->input('allergens', []));

    return redirect()->route('admin.dishes.index')->with('success', 'Dish updated.');
}

public function destroy(Dish $dish)
{
    if ($dish->image) {
        Storage::disk('public')->delete($dish->image);
    }
    $dish->delete();

    return redirect()->route('admin.dishes.index')->with('success', 'Dish deleted.');
}
}
