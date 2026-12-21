@extends('layouts.app')

@section('title', 'Work Orders')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Work Orders</h1>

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
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Plat Kendaraan</th>
                    <th>Jenis Servis</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($workOrders as $workOrder)
                    <tr>
                        <td>{{ $workOrder->code }}</td>
                        <td>{{ $workOrder->customer?->name ?? '-' }}</td>
                        <td>{{ $workOrder->vehicle?->plate_number ?? '-' }}</td>
                        <td>{{ $workOrder->serviceType?->name ?? '-' }}</td>
                        <td>{{ $workOrder->status }}</td>
                        <td>Rp {{ number_format($workOrder->grand_total, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('work-orders.show', $workOrder) }}">Detail</a>
                            <a href="{{ route('work-orders.edit', $workOrder) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data work order.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $workOrders->links() }}
</div>
@endsection