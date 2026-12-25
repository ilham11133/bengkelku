<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class ServiceHistoryController extends Controller
{
    public function index(Request $request)
    {
        $plate = strtoupper(trim((string) $request->query('plate', '')));

        $vehicle = null;
        $vehicles = collect();

        if ($plate !== '') {
            $normalized = str_replace(' ', '', $plate);

            $vehicles = Vehicle::query()
                ->with(['customer'])
                ->withCount('workOrders')
                ->whereRaw("REPLACE(UPPER(plate_number), ' ', '') LIKE ?", ["%{$normalized}%"])
                ->orderBy('plate_number')
                ->get();

            $vehicle = $vehicles->firstWhere(
                fn ($item) => str_replace(' ', '', strtoupper($item->plate_number)) === $normalized
            ) ?? $vehicles->first();

            if ($vehicle) {
                $vehicle->load([
                    'customer',
                    'workOrders' => function ($query) {
                        $query->with(['serviceType', 'items'])
                            ->latest('completed_at')
                            ->latest('created_at');
                    },
                ]);
            }
        }

        return view('service-history.index', compact('plate', 'vehicle', 'vehicles'));
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load([
            'customer',
            'workOrders' => function ($query) {
                $query->with(['serviceType', 'items'])
                    ->latest('completed_at')
                    ->latest('created_at');
            },
        ]);

        return view('service-history.show', compact('vehicle'));
    }
}
