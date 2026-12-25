@extends('layouts.app')

@section('title', 'Restock PO')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Restock PO (Pembelian Sparepart)</h4>
    <a href="{{ route('inventory.purchases.create') }}" class="btn btn-primary">
        <i class="bx bx-plus me-1"></i> Buat PO Baru
    </a>
</div>

@if ($criticalParts->isNotEmpty())
    <div class="alert alert-warning mb-4">
        <strong>Peringatan Stok Kritis ({{ $criticalParts->count() }} item):</strong>
        <ul class="mb-0 mt-1">
            @foreach ($criticalParts as $part)
                <li>
                    {{ $part->name }} ({{ $part->code }}) &mdash; Stok: <strong>{{ $part->stock }}</strong> / Min: {{ $part->min_stock }}
                    @if ($part->supplier)
                        &mdash; Supplier: {{ $part->supplier->name }}
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. PO</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th class="text-center">Jumlah Item</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($purchases as $purchase)
                    <tr>
                        <td class="fw-semibold">{{ $purchase->po_number }}</td>
                        <td>{{ $purchase->purchase_date->format('d/m/Y') }}</td>
                        <td>{{ $purchase->supplier->name ?? '-' }}</td>
                        <td class="text-center">{{ $purchase->details_count }}</td>
                        <td class="text-end">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge bg-label-success">{{ strtoupper($purchase->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('inventory.purchases.show', $purchase) }}" class="btn btn-sm btn-outline-info">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi Restock PO.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $purchases->links() }}</div>
@endsection
