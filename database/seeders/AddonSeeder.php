<?php

namespace Database\Seeders;

use App\Models\Addon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddonSeeder extends Seeder
{
    public function run(): void
    {
        $addons = [
            ['name_addon' => 'Сыр', 'category_id' => 1],
            ['name_addon' => 'Лук', 'category_id' => 1],
            ['name_addon' => 'Помидоры', 'category_id' => 1],
            ['name_addon' => 'Ванильный сироп', 'category_id' => 2],
            ['name_addon' => 'Карамельный сироп', 'category_id' => 2],
            ['name_addon' => 'Шоколадный сироп', 'category_id' => 2],
            ['name_addon' => 'Вишнёвое варенье', 'category_id' => 3],
            ['name_addon' => 'Клубничное варенье', 'category_id' => 3],
            ['name_addon' => 'Малиновое варенье', 'category_id' => 3],
            ['name_addon' => 'Сырный соус', 'category_id' => 4],
            ['name_addon' => 'Соус карри', 'category_id' => 4],
            ['name_addon' => 'Томатный соус', 'category_id' => 4],
        ];

        foreach ($addons as $addon) {
            Addon::firstOrCreate([
                'name_addon' => $addon['name_addon'],
                'category_id' => $addon['category_id']
            ]);
        }
    }
}
