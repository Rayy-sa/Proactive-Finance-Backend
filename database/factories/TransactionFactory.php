<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Category;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        // Kita asumsikan data dummy untuk expense agar simulasi berjalan
        return [
            'user_id' => User::factory(),
            'category_id' => Category::where('type', 'expense')->inRandomOrder()->first()->id ?? Category::factory(),
            'amount' => $this->faker->randomFloat(2, 10000, 500000), // Antara 10rb - 500rb
            'transaction_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'description' => $this->faker->sentence(3),
            'is_anomaly' => $this->faker->boolean(5), // 5% kemungkinan anomali
        ];
    }
}
