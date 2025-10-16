<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function getAvailableSlots(Service $service, string $date): array
    {
        $dateObj = Carbon::parse($date);
        if ($dateObj->isSunday()) {
            return [
                'slots' => [],
                'message' => 'В воскресенье бронирование недоступно',
            ];
        }
        $workStart = $dateObj->copy()->setTime(10, 0, 0);
        $workEnd = $dateObj->copy()->setTime(20, 0, 0);
        $totalDuration = $service->duration + 30;
        $allSlots = [];
        $currentSlot = $workStart->copy();
        while ($currentSlot->copy()->addMinutes($totalDuration) <= $workEnd) {
            $allSlots[] = $currentSlot->format('H:i');
            $currentSlot->addMinutes(30);
        }
        $existingBookings = Booking::where('service_id', $service->id)
            ->where('status', 'active')
            ->whereDate('start_time', $dateObj)
            ->get(['start_time', 'end_time']);
        $availableSlots = array_filter($allSlots, function ($slot) use ($dateObj, $totalDuration, $existingBookings) {
            $slotStart = Carbon::parse($dateObj->format('Y-m-d') . ' ' . $slot);
            $slotEnd = $slotStart->copy()->addMinutes($totalDuration);
            foreach ($existingBookings as $booking) {
                $bookingStart = Carbon::parse($booking->start_time);
                $bookingEnd = Carbon::parse($booking->end_time);
                if ($slotStart < $bookingEnd && $slotEnd > $bookingStart) {
                    return false;
                }
            }
            return true;
        });
        return [
            'slots' => array_values($availableSlots),
            'date' => $dateObj->format('Y-m-d'),
            'service' => [
                'id' => $service->id,
                'name' => $service->name,
                'duration' => $service->duration,
            ],
        ];
    }

    public function createBooking(array $data): Booking
    {
        $service = Service::findOrFail($data['service_id']);
        $startTime = Carbon::parse($data['date'] . ' ' . $data['time']);
        if ($startTime->isSunday()) {
            throw ValidationException::withMessages([
                'date' => 'В воскресенье бронирование недоступно',
            ]);
        }
        $workStart = $startTime->copy()->setTime(10, 0, 0);
        $workEnd = $startTime->copy()->setTime(20, 0, 0);
        $totalDuration = $service->duration + 30;
        $endTime = $startTime->copy()->addMinutes($totalDuration);
        if ($startTime < $workStart || $endTime > $workEnd) {
            throw ValidationException::withMessages([
                'time' => 'Бронирование возможно только с 10:00 до 20:00 МСК',
            ]);
        }
        try {
            DB::beginTransaction();
            $conflictingBooking = Booking::where('service_id', $service->id)
                ->where('status', 'active')
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>', $startTime);
                    })->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>=', $endTime);
                    })->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '>=', $startTime)
                          ->where('end_time', '<=', $endTime);
                    });
                })
                ->lockForUpdate()
                ->first();
            if ($conflictingBooking) {
                DB::rollBack();
                throw ValidationException::withMessages([
                    'time' => 'Выбранное время уже занято. Пожалуйста, выберите другой слот.',
                ]);
            }
            $booking = Booking::create([
                'service_id' => $service->id,
                'client_name' => $data['client_name'],
                'client_phone' => $data['client_phone'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => 'active',
            ]);
            DB::commit();
            return $booking;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
