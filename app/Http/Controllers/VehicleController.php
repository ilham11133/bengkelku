<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $vehicles = Vehicle::with('customer')
            ->when($search, function ($query) use ($search) {
                $query->where('plate_number', 'like', "%{$search}%")
                    ->orWhere('brand_model', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('vehicles.index', compact('vehicles', 'search'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        return view('vehicles.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizePlateNumber($request);

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'plate_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'plate_number'),
            ],
            'brand_model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        Vehicle::create($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load('customer');
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $customers = Customer::orderBy('name')->get();
        return view('vehicles.edit', compact('vehicle', 'customers'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $this->normalizePlateNumber($request);

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'plate_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'plate_number')->ignore($vehicle->id),
            ],
            'brand_model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        $vehicle->update($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }

    private function normalizePlateNumber(Request $request): void
    {
        $plate = preg_replace('/\s+/', ' ', trim((string) $request->input('plate_number')));

        $request->merge([
            'plate_number' => strtoupper((string) $plate),
        ]);
    }
}