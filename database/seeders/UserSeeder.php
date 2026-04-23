<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Guru A',
            'email' => 'guru@test.com',
            'password' => Hash::make('123456'),
            'role' => 'guru',
        ]);
        User::create([
            'name' => 'Guru B',
            'email' => 'b@test.com',
            'password' => Hash::make('123456'),
            'role' => 'guru',
        ]);
        User::create([
            'name' => 'Guru C',
            'email' => 'c@test.com',
            'password' => Hash::make('123456'),
            'role' => 'guru',
        ]);

        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@test.com',
            'password' => Hash::make('123456'),
            'role' => 'kepsek',
        ]);

        User::create([
            'name' => 'Admin Yayasan',
            'email' => 'admin@test.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);
    }
}