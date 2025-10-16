<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\BookingService;
use Illuminate\Http\Request;
use App\Http\Requests\AvailableSlotsRequest;
use App\Http\Requests\StoreBookingRequest;

class BookingController extends Controller
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Получить доступные слоты для услуги на конкретную дату
     */
    public function getAvailableSlots(AvailableSlotsRequest $request, Service $service)
    {
        $result = $this->bookingService->getAvailableSlots($service, $request->date);
        return response()->json($result);
    }

    /**
     * Создать новое бронирование
     */
    public function store(StoreBookingRequest $request)
    {
        $booking = $this->bookingService->createBooking($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Бронирование успешно создано!',
            'booking' => $booking->load('service'),
        ], 201);
    }
}
