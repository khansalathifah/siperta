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
            ['email' => 'admin@admin.univ.id'],
            ['name' => 'Admin SIPERTA', 'password' => Hash::make('admin123')]
        );

        User::updateOrCreate(
            ['email' => 'dosen@dosen.univ.id'],
            ['name' => 'Dosen Pembimbing', 'password' => Hash::make('dosen123')]
        );

        User::updateOrCreate(
            ['email' => 'mhs@student.univ.id'],
            ['name' => 'Khansa Lathifah', 'password' => Hash::make('mhs123')]
        );
    }
}