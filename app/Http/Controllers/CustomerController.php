<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isCustomer = ($user->role ?? '') === 'customer';
        $search = trim((string) $request->query('q', ''));

        $query = Customer::query()->withCount('vehicles')->latest();

        if ($isCustomer) {
            $query->where('user_id', $user->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('customers.index', [
            'customers' => $customers,
            'isCustomer' => $isCustomer,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ]);

        $customer = Customer::create($validated);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Data customer berhasil ditambahkan.');
    }

    public function show(Request $request, Customer $customer): View
    {
        $this->authorizeCustomerAccess($request, $customer);
        $customer->load(['vehicles.workOrders', 'user']);

        return view('customers.show', [
            'customer' => $customer,
        ]);
    }

    public function edit(Request $request, Customer $customer): View
    {
        $this->authorizeCustomerAccess($request, $customer);

        return view('customers.edit', [
            'customer' => $customer,
        ]);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $this->authorizeCustomerAccess($request, $customer);

        $isCustomer = ($request->user()->role ?? '') === 'customer';

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ];

        if (! $isCustomer) {
            $rules['user_id'] = ['nullable', 'exists:users,id'];
        }

        $validated = $request->validate($rules);
        $customer->update($validated);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Request $request, Customer $customer): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data customer berhasil dihapus.');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_if(($request->user()->role ?? '') === 'customer', 403, 'Akses ditolak.');
    }

    private function authorizeCustomerAccess(Request $request, Customer $customer): void
    {
        $user = $request->user();

        if (($user->role ?? '') === 'customer' && (int) $customer->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak berhak mengakses data customer ini.');
        }
    }
}
