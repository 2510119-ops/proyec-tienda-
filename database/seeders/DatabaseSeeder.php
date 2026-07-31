<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kdls.com'],
            [
                'name' => 'Admin KDLS',
                'password' => bcrypt('password'),
                'is_admin' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'cliente@kdls.com'],
            [
                'name' => 'Cliente Demo',
                'password' => bcrypt('password'),
            ]
        );

        if (Product::count() < 6) {
            Product::factory()->count(6 - Product::count())->create();
        }
    }
}
