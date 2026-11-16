<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['работает', 'уволен'];

        foreach ($statuses as $status) {
            Status::firstOrCreate(['status_name' => $status]);
        }
    }
}
