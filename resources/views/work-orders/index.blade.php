@extends('layouts.app')

@section('title', 'Work Orders')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Work Orders</h1>
        <a href="{{ route('work-orders.create') }}" class="btn btn-primary">Tambah Work Order</a>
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