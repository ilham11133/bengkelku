<?php

namespace App\Http\Controllers\Inventory;

use App\Exports\SparepartStockExport;
use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
        $lowStockCount = $criticalCount;

        return view('inventory.spareparts.index', compact('spareparts', 'criticalCount', 'lowStockCount'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();

        return view('inventory.spareparts.create', compact('suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeInput($request);

        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'code' => ['nullable', 'string', 'max:100', 'unique:spareparts,code'],
            'name' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'buy_price' => ['required', 'numeric', 'min:0'],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['price'] = $validated['price'] ?? $validated['sell_price'];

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
        $this->normalizeInput($request, $sparepart);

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
            'buy_price' => ['required', 'numeric', 'min:0'],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['price'] = $validated['price'] ?? $validated['sell_price'];

        $sparepart->update($validated);

        return redirect()
            ->route('inventory.spareparts.index')
            ->with('success', 'Sparepart berhasil diperbarui.');
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        if ($sparepart->purchaseDetails()->exists()) {
            return redirect()
                ->route('inventory.spareparts.index')
                ->with('error', 'Sparepart tidak bisa dihapus karena sudah memiliki riwayat transaksi PO.');
        }

        try {
            $sparepart->delete();
        } catch (QueryException) {
            return redirect()
                ->route('inventory.spareparts.index')
                ->with('error', 'Sparepart tidak bisa dihapus karena masih digunakan pada data lain.');
        }

        return redirect()
            ->route('inventory.spareparts.index')
            ->with('success', 'Sparepart berhasil dihapus.');
    }

    public function export(): BinaryFileResponse
    {
        $filename = 'stok-sparepart-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new SparepartStockExport(), $filename);
    }

    private function normalizeInput(Request $request, ?Sparepart $sparepart = null): void
    {
        $stock = $request->input('stock');
        $minStock = $request->input('min_stock');

        $code = $request->input('code')
            ?? $request->input('part_code')
            ?? $sparepart?->code;

        $buyPrice = $request->input('buy_price')
            ?? $request->input('purchase_price')
            ?? $request->input('harga_beli')
            ?? $sparepart?->buy_price
            ?? $sparepart?->price;

        $sellPrice = $request->input('sell_price')
            ?? $request->input('selling_price')
            ?? $request->input('harga_jual')
            ?? $sparepart?->sell_price
            ?? $sparepart?->price;

        $price = $request->input('price')
            ?? $sellPrice
            ?? $buyPrice
            ?? $sparepart?->price;

        $request->merge([
            'code' => is_string($code) ? trim($code) : $code,
            'stock' => is_string($stock) && preg_match('/^0\d+$/', $stock) ? (int) ltrim($stock, '0') : $stock,
            'min_stock' => is_string($minStock) && preg_match('/^0\d+$/', $minStock) ? (int) ltrim($minStock, '0') : $minStock,
            'buy_price' => $buyPrice,
            'sell_price' => $sellPrice,
            'price' => $price,
        ]);
    }
}