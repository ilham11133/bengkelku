@extends('layouts.app')

@section('title', 'Dashboard & Laporan Work Order')

@section('content')
  <div class="card mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('dashboard') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label for="start_date" class="form-label">Dari Tanggal</label>
          <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="form-control">
        </div>
        <div class="col-md-4">
          <label for="end_date" class="form-label">Sampai Tanggal</label>
          <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
          <button type="submit" class="btn btn-primary">Filter</button>
          <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
      </form>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Antri</div>
          <h3 class="mb-0 mt-1">{{ $statusCounts['antri'] ?? 0 }}</h3>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Dikerjakan</div>
          <h3 class="mb-0 mt-1">{{ $statusCounts['dikerjakan'] ?? 0 }}</h3>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Selesai</div>
          <h3 class="mb-0 mt-1">{{ $statusCounts['selesai'] ?? 0 }}</h3>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Dibayar</div>
          <h3 class="mb-0 mt-1">{{ $statusCounts['dibayar'] ?? 0 }}</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Total Omzet Terbayar</div>
          <h4 class="mb-0 mt-1 text-primary">Rp {{ number_format($paidRevenue ?? 0, 0, ',', '.') }}</h4>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Total Komisi Mekanik</div>
          <h4 class="mb-0 mt-1 text-success">Rp {{ number_format($totalCommission ?? 0, 0, ',', '.') }}</h4>
        </div>
      </div>
    </div>
  </div>

  @if (\Illuminate\Support\Facades\Route::has('work-orders.queue'))
    <div class="mt-4">
      <a href="{{ route('work-orders.queue') }}" class="btn btn-outline-primary">
        Ke Antrean Work Order
      </a>
    </div>
  @endif
@endsection
