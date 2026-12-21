@extends('layouts.app')

@section('title', 'Detail Work Order')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Work Order — {{ $workOrder->code }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('work-orders.edit', $workOrder) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('work-orders.destroy', $workOrder) }}" method="POST"
                  onsubmit="return confirm('Yakin hapus work order ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ $workOrder->status }}</dd>

                <dt class="col-sm-3">Customer</dt>
                <dd class="col-sm-9">{{ $workOrder->customer?->name ?? '-' }}</dd>

                <dt class="col-sm-3">Kendaraan</dt>
                <dd class="col-sm-9">
                    {{ $workOrder->vehicle?->plate_number ?? '-' }}
                    @if ($workOrder->vehicle?->brand_model)
                        — {{ $workOrder->vehicle->brand_model }}
                        @if ($workOrder->vehicle?->year)
                            ({{ $workOrder->vehicle->year }})
                        @endif
                    @endif
                </dd>

                <dt class="col-sm-3">Jenis Servis</dt>
                <dd class="col-sm-9">{{ $workOrder->serviceType?->name ?? '-' }}</dd>

                <dt class="col-sm-3">Keluhan</dt>
                <dd class="col-sm-9">{{ $workOrder->complaint ?: '-' }}</dd>

                <dt class="col-sm-3">Biaya Jasa</dt>
                <dd class="col-sm-9">Rp {{ number_format($workOrder->service_fee, 0, ',', '.') }}</dd>

                <dt class="col-sm-3">Total Sparepart</dt>
                <dd class="col-sm-9">Rp {{ number_format($workOrder->parts_total, 0, ',', '.') }}</dd>

                <dt class="col-sm-3">Grand Total</dt>
                <dd class="col-sm-9 fw-bold">Rp {{ number_format($workOrder->grand_total, 0, ',', '.') }}</dd>

                <dt class="col-sm-3">Mulai Dikerjakan</dt>
                <dd class="col-sm-9">{{ $workOrder->started_at?->format('d/m/Y H:i') ?? '-' }}</dd>

                <dt class="col-sm-3">Selesai</dt>
                <dd class="col-sm-9">{{ $workOrder->completed_at?->format('d/m/Y H:i') ?? '-' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection