@extends('inventory.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail PO: {{ $purchase->po_number }}</h4>
        <a href="{{ route('inventory.purchases.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-3"><strong>Supplier:</strong><br>{{ $purchase->supplier->name ?? '-' }}</div>
            <div class="col-md-3"><strong>Tanggal:</strong><br>{{ $purchase->purchase_date->format('d/m/Y') }}</div>
            <div class="col-md-3"><strong>Status:</strong><br>{{ strtoupper($purchase->status) }}</div>
            <div class="col-md-3"><strong>Total:</strong><br>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</div>
            @if ($purchase->notes)
                <div class="col-12"><strong>Catatan:</strong><br>{{ $purchase->notes }}</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Sparepart</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchase->details as $detail)
                        <tr>
                            <td>{{ $detail->sparepart->name ?? '-' }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
