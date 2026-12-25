@extends('layouts.app')

@section('title', 'Riwayat Servis per Plat Nomor - BengkelKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Riwayat Servis per Plat Nomor</h4>
  <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Data Kendaraan</a>
</div>

<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('service-history.index') }}" class="row g-2 align-items-end">
      <div class="col-md-6">
        <label class="form-label">Nomor Plat Kendaraan</label>
        <input type="text" name="plate" value="{{ $plate }}" class="form-control text-uppercase" placeholder="Contoh: BK 1234 ABC">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">
          <i class="bx bx-search me-1"></i> Cari Riwayat
        </button>
        @if($plate !== '')
          <a href="{{ route('service-history.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>
  </div>
</div>

@if($plate !== '' && $vehicles->isEmpty())
  <div class="alert alert-warning">
    Kendaraan dengan plat <strong>{{ $plate }}</strong> tidak ditemukan.
  </div>
@endif

@if($vehicles->count() > 1)
  <div class="card mb-4">
    <div class="card-header">
      <h6 class="mb-0">Kendaraan Cocok ({{ $vehicles->count() }})</h6>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Plat</th>
            <th>Kendaraan</th>
            <th>Pemilik</th>
            <th>Jumlah WO</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($vehicles as $item)
            <tr>
              <td class="fw-semibold">{{ $item->plate_number }}</td>
              <td>{{ $item->brand_model }} ({{ $item->year ?? '-' }})</td>
              <td>{{ $item->customer->name ?? '-' }}</td>
              <td>{{ $item->work_orders_count }}</td>
              <td class="text-end">
                <a href="{{ route('vehicles.history', $item) }}" class="btn btn-sm btn-outline-primary">Lihat Riwayat</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endif

@if($vehicle)
  @include('service-history._detail', ['vehicle' => $vehicle])
@endif
@endsection
