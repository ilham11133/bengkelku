<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $serviceTypes = ServiceType::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('service-types.index', compact('serviceTypes', 'search'));
    }

    public function create()
    {
        return view('service-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'integer', 'min:0'],
        ]);

        ServiceType::create($validated);

        return redirect()
            ->route('service-types.index')
            ->with('success', 'Jenis jasa servis berhasil ditambahkan.');
    }

    public function show(ServiceType $serviceType)
    {
        return redirect()->route('service-types.edit', $serviceType);
    }

    public function edit(ServiceType $serviceType)
    {
        return view('service-types.edit', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'integer', 'min:0'],
        ]);

        $serviceType->update($validated);

        return redirect()
            ->route('service-types.index')
            ->with('success', 'Jenis jasa servis berhasil diperbarui.');
    }

    public function destroy(ServiceType $serviceType)
    {
        $serviceType->delete();

        return redirect()
            ->route('service-types.index')
            ->with('success', 'Jenis jasa servis berhasil dihapus.');
    }
}
