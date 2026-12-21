<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ServiceType;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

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

    public function create(): View
    {
        return view('work-orders.create', [
            'customers' => Customer::orderBy('name')->get(),
            'vehicles' => Vehicle::with('customer')->orderBy('license_plate')->get(),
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
        $workOrder->load(['customer', 'vehicle', 'serviceType']);

        return view('work-orders.show', [
            'workOrder' => $workOrder,
            'statuses' => self::STATUSES,
        ]);
    }

    public function edit(WorkOrder $workOrder): View
    {
        return view('work-orders.edit', [
            'workOrder' => $workOrder,
            'customers' => Customer::orderBy('name')->get(),
            'vehicles' => Vehicle::with('customer')->orderBy('license_plate')->get(),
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
            'parts_total' => ['required', 'integer', 'min:0'],
        ]);

        $serviceFee = (int) $validated['service_fee'];
        $partsTotal = (int) $validated['parts_total'];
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

        return redirect()
            ->route('work-orders.show', $workOrder)
            ->with('success', 'Work order berhasil diperbarui.');
    }

    public function destroy(WorkOrder $workOrder): RedirectResponse
    {
        $workOrder->delete();

        return redirect()
            ->route('work-orders.index')
            ->with('success', 'Work order berhasil dihapus.');
    }

    private function generateCode(): string
    {
        do {
            $code = 'WO-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (WorkOrder::where('code', $code)->exists());

        return $code;
    }
}