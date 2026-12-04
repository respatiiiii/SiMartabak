<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'pemilik@simartabak.test'],
            [
                'name' => 'Pemilik Martabak',
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'staf@simartabak.test'],
            [
                'name' => 'Staf Kasir',
                'password' => Hash::make('password123'),
                'role' => 'staf',
                'is_active' => true,
            ]
        );
    }
}