<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Lunch 1', '13:00', 90, true],
            ['Lunch 2', '14:30', 90, true],
            ['Dinner 1', '20:00', 90, true],
            ['Dinner 2', '21:30', 90, true],
            ['Late dinner', '23:00', 120, true],
            ['Old dinner', '21:00', 90, false],
        ] as [$name, $start, $duration, $enabled]) {
            Shift::create(['name' => $name, 'start_time' => $start, 'duration_minutes' => $duration, 'is_enabled' => $enabled]);
        }
    }
}