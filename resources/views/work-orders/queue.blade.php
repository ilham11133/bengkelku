@extends('layouts.app')

@section('title', 'Antrean Work Order')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h4 class="fw-bold mb-1">Antrean Work Order</h4>
    <p class="text-muted mb-0">Pantau dan perbarui status pengerjaan unit secara langsung</p>
  </div>
  <div class="d-flex gap-2">
    @if (\Illuminate\Support\Facades\Route::has('work-orders.index'))
      <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">
        <i class="bx bx-list-ul me-1"></i> Daftar Work Order
      </a>
    @endif
    @if (\Illuminate\Support\Facades\Route::has('work-orders.create'))
      <a href="{{ route('work-orders.create') }}" class="btn btn-primary">
        <i class="bx bx-plus me-1"></i> Buat Work Order
      </a>
    @endif
  </div>
</div>

@php
  $columns = [
    ['key' => 'antri', 'label' => 'Antri', 'badge' => 'bg-label-secondary'],
    ['key' => 'dikerjakan', 'label' => 'Dikerjakan', 'badge' => 'bg-label-warning'],
    ['key' => 'selesai', 'label' => 'Selesai', 'badge' => 'bg-label-info'],
    ['key' => 'dibayar', 'label' => 'Dibayar', 'badge' => 'bg-label-success'],
  ];
@endphp

<div class="row g-4">
  @foreach ($columns as $col)
    @php
      $items = $queues[$col['key']] ?? ($workOrdersByStatus[$col['key']] ?? collect());
    @endphp
    <div class="col-md-6 col-xl-3">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
          <span class="fw-semibold">{{ $col['label'] }}</span>
          <span class="badge {{ $col['badge'] }}">{{ $items->count() }}</span>
        </div>
        <div class="card-body d-flex flex-column gap-3">
          @forelse ($items as $wo)
            <div class="border rounded p-3 bg-body">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <a href="{{ route('work-orders.show', $wo) }}" class="fw-semibold text-heading">
                  {{ $wo->code ?? ('WO-' . $wo->id) }}
                </a>
                <small class="text-muted">{{ optional($wo->created_at)->format('d/m H:i') }}</small>
              </div>
              <div class="small text-muted mb-1">
                {{ $wo->customer->name ?? '-' }} &middot; <span class="fw-medium text-body">{{ $wo->vehicle->plate_number ?? '-' }}</span>
              </div>
              <div class="small text-muted mb-3">
                {{ $wo->serviceType->name ?? '-' }}
              </div>

              @if (\Illuminate\Support\Facades\Route::has('work-orders.status.update') && $col['key'] !== 'dibayar')
                <form action="{{ route('work-orders.status.update', $wo) }}" method="POST" class="d-flex gap-2">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="form-select form-select-sm">
                    @foreach ($columns as $opt)
                      <option value="{{ $opt['key'] }}" @selected($wo->status === $opt['key'])>{{ $opt['label'] }}</option>
                    @endforeach
                  </select>
                  <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </form>
              @endif
            </div>
          @empty
            <div class="text-center text-muted small py-4">Tidak ada antrean.</div>
          @endforelse
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
