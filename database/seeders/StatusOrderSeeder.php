<?php

namespace Database\Seeders;

use App\Models\StatusOrder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusOrderSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['В обработке', 'На кухне', 'Готов к выдаче', 'Выдан'];

        foreach ($statuses as $status) {
            StatusOrder::firstOrCreate(['status_name' => $status]);
        }
    }
}
