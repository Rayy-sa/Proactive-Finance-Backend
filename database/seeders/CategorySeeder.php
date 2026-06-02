<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Gaji', 'type' => 'income', 'color_hex' => '#10b981'],
            ['name' => 'Makanan', 'type' => 'expense', 'color_hex' => '#f59e0b'],
            ['name' => 'Transportasi', 'type' => 'expense', 'color_hex' => '#3b82f6'],
            ['name' => 'Hiburan', 'type' => 'expense', 'color_hex' => '#8b5cf6'],
            ['name' => 'Belanja', 'type' => 'expense', 'color_hex' => '#ec4899'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
