<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isCustomer = ($user->role ?? '') === 'customer';

        $plate = strtoupper(trim((string) $request->query('plate', '')));

        $vehicle = null;
        $vehicles = collect();

        if ($plate !== '') {
            $normalized = str_replace(' ', '', $plate);

            $query = Vehicle::query()
                ->with(['customer'])
                ->withCount('workOrders')
                ->whereRaw("REPLACE(UPPER(plate_number), ' ', '') LIKE ?", ["%{$normalized}%"])
                ->orderBy('plate_number');

            if ($isCustomer) {
                $query->whereHas('customer', fn ($q) => $q->where('user_id', $user->id));
            }

            $vehicles = $query->get();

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

        return view('service-history.index', compact('plate', 'vehicle', 'vehicles', 'isCustomer'));
    }

    public function show(Request $request, Vehicle $vehicle): View
    {
        $user = $request->user();

        if (($user->role ?? '') === 'customer') {
            $vehicle->loadMissing('customer');
            abort_if((int) optional($vehicle->customer)->user_id !== (int) $user->id, 403, 'Anda tidak berhak mengakses riwayat kendaraan ini.');
        }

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
