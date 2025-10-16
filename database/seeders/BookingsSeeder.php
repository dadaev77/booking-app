<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Получаем услуги
        $quadBike30 = Service::where('name', 'Поездка на квадроцикле')
            ->where('duration', 30)
            ->first();

        $quadBike60 = Service::where('name', 'Поездка на квадроцикле')
            ->where('duration', 60)
            ->first();

        $enduro60 = Service::where('name', 'Тур на эндуро')
            ->where('duration', 60)
            ->first();

        $enduro120 = Service::where('name', 'Тур на эндуро')
            ->where('duration', 120)
            ->first();


        $bookings = [

            [
                'service_id' => $quadBike30->id,
                'client_name' => 'Иван Иванов',
                'client_phone' => '+79001234567',
                'start_time' => Carbon::create(2025, 10, 16, 13, 0, 0),
                'duration' => 30,
            ],
            [
                'service_id' => $quadBike30->id,
                'client_name' => 'Петр Петров',
                'client_phone' => '+79001234568',
                'start_time' => Carbon::create(2025, 10, 16, 16, 0, 0),
                'duration' => 30,
            ],
            [
                'service_id' => $quadBike30->id,
                'client_name' => 'Сидор Сидоров',
                'client_phone' => '+79001234569',
                'start_time' => Carbon::create(2025, 10, 17, 10, 0, 0),
                'duration' => 30,
            ],
            [
                'service_id' => $quadBike30->id,
                'client_name' => 'Алексей Алексеев',
                'client_phone' => '+79001234570',
                'start_time' => Carbon::create(2025, 10, 17, 11, 0, 0),
                'duration' => 30,
            ],
            [
                'service_id' => $quadBike30->id,
                'client_name' => 'Дмитрий Дмитриев',
                'client_phone' => '+79001234571',
                'start_time' => Carbon::create(2025, 10, 17, 13, 0, 0),
                'duration' => 30,
            ],
            [
                'service_id' => $quadBike30->id,
                'client_name' => 'Николай Николаев',
                'client_phone' => '+79001234572',
                'start_time' => Carbon::create(2025, 10, 17, 18, 0, 0),
                'duration' => 30,
            ],


            [
                'service_id' => $quadBike60->id,
                'client_name' => 'Андрей Андреев',
                'client_phone' => '+79001234573',
                'start_time' => Carbon::create(2025, 10, 16, 10, 0, 0),
                'duration' => 60,
            ],

            // Тур на эндуро 60 минут (16.10 в 10:00, 11:30, 18:30)
            [
                'service_id' => $enduro60->id,
                'client_name' => 'Михаил Михайлов',
                'client_phone' => '+79001234574',
                'start_time' => Carbon::create(2025, 10, 16, 10, 0, 0),
                'duration' => 60,
            ],
            [
                'service_id' => $enduro60->id,
                'client_name' => 'Владимир Владимиров',
                'client_phone' => '+79001234575',
                'start_time' => Carbon::create(2025, 10, 16, 11, 30, 0),
                'duration' => 60,
            ],
            [
                'service_id' => $enduro60->id,
                'client_name' => 'Сергей Сергеев',
                'client_phone' => '+79001234576',
                'start_time' => Carbon::create(2025, 10, 16, 18, 30, 0),
                'duration' => 60,
            ],


            [
                'service_id' => $enduro120->id,
                'client_name' => 'Александр Александров',
                'client_phone' => '+79001234577',
                'start_time' => Carbon::create(2025, 10, 17, 14, 0, 0),
                'duration' => 120,
            ],
        ];

        foreach ($bookings as $booking) {

            $endTime = $booking['start_time']->copy()->addMinutes($booking['duration'] + 30);

            Booking::create([
                'service_id' => $booking['service_id'],
                'client_name' => $booking['client_name'],
                'client_phone' => $booking['client_phone'],
                'start_time' => $booking['start_time'],
                'end_time' => $endTime,
                'status' => 'active',
            ]);
        }
    }

}
