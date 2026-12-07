<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun admin awal. GANTI password ini setelah login pertama.
        $admin = User::firstOrNew(['email' => 'admin@cocopetshop.test']);
        $admin->forceFill([
            'name' => 'Admin Coco Petshop',
            'password' => 'password',
            'role' => 'admin',
        ])->save();

        $this->call(PetshopSeeder::class);
    }
}
