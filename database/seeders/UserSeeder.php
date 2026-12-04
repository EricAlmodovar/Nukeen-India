<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'surname' => 'Admin',
            'email' => 'admin@restaurant.test',
            'phone' => '600000000',
            'role' => 'admin',
            'password' => Hash::make('admin1234'),
]);

    User::create([
        'name' => 'Laura',
        'surname' => 'Rodriguez Reyes',
        'email' => 'laura@example.test',
        'phone' => '600000001',
        'role' => 'client',
        'password' => Hash::make('client1234'),
]);
    }
}
