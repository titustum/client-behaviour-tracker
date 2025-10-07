<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Staff User',
            'email' => 'staff@mail.com',
            'role' => 'staff',
            'password' => 'password',
        ]);

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@mail.com',
            'role' => 'admin',
            'password' => 'password',
        ]);
    }
}
