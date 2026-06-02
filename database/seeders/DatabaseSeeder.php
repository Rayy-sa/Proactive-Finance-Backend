<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Transaction;
use App\Models\SpendingLimit;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Categories first
        $this->call(CategorySeeder::class);

        // 2. Create a test user
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'), // password: password
        ]);

        // 3. Create a spending limit for the user
        SpendingLimit::factory()->create([
            'user_id' => $user->id,
        ]);

        // 4. Create 30 dummy transactions for the user
        Transaction::factory(30)->create([
            'user_id' => $user->id,
        ]);
    }
}
