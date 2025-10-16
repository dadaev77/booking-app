<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Поездка на квадроцикле',
                'duration' => 30,
                'description' => 'Поездка на квадроцикле 30 минут',
            ],
            [
                'name' => 'Поездка на квадроцикле',
                'duration' => 60,
                'description' => 'Поездка на квадроцикле 60 минут',
            ],
            [
                'name' => 'Тур на эндуро',
                'duration' => 60,
                'description' => 'Тур на эндуро 60 минут',
            ],
            [
                'name' => 'Тур на эндуро',
                'duration' => 120,
                'description' => 'Тур на эндуро 120 минут',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }

}
