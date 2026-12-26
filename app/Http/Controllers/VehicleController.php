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
        $user = $request->user();
        $isCustomer = ($user->role ?? '') === 'customer';
        $search = $request->query('q');

        $vehicles = Vehicle::with('customer')
            ->when($isCustomer, function ($query) use ($user) {
                $query->whereHas('customer', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('plate_number', 'like', "%{$search}%")
                        ->orWhere('brand_model', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('vehicles.index', compact('vehicles', 'search', 'isCustomer'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $isCustomer = ($user->role ?? '') === 'customer';

        $customers = $isCustomer
            ? Customer::where('user_id', $user->id)->orderBy('name')->get()
            : Customer::orderBy('name')->get();

        return view('vehicles.create', compact('customers', 'isCustomer'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizePlateNumber($request);

        $user = $request->user();
        $isCustomer = ($user->role ?? '') === 'customer';

        $validated = $request->validate([
            'customer_id' => [
                $isCustomer ? 'nullable' : 'required',
                'exists:customers,id',
            ],
            'plate_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'plate_number'),
            ],
            'brand_model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        if ($isCustomer) {
            $ownCustomerId = Customer::where('user_id', $user->id)->value('id');
            abort_if(! $ownCustomerId, 403, 'Akun customer belum terhubung ke data pelanggan.');

            if (! empty($validated['customer_id']) && (int) $validated['customer_id'] !== (int) $ownCustomerId) {
                abort(403, 'Anda tidak berhak mendaftarkan kendaraan untuk pelanggan lain.');
            }

            $validated['customer_id'] = $ownCustomerId;
        }

        Vehicle::create($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function show(Request $request, Vehicle $vehicle)
    {
        $this->authorizeVehicleAccess($request, $vehicle);
        $vehicle->load('customer');

        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Request $request, Vehicle $vehicle)
    {
        $this->authorizeVehicleAccess($request, $vehicle);

        $user = $request->user();
        $isCustomer = ($user->role ?? '') === 'customer';

        $customers = $isCustomer
            ? Customer::where('user_id', $user->id)->orderBy('name')->get()
            : Customer::orderBy('name')->get();

        return view('vehicles.edit', compact('vehicle', 'customers', 'isCustomer'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorizeVehicleAccess($request, $vehicle);
        $this->normalizePlateNumber($request);

        $user = $request->user();
        $isCustomer = ($user->role ?? '') === 'customer';

        $validated = $request->validate([
            'customer_id' => [
                $isCustomer ? 'nullable' : 'required',
                'exists:customers,id',
            ],
            'plate_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'plate_number')->ignore($vehicle->id),
            ],
            'brand_model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        if ($isCustomer) {
            $ownCustomerId = Customer::where('user_id', $user->id)->value('id');
            abort_if(! $ownCustomerId, 403, 'Akun customer belum terhubung ke data pelanggan.');

            if (! empty($validated['customer_id']) && (int) $validated['customer_id'] !== (int) $ownCustomerId) {
                abort(403, 'Anda tidak berhak memindahkan kendaraan ke pelanggan lain.');
            }

            $validated['customer_id'] = $ownCustomerId;
        }

        $vehicle->update($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorizeVehicleAccess($request, $vehicle);
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }

    private function authorizeVehicleAccess(Request $request, Vehicle $vehicle): void
    {
        $user = $request->user();

        if (($user->role ?? '') === 'customer') {
            $vehicle->loadMissing('customer');
            abort_if(
                (int) optional($vehicle->customer)->user_id !== (int) $user->id,
                403,
                'Anda tidak berhak mengakses kendaraan ini.'
            );
        }
    }

    private function normalizePlateNumber(Request $request): void
    {
        $plate = preg_replace('/\s+/', ' ', trim((string) $request->input('plate_number')));

        $request->merge([
            'plate_number' => strtoupper((string) $plate),
        ]);
    }
}
