<?php

namespace Modules\Main\Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Hash;
use Illuminate\Database\Seeder;
use Modules\Main\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Abdallah Zaghloul',
            'email' => '3bdallahzaghloul@gmail.com',
            'password' => 'Password-1234',
        ]);
    }
}
