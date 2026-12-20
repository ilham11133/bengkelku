<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sparepart::with('supplier')->latest();

        if ($request->boolean('critical')) {
            $query->criticalStock();
        }

        $spareparts = $query->paginate(10)->withQueryString();
        $criticalCount = Sparepart::criticalStock()->count();

        return view('inventory.spareparts.index', compact('spareparts', 'criticalCount'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();

        return view('inventory.spareparts.create', compact('suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'code' => ['nullable', 'string', 'max:100', 'unique:spareparts,code'],
            'name' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        Sparepart::create($validated);

        return redirect()
            ->route('inventory.spareparts.index')
            ->with('success', 'Sparepart berhasil ditambahkan.');
    }

    public function show(Sparepart $sparepart): View
    {
        $sparepart->load('supplier');

        return view('inventory.spareparts.show', compact('sparepart'));
    }

    public function edit(Sparepart $sparepart): View
    {
        $suppliers = Supplier::orderBy('name')->get();

        return view('inventory.spareparts.edit', compact('sparepart', 'suppliers'));
    }

    public function update(Request $request, Sparepart $sparepart): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'code' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('spareparts', 'code')->ignore($sparepart->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $sparepart->update($validated);

        return redirect()
            ->route('inventory.spareparts.index')
            ->with('success', 'Sparepart berhasil diperbarui.');
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        $sparepart->delete();

        return redirect()
            ->route('inventory.spareparts.index')
            ->with('success', 'Sparepart berhasil dihapus.');
    }
}
