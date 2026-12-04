<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Dish;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $starters = Category::create([
            'name' => 'Entrantes',
            'sort_order' => 1
        ]);

        $mains = Category::create([
            'name' => 'Platos principales',
            'sort_order' => 2
        ]);

        $rice = Category::create([
            'name' => 'Arroces',
            'sort_order' => 3
        ]);

        $desserts = Category::create([
            'name' => 'Postres',
            'sort_order' => 4
        ]);

        $drinks = Category::create([
            'name' => 'Bebidas',
            'sort_order' => 5
        ]);

        // ENTRANTES
        Dish::create([
            'category_id' => $starters->id,
            'name' => 'Samosas',
            'description' => 'Empanadillas crujientes rellenas de patata, guisantes y especias',
            'price' => 4.50,
        ]);

        Dish::create([
            'category_id' => $starters->id,
            'name' => 'Onion Bhaji',
            'description' => 'Cebolla especiada rebozada en harina de garbanzo y frita',
            'price' => 5.00,
        ]);

        Dish::create([
            'category_id' => $starters->id,
            'name' => 'Chicken Tikka',
            'description' => 'Trozos de pollo marinados en yogur y especias, cocinados al horno tandoori',
            'price' => 7.50,
        ]);

        Dish::create([
            'category_id' => $starters->id,
            'name' => 'Paneer Tikka',
            'description' => 'Queso paneer marinado con especias y asado al estilo tandoori',
            'price' => 7.00,
        ]);

        // PLATOS PRINCIPALES
        Dish::create([
            'category_id' => $mains->id,
            'name' => 'Chicken Tikka Masala',
            'description' => 'Pollo marinado en especias con salsa cremosa de tomate',
            'price' => 13.50,
        ]);

        Dish::create([
            'category_id' => $mains->id,
            'name' => 'Butter Chicken',
            'description' => 'Pollo en una suave salsa de tomate, mantequilla y nata',
            'price' => 13.90,
        ]);

        Dish::create([
            'category_id' => $mains->id,
            'name' => 'Palak Paneer',
            'description' => 'Queso paneer cocinado en una cremosa salsa de espinacas',
            'price' => 12.50,
        ]);

        Dish::create([
            'category_id' => $mains->id,
            'name' => 'Lamb Rogan Josh',
            'description' => 'Cordero cocinado lentamente en una salsa aromática de especias',
            'price' => 15.90,
        ]);

        Dish::create([
            'category_id' => $mains->id,
            'name' => 'Chana Masala',
            'description' => 'Garbanzos cocinados con tomate, cebolla y especias indias',
            'price' => 11.50,
        ]);

        // ARROCES
        Dish::create([
            'category_id' => $rice->id,
            'name' => 'Chicken Biryani',
            'description' => 'Arroz basmati aromático cocinado con pollo y especias',
            'price' => 13.50,
        ]);

        Dish::create([
            'category_id' => $rice->id,
            'name' => 'Vegetable Biryani',
            'description' => 'Arroz basmati con verduras frescas, hierbas y especias',
            'price' => 11.90,
        ]);

        Dish::create([
            'category_id' => $rice->id,
            'name' => 'Jeera Rice',
            'description' => 'Arroz basmati salteado con comino',
            'price' => 4.00,
        ]);

        // POSTRES
        Dish::create([
            'category_id' => $desserts->id,
            'name' => 'Gulab Jamun',
            'description' => 'Bolitas dulces de leche fritas y bañadas en almíbar aromático',
            'price' => 4.50,
        ]);

        Dish::create([
            'category_id' => $desserts->id,
            'name' => 'Kheer',
            'description' => 'Arroz con leche tradicional indio aromatizado con cardamomo',
            'price' => 4.00,
        ]);

        // BEBIDAS
        Dish::create([
            'category_id' => $drinks->id,
            'name' => 'Mango Lassi',
            'description' => 'Bebida cremosa de yogur y mango',
            'price' => 4.00,
        ]);

        Dish::create([
            'category_id' => $drinks->id,
            'name' => 'Masala Chai',
            'description' => 'Té negro indio con leche y especias aromáticas',
            'price' => 3.00,
        ]);
    }
}
