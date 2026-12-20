<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use Illuminate\Http\Request;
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

        $paidQuery = WorkOrder::query()
            ->where('status', 'dibayar')
            ->when($startDate, fn ($q) => $q->whereDate('paid_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('paid_at', '<=', $endDate));

        return view('dashboard.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'statusCounts' => $statusCounts,
            'paidRevenue' => (float) (clone $paidQuery)->sum('total_amount'),
            'totalCommission' => (float) (clone $paidQuery)->sum('mechanic_commission'),
        ]);
    }
}