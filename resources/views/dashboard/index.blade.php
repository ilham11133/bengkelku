@extends('layouts.app')

@section('title', 'Dashboard & Laporan Work Order - MechDesk')

@section('content')
@php
  $isAdmin = ($isAdmin ?? ((auth()->user()->role ?? '') === 'admin'));
  $counts = $statusCounts ?? ['antri' => 0, 'dikerjakan' => 0, 'selesai' => 0, 'dibayar' => 0];
@endphp

<div class="card mb-4">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h4 class="fw-bold mb-0">Dashboard &amp; Laporan Work Order</h4>
    <div class="d-flex align-items-center gap-2">
      <span class="text-muted">{{ auth()->user()->name ?? 'User' }}</span>
      <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger">Keluar</button>
      </form>
    </div>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $startDate ?? request('start_date') }}" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $endDate ?? request('end_date') }}" class="form-control">
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card">
      <div class="card-body">
        <small class="text-muted d-block mb-1">Antri</small>
        <h4 class="mb-0">{{ (int) ($counts['antri'] ?? 0) }}</h4>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card">
      <div class="card-body">
        <small class="text-muted d-block mb-1">Dikerjakan</small>
        <h4 class="mb-0">{{ (int) ($counts['dikerjakan'] ?? 0) }}</h4>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card">
      <div class="card-body">
        <small class="text-muted d-block mb-1">Selesai</small>
        <h4 class="mb-0">{{ (int) ($counts['selesai'] ?? 0) }}</h4>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card">
      <div class="card-body">
        <small class="text-muted d-block mb-1">Dibayar</small>
        <h4 class="mb-0">{{ (int) ($counts['dibayar'] ?? 0) }}</h4>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  @if ($isAdmin)
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <small class="text-muted d-block mb-1">Total Omzet Terbayar</small>
          <h4 class="mb-0 text-primary">Rp {{ number_format((int) ($paidRevenue ?? 0), 0, ',', '.') }}</h4>
        </div>
      </div>
    </div>
  @endif

  <div class="{{ $isAdmin ? 'col-md-6' : 'col-12' }}">
    <div class="card">
      <div class="card-body">
        <small class="text-muted d-block mb-1">Total Komisi Mekanik</small>
        <h4 class="mb-0 text-success">Rp {{ number_format((int) ($totalCommission ?? 0), 0, ',', '.') }}</h4>
      </div>
    </div>
  </div>
</div>

<a href="{{ route('work-orders.queue') }}" class="btn btn-outline-primary">Ke Antrean Work Order</a>
@endsection
