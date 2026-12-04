<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin diambil dari .env, jangan hardcode password di repo.
        User::updateOrCreate(
            ['username' => env('ADMIN_USERNAME', 'admin')],
            [
                'name' => 'Admin',
                'email' => env('ADMIN_EMAIL', 'admin@example.com'),
                'password' => env('ADMIN_PASSWORD', 'ganti-password-ini'),
            ]
        );

        $this->call([
            TitikEvakuasiSeeder::class,
            TitikKumpulSeeder::class,
            ZonaBahayaSeeder::class,
            JalurEvakuasiSeeder::class,
        ]);
    }
}