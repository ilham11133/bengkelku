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

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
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

    <div class="card">
        <div class="card-header">
            <h2 class="h6 mb-0">Sparepart / Item Work Order</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('work-orders.items.store', $workOrder) }}" method="POST" class="row g-2 mb-3">
                @csrf
                <div class="col-md-7">
                    <select name="sparepart_id" class="form-select" required>
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach ($spareparts ?? [] as $part)
                            <option value="{{ $part->id }}" @selected(old('sparepart_id') == $part->id)>
                                {{ $part->name }} (Stok: {{ $part->stock }} — Rp {{ number_format($part->sell_price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="qty" class="form-control" min="1" value="{{ old('qty', 1) }}" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Sparepart</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($workOrder->items as $item)
                            <tr>
                                <td>{{ $item->sparepart->name ?? '-' }}</td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('work-orders.items.destroy', [$workOrder, $item]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item dan kembalikan stok?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada sparepart pada Work Order ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection