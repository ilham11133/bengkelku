<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\PartPurchase;
use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PartPurchaseController extends Controller
{
    public function index(): View
    {
        $purchases = PartPurchase::with('supplier')
            ->withCount('details')
            ->latest('purchase_date')
            ->latest('id')
            ->paginate(10);

        $criticalParts = Sparepart::with('supplier')
            ->criticalStock()
            ->orderBy('stock')
            ->orderBy('name')
            ->get();

        return view('inventory.purchases.index', compact('purchases', 'criticalParts'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();
        $spareparts = Sparepart::orderBy('name')->get();
        $sparepartOptions = $spareparts->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'stock' => $p->stock,
            'price' => $p->buy_price ?? $p->price ?? 0,
        ])->values();
        $suggestedPoNumber = 'PO-' . now()->format('Ymd') . '-' . str_pad((string) (PartPurchase::max('id') + 1), 4, '0', STR_PAD_LEFT);

        return view('inventory.purchases.create', compact(
            'suppliers',
            'spareparts',
            'sparepartOptions',
            'suggestedPoNumber'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'po_number' => ['nullable', 'string', 'max:50', Rule::unique('part_purchases', 'po_number')],
            'purchase_date' => ['required', 'date'],
            'status' => ['nullable', Rule::in(['draft', 'received'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sparepart_id' => ['required', 'distinct', 'exists:spareparts,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $status = $validated['status'] ?? 'received';
        $poNumber = $validated['po_number']
            ?: 'PO-' . now()->format('YmdHis') . '-' . random_int(10, 99);

        $purchase = DB::transaction(function () use ($validated, $status, $poNumber) {
            $totalAmount = 0;

            $purchase = PartPurchase::create([
                'supplier_id' => $validated['supplier_id'],
                'po_number' => $poNumber,
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => 0,
                'status' => $status,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['qty'];
                $unitPrice = (float) $item['unit_price'];
                $subtotal = round($qty * $unitPrice, 2);
                $totalAmount += $subtotal;

                $purchase->details()->create([
                    'sparepart_id' => $item['sparepart_id'],
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                if ($status === 'received') {
                    $sparepart = Sparepart::whereKey($item['sparepart_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $sparepart->increment('stock', $qty);

                    if ($sparepart->price === null) {
                        $sparepart->update(['price' => $unitPrice]);
                    }
                }
            }

            $purchase->update(['total_amount' => round($totalAmount, 2)]);

            return $purchase;
        });

        return redirect()
            ->route('inventory.purchases.show', $purchase)
            ->with('success', 'Transaksi restock PO berhasil disimpan.');
    }

    public function show(PartPurchase $purchase): View
    {
        $purchase->load(['supplier', 'details.sparepart']);

        return view('inventory.purchases.show', compact('purchase'));
    }
}