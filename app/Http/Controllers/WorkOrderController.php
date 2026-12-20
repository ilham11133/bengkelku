<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use App\Models\ServiceType;
use App\Models\Sparepart;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use InvalidArgumentException;

class WorkOrderController extends Controller
{
    private const ALLOWED_TRANSITIONS = [
        'antri' => ['dikerjakan'],
        'dikerjakan' => ['selesai'],
        'selesai' => ['dibayar'],
        'dibayar' => [],
    ];

    public function queue(Request $request): View
    {
        $query = WorkOrder::with(['mechanic'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest();

        $spareparts = Schema::hasTable('spareparts')
            ? Sparepart::orderBy('name')->get()
            : collect();

        return view('work-orders.queue', [
            'workOrders' => $query->paginate(15)->withQueryString(),
            'mechanics' => Mechanic::orderBy('name')->get(),
            'spareparts' => $spareparts,
        ]);
    }

    public function show(WorkOrder $workOrder): View
    {
        $workOrder->load(['mechanic', 'services', 'parts']);

        $spareparts = Schema::hasTable('spareparts')
            ? Sparepart::orderBy('name')->get()
            : collect();

        return view('work-orders.show', [
            'workOrder' => $workOrder,
            'serviceTypes' => ServiceType::orderBy('name')->get(),
            'spareparts' => $spareparts,
            'mechanics' => Mechanic::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer'],
            'vehicle_id' => ['required', 'integer'],
            'mechanic_id' => ['nullable', 'exists:mechanics,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $workOrder = WorkOrder::create([
            'code' => 'WO-'.now()->format('Ymd').'-'.Str::upper(Str::random(4)),
            'customer_id' => $validated['customer_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'mechanic_id' => $validated['mechanic_id'] ?? null,
            'status' => 'antri',
            'service_subtotal' => 0,
            'parts_subtotal' => 0,
            'total_amount' => 0,
            'mechanic_commission' => 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Work Order berhasil dibuat dengan status antri.');
    }

    public function addService(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $this->ensureEditable($workOrder);

        $validated = $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($workOrder, $validated) {
            $service = ServiceType::findOrFail($validated['service_type_id']);
            $price = $service->price ?? $service->tariff ?? 0;
            $subtotal = $price * $validated['qty'];

            $workOrder->services()->create([
                'service_type_id' => $service->id,
                'qty' => $validated['qty'],
                'price' => $price,
                'subtotal' => $subtotal,
            ]);

            $this->recalculateTotals($workOrder);
        });

        return back()->with('success', 'Jasa berhasil ditambahkan ke Work Order.');
    }

    public function addPart(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $this->ensureEditable($workOrder);

        if (! Schema::hasTable('spareparts')) {
            return back()->withErrors([
                'sparepart_id' => 'Tabel spareparts belum tersedia. Jalankan migrasi inventory terlebih dahulu.',
            ]);
        }

        $validated = $request->validate([
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::transaction(function () use ($workOrder, $validated) {
                $part = Sparepart::lockForUpdate()->findOrFail($validated['sparepart_id']);

                if ($part->stock < $validated['qty']) {
                    throw new InvalidArgumentException('Stok sparepart tidak mencukupi.');
                }

                $part->decrement('stock', $validated['qty']);

                $price = $part->sell_price ?? $part->price ?? 0;
                $subtotal = $price * $validated['qty'];

                $workOrder->parts()->create([
                    'sparepart_id' => $part->id,
                    'qty' => $validated['qty'],
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $this->recalculateTotals($workOrder);
            });
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['sparepart_id' => $e->getMessage()]);
        }

        return back()->with('success', 'Sparepart berhasil ditambahkan dan stok diperbarui.');
    }

    public function updateStatus(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:antri,dikerjakan,selesai,dibayar'],
            'mechanic_id' => ['nullable', 'exists:mechanics,id'],
        ]);

        $targetStatus = $validated['status'];
        $allowed = self::ALLOWED_TRANSITIONS[$workOrder->status] ?? [];

        if (! in_array($targetStatus, $allowed, true)) {
            return back()->withErrors([
                'status' => "Transisi status dari {$workOrder->status} ke {$targetStatus} tidak diizinkan.",
            ]);
        }

        DB::transaction(function () use ($workOrder, $validated, $targetStatus) {
            if (! empty($validated['mechanic_id'])) {
                $workOrder->mechanic_id = $validated['mechanic_id'];
            }

            $this->recalculateTotals($workOrder);
            $workOrder->status = $targetStatus;

            if ($targetStatus === 'dibayar') {
                $workOrder->paid_at = now();
                $workOrder->next_service_date = now()->addMonths(2)->toDateString();
            }

            $workOrder->save();
        });

        return back()->with('success', "Status Work Order diubah menjadi {$targetStatus}.");
    }

    private function ensureEditable(WorkOrder $workOrder): void
    {
        if ($workOrder->status === 'dibayar') {
            abort(422, 'Work Order yang sudah dibayar tidak dapat diubah.');
        }
    }

    private function recalculateTotals(WorkOrder $workOrder): void
    {
        $workOrder->loadMissing(['services', 'parts', 'mechanic']);

        $serviceSubtotal = (float) $workOrder->services->sum('subtotal');
        $partsSubtotal = (float) $workOrder->parts->sum('subtotal');
        $totalAmount = $serviceSubtotal + $partsSubtotal;

        $rate = (float) ($workOrder->mechanic->commission_rate ?? 0);
        $commission = round($serviceSubtotal * ($rate / 100), 2);

        $workOrder->update([
            'service_subtotal' => $serviceSubtotal,
            'parts_subtotal' => $partsSubtotal,
            'total_amount' => $totalAmount,
            'mechanic_commission' => $commission,
        ]);
    }
}