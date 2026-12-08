<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\UserRole;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin user',
            'email' => 'admin@example.com',
            'role' => UserRole::Admin,
            'password' => 'password'
        ]);

        User::factory()->create([
            'name' => 'Staff user',
            'email' => 'staff@example.com',
            'role' => UserRole::Staff,
            'password' => 'password'
        ]);

        $this->call([
            CustomerSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class
        ]);
    }
}
