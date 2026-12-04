<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Category;

class PublicController extends Controller
{
    public function home()
    {
        $restaurant = Restaurant::first();
        return view('public.home', compact('restaurant'));
    }

    public function menu()
    {
        $restaurant = Restaurant::first();

        $categories = Category::with('dishes.allergens')
            ->orderBy('sort_order')
            ->get();

        return view('public.menu', compact('restaurant', 'categories'));
    }
}
