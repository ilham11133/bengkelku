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
        $purchases = PartPurchase::query()
            ->with('supplier')
            ->withCount('details')
            ->latest('purchase_date')
            ->latest('id')
            ->paginate(15);

        $criticalParts = Sparepart::query()
            ->with('supplier')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('name')
            ->get();

        return view('inventory.purchases.index', [
            'purchases' => $purchases,
            'criticalParts' => $criticalParts,
        ]);
    }

    public function create(): View
    {
        $suppliers = Supplier::query()->orderBy('name')->get();
        $spareparts = Sparepart::query()->orderBy('name')->get();

        return view('inventory.purchases.create', [
            'suppliers' => $suppliers,
            'spareparts' => $spareparts,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'po_number' => ['required', 'string', 'max:100', 'unique:part_purchases,po_number'],
            'purchase_date' => ['required', 'date'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sparepart_id' => ['required', 'exists:spareparts,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ]);

        try {
            $purchase = DB::transaction(function () use ($validated, $request): PartPurchase {
                $purchase = PartPurchase::create([
                    'supplier_id' => (int) $validated['supplier_id'],
                    'user_id' => $request->user()?->id,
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
                    $subtotal = $qty * $unitPrice;

                    if ($subtotal > 999999999999) {
                        throw new \RuntimeException('Subtotal melebihi batas maksimum penyimpanan.');
                    }

                    PartPurchaseDetail::create([
                        'part_purchase_id' => $purchase->id,
                        'sparepart_id' => (int) $item['sparepart_id'],
                        'qty' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ]);

                    Sparepart::query()
                        ->whereKey((int) $item['sparepart_id'])
                        ->increment('stock', $qty);

                    $totalAmount += $subtotal;
                }

                $purchase->update([
                    'total_amount' => $totalAmount,
                ]);

                return $purchase;
            });
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan PO: ' . $e->getMessage());
        }

        return redirect()
            ->route('inventory.purchases.show', $purchase)
            ->with('success', 'Restock PO berhasil disimpan dan stok sparepart bertambah.');
    }

    public function show(PartPurchase $purchase): View
    {
        $purchase->load(['supplier', 'details.sparepart']);

        return view('inventory.purchases.show', [
            'purchase' => $purchase,
        ]);
    }
}
