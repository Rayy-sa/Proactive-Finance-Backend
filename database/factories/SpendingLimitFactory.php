<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class SpendingLimitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'daily_limit' => 200000,
            'monthly_limit' => 5000000,
            'alert_thresholds' => json_encode([80, 90, 100]),
        ];
    }
}
