<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Dish;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $starters = Category::create(['name' => 'Entrantes', 'sort_order' => 1]);
        $mains    = Category::create(['name' => 'Platos principales', 'sort_order' => 2]);
        $desserts = Category::create(['name' => 'Postres', 'sort_order' => 3]);
        $drinks   = Category::create(['name' => 'Bebidas', 'sort_order' => 4]);

        $dish = Dish::create([
            'category_id' => $starters->id,
            'name' => 'Pan Tostado',
            'description' => 'Pan tostado a fuego lento con leña',
            'price' => 0.99,
        ]);
        $dish->allergens()->attach([1]);
    }
}
