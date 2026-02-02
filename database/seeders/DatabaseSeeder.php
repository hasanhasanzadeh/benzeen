<?php

namespace Database\Seeders;

use App\Models\Tank;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'بەڕێوەبەر',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        Tank::create([
            'name' => 'مخزەنی بنزین ١',
            'fuel_type' => 'بنزین',
            'capacity' => 10000,
            'current_quantity' => 5000,
            'min_threshold' => 500,
            'is_active' => true,
        ]);
    }
}
