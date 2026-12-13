<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurant;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Restaurant::create([
            'name' => 'Nukeen India',
            'cuisine_type' => 'Dañina',
            'description' => 'Comida India donde dejamos una parte de nosotros en la comida.',
            'address' => 'Avenida Paisos Catalans 47, Salt',
            'phone' => '722652005',
            'email' => 'info@nukeenindia.pls',
            'opening_hours' => "Tue–Sat: 13:00–16:00, 20:00–23:30\nSun: 13:00–16:00\nMon: closed",
            'closing_day' => 1,
        ]);
    }
}
