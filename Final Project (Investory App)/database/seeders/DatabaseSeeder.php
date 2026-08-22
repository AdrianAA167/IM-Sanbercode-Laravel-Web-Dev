<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Membuat 1 akun admin dan 1 akun staff untuk keperluan testing/demo.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Investory',
            'email'    => 'admin@investory.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Staff Investory',
            'email'    => 'staff@investory.test',
            'password' => Hash::make('password'),
            'role'     => 'staff',
        ]);
    }
}
