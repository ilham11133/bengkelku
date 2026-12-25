<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $queueQuery = WorkOrder::query()
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate));

        $statusCounts = [
            'antri' => (clone $queueQuery)->where('status', 'antri')->count(),
            'dikerjakan' => (clone $queueQuery)->where('status', 'dikerjakan')->count(),
            'selesai' => (clone $queueQuery)->where('status', 'selesai')->count(),
            'dibayar' => (clone $queueQuery)->where('status', 'dibayar')->count(),
        ];

        $hasPaidAt = Schema::hasColumn('work_orders', 'paid_at');

        $paidQuery = WorkOrder::query()
            ->where('status', 'dibayar')
            ->when($hasPaidAt && $startDate, fn ($q) => $q->whereDate('paid_at', '>=', $startDate))
            ->when($hasPaidAt && $endDate, fn ($q) => $q->whereDate('paid_at', '<=', $endDate));

        $revenueColumn = $this->firstExistingColumn('work_orders', [
            'total_amount',
            'grand_total',
            'total_price',
            'total',
        ]);

        $commissionColumn = $this->firstExistingColumn('work_orders', [
            'mechanic_commission',
            'commission_amount',
            'commission',
        ]);

        return view('dashboard.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'statusCounts' => $statusCounts,
            'paidRevenue' => $revenueColumn ? (float) (clone $paidQuery)->sum($revenueColumn) : 0.0,
            'totalCommission' => $commissionColumn ? (float) (clone $paidQuery)->sum($commissionColumn) : 0.0,
        ]);
    }

    /**
     * @param  list<string>  $candidates
     */
    private function firstExistingColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $column) {
            if (Schema::hasColumn($table, $column)) {
                return $column;
            }
        }

        return null;
    }
}
