<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::where('is_active', true)
            ->with('options')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Pilihan form diambil dari layanan dengan type yang sama
        $catalog = [];
        foreach (['grooming', 'vet', 'hotel'] as $type) {
            $layanan = $services->firstWhere('type', $type);
            $catalog[$type] = $layanan
                ? $layanan->options->map(fn ($o) => $o->toCatalog())->values()
                : [];
        }

        return view('services.index', compact('services', 'catalog'));
    }
}