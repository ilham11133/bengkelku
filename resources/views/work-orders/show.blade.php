@extends('layouts.app')

@section('title', 'Detail Work Order - MechDesk')

@section('content')
@php
  $role = auth()->user()->role ?? '';
  $isAdmin = $role === 'admin';
  $isCustomer = $role === 'customer';
  $lockedStatuses = ['done', 'selesai', 'dibayar', 'paid'];
  $isLockedStatus = in_array((string) $workOrder->status, $lockedStatuses, true);
  $canManageItems = in_array($role, ['admin', 'mekanik'], true) && ! $isLockedStatus;
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <h4 class="fw-bold mb-0">Work Order &mdash; {{ $workOrder->code ?? ('WO-' . $workOrder->id) }}</h4>

  <div class="d-flex flex-wrap align-items-center gap-2">
    <a
      href="{{ $isCustomer ? route('service-history.index') : ($isAdmin ? route('work-orders.index') : route('work-orders.queue')) }}"
      class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center text-nowrap"
      style="min-height: 38px; padding: 0.4375rem 1rem;"
    >
      Kembali
    </a>

    @if ($isAdmin)
      <a
        href="{{ route('work-orders.edit', $workOrder) }}"
        class="btn btn-outline-warning d-inline-flex align-items-center justify-content-center text-nowrap"
        style="min-height: 38px; padding: 0.4375rem 1rem;"
      >
        Edit
      </a>

      <form
        action="{{ route('work-orders.destroy', $workOrder) }}"
        method="POST"
        class="m-0 d-inline-flex"
        onsubmit="return confirm('Hapus Work Order ini?')"
      >
        @csrf
        @method('DELETE')
        <button
          type="submit"
          class="btn btn-outline-danger d-inline-flex align-items-center justify-content-center text-nowrap"
          style="min-height: 38px; padding: 0.4375rem 1rem;"
        >
          Hapus
        </button>
      </form>
    @endif
  </div>
</div>

@if (session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if ($errors->any())
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="card mb-4">
  <div class="card-body">
    <div class="row g-2">
      <div class="col-md-3 text-muted">Status</div>
      <div class="col-md-9"><span class="badge bg-label-primary">{{ $workOrder->status }}</span></div>

      <div class="col-md-3 text-muted">Customer</div>
      <div class="col-md-9">{{ $workOrder->customer->name ?? '-' }}</div>

      <div class="col-md-3 text-muted">Kendaraan</div>
      <div class="col-md-9">
        {{ $workOrder->vehicle->plate_number ?? '-' }}
        @if (!empty($workOrder->vehicle?->brand_model))
          &mdash; {{ $workOrder->vehicle->brand_model }} {{ $workOrder->vehicle->year ? '(' . $workOrder->vehicle->year . ')' : '' }}
        @endif
      </div>

      <div class="col-md-3 text-muted">Jenis Servis</div>
      <div class="col-md-9">{{ $workOrder->serviceType->name ?? '-' }}</div>

      <div class="col-md-3 text-muted">Keluhan</div>
      <div class="col-md-9">{{ $workOrder->complaint ?? '-' }}</div>

      <div class="col-md-3 text-muted">Biaya Jasa</div>
      <div class="col-md-9">Rp {{ number_format((int) ($workOrder->service_fee ?? 0), 0, ',', '.') }}</div>

      <div class="col-md-3 text-muted">Total Sparepart</div>
      <div class="col-md-9">Rp {{ number_format((int) ($workOrder->parts_total ?? 0), 0, ',', '.') }}</div>

      <div class="col-md-3 text-muted">Grand Total</div>
      <div class="col-md-9 fw-bold">Rp {{ number_format((int) ($workOrder->grand_total ?? $workOrder->total_amount ?? 0), 0, ',', '.') }}</div>

      <div class="col-md-3 text-muted">Komisi Mekanik</div>
      <div class="col-md-9">Rp {{ number_format((int) ($workOrder->mechanic_commission ?? 0), 0, ',', '.') }}</div>

      <div class="col-md-3 text-muted">Mulai Dikerjakan</div>
      <div class="col-md-9">{{ optional($workOrder->started_at ?? $workOrder->created_at)->format('d/m/Y H:i') ?? '-' }}</div>

      <div class="col-md-3 text-muted">Selesai</div>
      <div class="col-md-9">{{ optional($workOrder->completed_at ?? $workOrder->finished_at)->format('d/m/Y H:i') ?? '-' }}</div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Sparepart / Item Work Order</h5>
  </div>
  <div class="card-body">
    @if ($canManageItems && \Illuminate\Support\Facades\Route::has('work-orders.items.store'))
      <form action="{{ route('work-orders.items.store', $workOrder) }}" method="POST" class="row g-2 align-items-center mb-3">
        @csrf
        <div class="col-md-6">
          <select name="sparepart_id" class="form-select" required>
            <option value="">-- Pilih Sparepart --</option>
            @foreach ($spareparts ?? collect() as $part)
              <option value="{{ $part->id }}">{{ $part->name }} (Stok: {{ $part->stock }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <input type="number" name="qty" min="1" value="1" class="form-control" required>
        </div>
        <div class="col-md-3 d-grid">
          <button type="submit" class="btn btn-primary">Tambah</button>
        </div>
      </form>
    @elseif ($isLockedStatus && ! $isCustomer)
      <div class="alert alert-info mb-3">
        Work Order berstatus <strong>{{ $workOrder->status }}</strong>. Penambahan/penghapusan sparepart dikunci.
      </div>
    @endif

    <div class="table-responsive text-nowrap">
      <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Sparepart</th>
            <th class="text-center">Qty</th>
            <th class="text-end">Harga Satuan</th>
            <th class="text-end">Subtotal</th>
            @if (! $isCustomer)
              <th class="text-end">Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody>
          @forelse ($workOrder->items ?? collect() as $item)
            <tr>
              <td>{{ $item->sparepart->name ?? '-' }}</td>
              <td class="text-center">{{ $item->qty }}</td>
              <td class="text-end">Rp {{ number_format((int) ($item->unit_price ?? $item->sell_price ?? 0), 0, ',', '.') }}</td>
              <td class="text-end">Rp {{ number_format((int) ($item->subtotal ?? 0), 0, ',', '.') }}</td>
              @if (! $isCustomer)
                <td class="text-end">
                  @if ($canManageItems && \Illuminate\Support\Facades\Route::has('work-orders.items.destroy'))
                    <form action="{{ route('work-orders.items.destroy', [$workOrder, $item]) }}" method="POST" class="m-0 d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  @else
                    <span class="text-muted small">Terkunci</span>
                  @endif
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ $isCustomer ? 4 : 5 }}" class="text-center text-muted py-3">Belum ada sparepart pada Work Order ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
