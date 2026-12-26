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
        $role = $request->user()?->role ?? '';
        $isAdmin = $role === 'admin';

        $queueQuery = WorkOrder::query()
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate));

        $statusCounts = [
            'antri' => (clone $queueQuery)->whereIn('status', ['antri', 'pending'])->count(),
            'dikerjakan' => (clone $queueQuery)->whereIn('status', ['dikerjakan', 'in_progress'])->count(),
            'selesai' => (clone $queueQuery)->whereIn('status', ['selesai', 'done'])->count(),
            'dibayar' => (clone $queueQuery)->whereIn('status', ['dibayar', 'paid'])->count(),
        ];

        $hasPaidAt = Schema::hasColumn('work_orders', 'paid_at');
        $dateCol = $hasPaidAt ? 'paid_at' : 'created_at';

        $paidQuery = WorkOrder::query()
            ->whereIn('status', ['dibayar', 'paid'])
            ->when($startDate, fn ($q) => $q->whereDate($dateCol, '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate($dateCol, '<=', $endDate));

        $commissionQuery = WorkOrder::query()
            ->whereIn('status', ['selesai', 'done', 'dibayar', 'paid'])
            ->when($startDate, fn ($q) => $q->whereDate($dateCol, '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate($dateCol, '<=', $endDate));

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

        $paidRevenue = ($isAdmin && $revenueColumn)
            ? (float) (clone $paidQuery)->sum($revenueColumn)
            : 0.0;

        $totalCommission = $commissionColumn
            ? (float) (clone $commissionQuery)->sum($commissionColumn)
            : 0.0;

        return view('dashboard.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'statusCounts' => $statusCounts,
            'paidRevenue' => $paidRevenue,
            'totalCommission' => $totalCommission,
            'isAdmin' => $isAdmin,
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
