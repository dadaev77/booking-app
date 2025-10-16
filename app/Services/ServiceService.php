<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Collection;

class ServiceService
{
    public function getAllServices(): Collection
    {
        return Service::all()->groupBy('name')->map(function ($group) {
            return [
                'name' => $group->first()->name,
                'description' => $group->first()->description,
                'variants' => $group->map(function ($service) {
                    return [
                        'id' => $service->id,
                        'duration' => $service->duration,
                    ];
                })->values(),
            ];
        })->values();
    }

    public function getServiceInfo(Service $service): array
    {
        return [
            'service' => $service,
        ];
    }
}
