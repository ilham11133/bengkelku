@extends('inventory.layouts.app')

@section('title', 'Detail PO: ' . $purchase->po_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Detail PO: {{ $purchase->po_number }}</h4>
    <a href="{{ route('inventory.purchases.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card mb-4">
    <div class="card-body row g-3">
        <div class="col-md-3">
            <small class="text-muted d-block">Supplier</small>
            <span class="fw-semibold">{{ $purchase->supplier->name ?? '-' }}</span>
        </div>
        <div class="col-md-3">
            <small class="text-muted d-block">Tanggal</small>
            <span class="fw-semibold">{{ $purchase->purchase_date->format('d/m/Y') }}</span>
        </div>
        <div class="col-md-3">
            <small class="text-muted d-block">Status</small>
            <span class="badge bg-label-success">{{ strtoupper($purchase->status) }}</span>
        </div>
        <div class="col-md-3">
            <small class="text-muted d-block">Total</small>
            <span class="fw-bold">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</span>
        </div>
        @if ($purchase->notes)
            <div class="col-12">
                <small class="text-muted d-block">Catatan</small>
                <span>{{ $purchase->notes }}</span>
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Sparepart</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchase->details as $detail)
                    <tr>
                        <td>{{ $detail->sparepart->name ?? '-' }}</td>
                        <td class="text-center">{{ $detail->qty }}</td>
                        <td class="text-end">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection