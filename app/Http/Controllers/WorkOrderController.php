<?php

namespace App\Http\Controllers;

use App\Exports\ServiceFinanceReportExport;
use App\Models\Customer;
use App\Models\ServiceType;
use App\Models\Sparepart;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WorkOrderController extends Controller
{
    private const STATUSES = [
        'pending',
        'in_progress',
        'done',
        'cancelled',
    ];

    public function index(Request $request): View
    {
        $query = WorkOrder::with(['customer', 'vehicle', 'serviceType'])->latest();

        if ($request->filled('status') && in_array($request->string('status')->toString(), self::STATUSES, true)) {
            $query->where('status', $request->string('status')->toString());
        }

        $workOrders = $query->paginate(15)->withQueryString();

        return view('work-orders.index', [
            'workOrders' => $workOrders,
            'statuses' => self::STATUSES,
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'     => ['nullable', 'in:' . implode(',', self::STATUSES)],
        ]);

        $status = $validated['status'] ?? null;
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $filename = 'laporan-servis-keuangan-' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(
            new ServiceFinanceReportExport(
                status: $status,
                startDate: $startDate,
                endDate: $endDate,
            ),
            $filename
        );
    }

    public function create(): View
    {
        return view('work-orders.create', [
            'customers' => Customer::orderBy('name')->get(),
            'vehicles' => Vehicle::with('customer')->orderBy('plate_number')->get(),
            'serviceTypes' => ServiceType::orderBy('name')->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'service_type_id' => ['nullable', 'exists:service_types,id'],
            'status' => ['nullable', 'in:pending,in_progress,done,cancelled'],
            'complaint' => ['nullable', 'string'],
            'service_fee' => ['nullable', 'integer', 'min:0'],
            'parts_total' => ['nullable', 'integer', 'min:0'],
        ]);

        $serviceFee = (int) ($validated['service_fee'] ?? 0);
        $partsTotal = (int) ($validated['parts_total'] ?? 0);
        $status = $validated['status'] ?? 'pending';

        $workOrder = WorkOrder::create([
            'code' => $this->generateCode(),
            'customer_id' => $validated['customer_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'service_type_id' => $validated['service_type_id'] ?? null,
            'status' => $status,
            'complaint' => $validated['complaint'] ?? null,
            'service_fee' => $serviceFee,
            'parts_total' => $partsTotal,
            'grand_total' => $serviceFee + $partsTotal,
            'started_at' => $status === 'in_progress' ? now() : null,
            'completed_at' => $status === 'done' ? now() : null,
        ]);

        return redirect()
            ->route('work-orders.show', $workOrder)
            ->with('success', 'Work order berhasil dibuat.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $workOrder->load(['customer', 'vehicle', 'serviceType', 'items.sparepart']);

        return view('work-orders.show', [
            'workOrder' => $workOrder,
            'statuses' => self::STATUSES,
            'spareparts' => Sparepart::orderBy('name')->get(),
        ]);
    }

    public function edit(WorkOrder $workOrder): View
    {
        return view('work-orders.edit', [
            'workOrder' => $workOrder,
            'customers' => Customer::orderBy('name')->get(),
            'vehicles' => Vehicle::with('customer')->orderBy('plate_number')->get(),
            'serviceTypes' => ServiceType::orderBy('name')->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'service_type_id' => ['nullable', 'exists:service_types,id'],
            'status' => ['required', 'in:pending,in_progress,done,cancelled'],
            'complaint' => ['nullable', 'string'],
            'service_fee' => ['required', 'integer', 'min:0'],
            'parts_total' => ['nullable', 'integer', 'min:0'],
        ]);

        $serviceFee = (int) $validated['service_fee'];
        $newStatus = $validated['status'];

        $startedAt = $workOrder->started_at;
        $completedAt = $workOrder->completed_at;

        if ($newStatus === 'in_progress' && ! $startedAt) {
            $startedAt = now();
        }

        if ($newStatus === 'done') {
            $startedAt ??= now();
            $completedAt ??= now();
        } elseif ($workOrder->status === 'done' && $newStatus !== 'done') {
            $completedAt = null;
        }

        DB::transaction(function () use ($request, $workOrder, $validated, $serviceFee, $newStatus, $startedAt, $completedAt) {
            $partsTotal = $workOrder->items()->exists()
                ? (int) $workOrder->items()->sum('subtotal')
                : (int) ($validated['parts_total'] ?? $workOrder->parts_total);

            $workOrder->update([
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'service_type_id' => $validated['service_type_id'] ?? null,
                'status' => $newStatus,
                'complaint' => $validated['complaint'] ?? null,
                'service_fee' => $serviceFee,
                'parts_total' => $partsTotal,
                'grand_total' => $serviceFee + $partsTotal,
                'started_at' => $startedAt,
                'completed_at' => $completedAt,
            ]);
        });

        return redirect()
            ->route('work-orders.show', $workOrder)
            ->with('success', 'Work order berhasil diperbarui.');
    }

    public function destroy(WorkOrder $workOrder): RedirectResponse
    {
        DB::transaction(function () use ($workOrder) {
            $workOrder->load('items');

            foreach ($workOrder->items as $item) {
                $sparepart = Sparepart::lockForUpdate()->find($item->sparepart_id);
                if ($sparepart) {
                    $sparepart->increment('stock', $item->qty);
                }
            }

            $workOrder->delete();
        });

        return redirect()
            ->route('work-orders.index')
            ->with('success', 'Work order berhasil dihapus.');
    }

    public function storeItem(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $validated = $request->validate([
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($workOrder, $validated) {
            $sparepart = Sparepart::lockForUpdate()->findOrFail($validated['sparepart_id']);
            $qty = (int) $validated['qty'];

            if ($sparepart->stock < $qty) {
                throw ValidationException::withMessages([
                    'qty' => "Stok {$sparepart->name} tidak mencukupi (tersisa {$sparepart->stock}).",
                ]);
            }

            $unitPrice = (int) ($sparepart->sell_price ?? $sparepart->price ?? 0);

            WorkOrderItem::create([
                'work_order_id' => $workOrder->id,
                'sparepart_id' => $sparepart->id,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $unitPrice * $qty,
            ]);

            $sparepart->decrement('stock', $qty);
            $this->recalculateTotals($workOrder);
        });

        return back()->with('success', 'Sparepart berhasil ditambahkan ke work order.');
    }

    public function destroyItem(WorkOrder $workOrder, WorkOrderItem $item): RedirectResponse
    {
        abort_unless($item->work_order_id === $workOrder->id, 404);

        DB::transaction(function () use ($workOrder, $item) {
            $sparepart = Sparepart::lockForUpdate()->find($item->sparepart_id);
            if ($sparepart) {
                $sparepart->increment('stock', $item->qty);
            }

            $item->delete();
            $this->recalculateTotals($workOrder);
        });

        return back()->with('success', 'Sparepart dihapus dan stok dikembalikan.');
    }

    private function recalculateTotals(WorkOrder $workOrder): void
    {
        $partsTotal = (int) $workOrder->items()->sum('subtotal');
        $grandTotal = (int) $workOrder->service_fee + $partsTotal;

        $workOrder->update([
            'parts_total' => $partsTotal,
            'grand_total' => $grandTotal,
        ]);
    }

    private function generateCode(): string
    {
        do {
            $code = 'WO-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (WorkOrder::where('code', $code)->exists());

        return $code;
    }
}