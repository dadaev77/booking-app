<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\ServiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    protected ServiceService $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    /**
     * Отобразить список всех услуг
     */
    public function index()
    {
        $services = $this->serviceService->getAllServices();
        return Inertia::render('Booking/Index', [
            'services' => $services,
        ]);
    }

    /**
     * Получить информацию о конкретной услуге
     */
    public function show(Service $service)
    {
        $data = $this->serviceService->getServiceInfo($service);
        return response()->json($data);
    }
}
