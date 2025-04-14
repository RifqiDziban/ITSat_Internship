<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
{
    DB::table('users')->insert([
        [
            'name' => 'Opal',
            'email' => 'opal@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('0p0p0p0p0p'),
            'role' => 'admin',
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'imel',
            'email' => 'imel@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('+_)(0987POIUlkjh'),
            'role' => 'user',
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}

}
