<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin54321'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@gmail.com'],
            [
                'name' => 'Siswa',
                'password' => Hash::make('siswa54321'),
                'role' => 'siswa',
            ]
        );

            User::updateOrCreate(
                ['email' => 'ajii@gmail.com'],
                [
                    'name' => 'Muhammad Aji Saputra',
                    'password' => Hash::make('ajii54321'),
                    'role' => 'siswa',
                ]
            );
    }
}
