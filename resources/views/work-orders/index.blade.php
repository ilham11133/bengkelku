@extends('layouts.app')

@section('title', 'Work Orders')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h4 class="fw-bold mb-0">Work Orders</h4>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <form method="GET" action="{{ route('work-orders.export') }}" class="d-flex flex-wrap align-items-center gap-2">
            @if (request()->filled('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <input
                type="date"
                name="start_date"
                value="{{ request('start_date') }}"
                class="form-control form-control-sm"
                style="width: auto;"
                aria-label="Tanggal mulai"
            >
            <input
                type="date"
                name="end_date"
                value="{{ request('end_date') }}"
                class="form-control form-control-sm"
                style="width: auto;"
                aria-label="Tanggal akhir"
            >

            <button type="submit" class="btn btn-success btn-sm">
                Export Excel Laporan Servis &amp; Keuangan
            </button>
        </form>

        <a href="{{ route('work-orders.create') }}" class="btn btn-primary btn-sm">Tambah Work Order</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Plat Kendaraan</th>
                    <th>Jenis Servis</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($workOrders as $workOrder)
                    <tr>
                        <td class="fw-semibold">{{ $workOrder->code }}</td>
                        <td>{{ $workOrder->customer?->name ?? '-' }}</td>
                        <td>{{ $workOrder->vehicle?->plate_number ?? '-' }}</td>
                        <td>{{ $workOrder->serviceType?->name ?? '-' }}</td>
                        <td><span class="badge bg-label-primary">{{ $workOrder->status }}</span></td>
                        <td class="text-end">Rp {{ number_format($workOrder->grand_total, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('work-orders.show', $workOrder) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('work-orders.edit', $workOrder) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data work order.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $workOrders->links() }}</div>
@endsection