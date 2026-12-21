<?php

namespace App\Exports;

use App\Models\WorkOrder;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ServiceFinanceReportExport implements FromView
{
    private const STATUSES = ['pending', 'in_progress', 'done', 'cancelled'];

    public function __construct(
        private ?string $status = null,
        private ?string $startDate = null,
        private ?string $endDate = null,
    ) {}

    public function view(): View
    {
        $query = WorkOrder::with(['customer', 'vehicle', 'serviceType', 'items.sparepart'])
            ->latest();

        if ($this->status && in_array($this->status, self::STATUSES, true)) {
            $query->where('status', $this->status);
        }

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        $workOrders = $query->get();

        return view('exports.service-finance', [
            'workOrders' => $workOrders,
            'status' => $this->status,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'totalServiceFee' => (int) $workOrders->sum('service_fee'),
            'totalParts' => (int) $workOrders->sum('parts_total'),
            'grandTotal' => (int) $workOrders->sum('grand_total'),
        ]);
    }
}