@extends('layouts.app')

@section('title', 'Antrean Work Order - MechDesk')

@section('content')
@php
  $isAdmin = (auth()->user()->role ?? '') === 'admin';
  $columns = [
    'antri' => 'Antri',
    'dikerjakan' => 'Dikerjakan',
    'selesai' => 'Selesai',
    'dibayar' => 'Dibayar',
  ];
  $statusOptions = [
    'antri' => 'Antri',
    'dikerjakan' => 'Dikerjakan',
    'selesai' => 'Selesai',
    'dibayar' => 'Dibayar',
  ];
  $normalizeStatus = static function (?string $status): string {
    return match ($status) {
      'pending' => 'antri',
      'in_progress' => 'dikerjakan',
      'done' => 'selesai',
      'paid' => 'dibayar',
      default => $status ?: 'antri',
    };
  };
  $grouped = collect($workOrders ?? [])->groupBy(fn ($wo) => $normalizeStatus($wo->status));
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h4 class="fw-bold mb-1">Antrean Work Order</h4>
    <p class="text-muted mb-0">Pantau dan perbarui status pengerjaan unit secara langsung</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    @if ($isAdmin)
      <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">Daftar Work Order</a>
      <a href="{{ route('work-orders.create') }}" class="btn btn-primary">+ Buat Work Order</a>
    @endif
  </div>
</div>

@if (session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row g-3">
  @foreach ($columns as $colKey => $colLabel)
    @php $items = $grouped->get($colKey, collect()); @endphp
    <div class="col-md-3">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span class="fw-semibold">{{ $colLabel }}</span>
          <span class="badge bg-label-secondary">{{ $items->count() }}</span>
        </div>
        <div class="card-body d-flex flex-column gap-3">
          @forelse ($items as $wo)
            @php $currentStatus = $normalizeStatus($wo->status); @endphp
            <div class="border rounded p-3">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <a href="{{ route('work-orders.show', $wo) }}" class="fw-semibold text-decoration-none">
                  {{ $wo->code ?? ('WO-' . $wo->id) }}
                </a>
                <small class="text-muted text-nowrap">{{ optional($wo->created_at)->format('d/m H:i') }}</small>
              </div>
              <div class="small text-muted mb-1">
                {{ $wo->customer->name ?? '-' }} &middot; {{ $wo->vehicle->plate_number ?? '-' }}
              </div>
              <div class="small mb-2">{{ $wo->serviceType->name ?? '-' }}</div>

              @if (\Illuminate\Support\Facades\Route::has('work-orders.status.update'))
                <form action="{{ route('work-orders.status.update', $wo) }}" method="POST" class="d-flex gap-2">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="form-select form-select-sm">
                    @foreach ($statusOptions as $val => $label)
                      <option value="{{ $val }}" @selected($currentStatus === $val)>{{ $label }}</option>
                    @endforeach
                  </select>
                  <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </form>
              @endif
            </div>
          @empty
            <div class="text-muted small text-center py-3">Tidak ada antrean.</div>
          @endforelse
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
