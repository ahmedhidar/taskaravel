<?php

namespace Database\Seeders;

use App\Models\Admin;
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

    // Create 1 admin
    Admin::factory()->create([
        'name' => 'Admin User',
        'email' => 'ahmedheedar@gmail.com',
        'password' => bcrypt('password123'),
    ]);

    // Create 1 normal user
    User::factory()->create([
        'name' => 'Normal User',
        'email' => 'user@example.com',
        'password' => bcrypt('password123'),
    ]);
    }
}
