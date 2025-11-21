<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gudang',
                'email' => 'gudang@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'gudang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
