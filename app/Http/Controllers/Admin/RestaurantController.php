<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function edit()
    {
        $restaurant = Restaurant::firstOrFail();
        return view('admin.restaurant.edit', compact('restaurant'));
    }

    public function update(Request $request)
    {
        $restaurant = Restaurant::firstOrFail();

        $data = $request->validate([
            'closing_day' => 'nullable|integer|between:1,7',
        ]);

        $restaurant->update($data);

        return redirect()->route('admin.restaurant.edit')->with('success', 'Settings saved.');
    }
}