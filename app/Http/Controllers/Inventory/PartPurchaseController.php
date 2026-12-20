<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\PartPurchase;
use App\Models\PartPurchaseDetail;
use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PartPurchaseController extends Controller
{
    public function index(): View
    {
        $purchases = PartPurchase::with('supplier')
            ->withCount('details')
            ->latest('purchase_date')
            ->latest('id')
            ->paginate(15);

        $criticalParts = Sparepart::criticalStock()
            ->with('supplier')
            ->orderBy('stock')
            ->get();

        return view('inventory.purchases.index', compact('purchases', 'criticalParts'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();
        $spareparts = Sparepart::orderBy('name')->get();

        return view('inventory.purchases.create', compact('suppliers', 'spareparts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'po_number' => ['required', 'string', 'max:100', 'unique:part_purchases,po_number'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sparepart_id' => ['required', 'exists:spareparts,id', 'distinct'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $purchase = DB::transaction(function () use ($validated) {
            $purchase = PartPurchase::create([
                'supplier_id' => $validated['supplier_id'],
                'po_number' => $validated['po_number'],
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => 0,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['qty'];
                $unitPrice = (float) $item['unit_price'];
                $subtotal = round($qty * $unitPrice, 2);

                PartPurchaseDetail::create([
                    'part_purchase_id' => $purchase->id,
                    'sparepart_id' => $item['sparepart_id'],
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                Sparepart::whereKey($item['sparepart_id'])->increment('stock', $qty);

                $totalAmount += $subtotal;
            }

            $purchase->update([
                'total_amount' => round($totalAmount, 2),
            ]);

            return $purchase;
        });

        return redirect()
            ->route('inventory.purchases.show', $purchase)
            ->with('success', 'Restock PO berhasil disimpan dan stok sparepart sudah bertambah.');
    }

    public function show(PartPurchase $purchase): View
    {
        $purchase->load(['supplier', 'details.sparepart']);

        return view('inventory.purchases.show', compact('purchase'));
    }
}