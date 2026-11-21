<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Классическая шаурма', 'Кофе', 'Десерты', 'Закуски', 'Соки'];

        foreach ($categories as $category) {
            Category::firstOrCreate(['category_name' => $category]);
        }
    }
}
