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
        // Único administrador de la tienda. Cualquier otra cuenta (registro
        // normal o Google) se crea/mantiene como usuario estándar.
        $admin = User::updateOrCreate(
            ['email' => '2510119@upt.edu.mx'],
            [
                'name' => 'Kevin Daniel Lozada Saldivar',
                'password' => bcrypt('Kdls#2026Admin!'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Degradar a usuario estándar cualquier otra cuenta que tuviera
        // is_admin en true (p. ej. el admin demo anterior).
        User::where('email', '!=', $admin->email)
            ->where('is_admin', true)
            ->update(['is_admin' => false]);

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
