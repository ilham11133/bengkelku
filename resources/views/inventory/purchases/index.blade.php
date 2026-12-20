@extends('inventory.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Restock PO (Pembelian Sparepart)</h4>
        <a href="{{ route('inventory.purchases.create') }}" class="btn btn-primary">+ Buat PO Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($criticalParts->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Peringatan Stok Kritis ({{ $criticalParts->count() }} item):</strong>
            <ul class="mb-0 mt-1">
                @foreach ($criticalParts as $part)
                    <li>
                        {{ $part->name }} ({{ $part->code }}) — Stok: <strong>{{ $part->stock }}</strong> / Min: {{ $part->min_stock }}
                        @if ($part->supplier)
                            — Supplier: {{ $part->supplier->name }}
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>No. PO</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Jumlah Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->po_number }}</td>
                            <td>{{ $purchase->purchase_date->format('d/m/Y') }}</td>
                            <td>{{ $purchase->supplier->name ?? '-' }}</td>
                            <td>{{ $purchase->details_count }}</td>
                            <td>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                            <td><span class="badge bg-success">{{ strtoupper($purchase->status) }}</span></td>
                            <td>
                                <a href="{{ route('inventory.purchases.show', $purchase) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada transaksi Restock PO.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $purchases->links() }}
    </div>
</div>
@endsection
