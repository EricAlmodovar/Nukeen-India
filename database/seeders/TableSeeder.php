<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['T1', 'Window', 1, 2],
            ['T2', 'Main room', 2, 4],
            ['T3', 'Main room', 2, 4],
            ['T4', 'Main room', 4, 6],
            ['T5', 'Terrace', 6, 8],
        ] as [$name, $location, $min, $max]) {
            Table::create(['name' => $name, 'location' => $location, 'min_capacity' => $min, 'max_capacity' => $max]);
        }
    }
}