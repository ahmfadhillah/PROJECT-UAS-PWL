<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::where('is_active', true)
            ->orderBy('type')
            ->orderBy('id')
            ->get();

        $typeMap = [
            'grooming' => 'grooming',
            'vet' => 'clinic',
            'hotel' => 'boarding',
        ];

        $catalog = [];
        foreach ($typeMap as $tab => $dbType) {
            $catalog[$tab] = $services
                ->where('type', $dbType)
                ->map(fn (Service $service) => [
                    'id' => $service->id,
                    'name' => $service->name,
                    'note' => $service->price_unit,
                    'price' => (int) round((float) $service->price),
                    'small' => (int) round((float) $service->price),
                    'big' => (int) round((float) $service->price),
                    'normal' => null,
                ])
                ->values();
        }

        return view('services.index', compact('services', 'catalog'));
    }
}