<?php

namespace Database\Seeders;

use App\Models\Point;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PointSeeder extends Seeder
{
    public function run(): void
    {
        $points = [
            ['address' => 'ул.Ленина, 10', 'phone_admin' => "+7 (999) 123-45-67"],
            ['address' => 'ул.Гагарина, 5', 'phone_admin' => "+7 (999) 123-45-68"],
            ['address' => 'ул.Пушкина, 20', 'phone_admin' => "+7 (999) 123-45-69"],
            ['address' => 'ул.Ватутиной, 15', 'phone_admin' => "+7 (999) 123-45-70"],
            ['address' => 'ул.Туполева, 8', 'phone_admin' => "+7 (999) 123-45-71"],
            ['address' => 'ул.Кирова, 12', 'phone_admin' => "+7 (999) 123-45-72"]
        ];

        foreach ($points as $point) {
            Point::firstOrCreate([
                'address' => $point['address'],
                'phone_admin' => $point['phone_admin']
            ]);
        }
    }
}
