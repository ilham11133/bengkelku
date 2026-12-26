@extends('layouts.app')

@section('title', 'Riwayat Servis per Plat Nomor - MechDesk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <h4 class="fw-bold mb-0">Riwayat Servis per Plat Nomor</h4>
  @if (\Illuminate\Support\Facades\Route::has('vehicles.index'))
    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary text-nowrap">Data Kendaraan</a>
  @endif
</div>

@php
  $plateQuery = trim((string) request('plate', ''));

  $matchedVehicles = collect();
  if (isset($vehicles) && $vehicles instanceof \Illuminate\Support\Collection) {
    $matchedVehicles = $vehicles;
  } elseif (isset($vehicle) && $vehicle) {
    $matchedVehicles = collect([$vehicle]);
  }

  $selectedVehicle = $vehicle ?? $matchedVehicles->first();

  $ordersCollection = collect();
  if (isset($workOrders) && $workOrders instanceof \Illuminate\Support\Collection) {
    $ordersCollection = $workOrders;
  } elseif (isset($histories) && $histories instanceof \Illuminate\Support\Collection) {
    $ordersCollection = $histories;
  } elseif ($selectedVehicle && $selectedVehicle->relationLoaded('workOrders')) {
    $ordersCollection = $selectedVehicle->workOrders;
  } elseif ($matchedVehicles->isNotEmpty()) {
    $ordersCollection = $matchedVehicles->flatMap(function ($v) {
      return $v->relationLoaded('workOrders') ? $v->workOrders : collect();
    });
  }
@endphp

<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('service-history.index') }}" class="row g-2 align-items-end">
      <div class="col-md-8">
        <label class="form-label">Nomor Plat Kendaraan</label>
        <input
          type="text"
          name="plate"
          value="{{ request('plate') }}"
          class="form-control"
          placeholder="Contoh: BK 1234 ABC"
        >
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary text-nowrap">
          <i class="bx bx-search me-1"></i> Cari Riwayat
        </button>
        @if ($plateQuery !== '')
          <a href="{{ route('service-history.index') }}" class="btn btn-outline-secondary text-nowrap">Reset</a>
        @endif
      </div>
    </form>
  </div>
</div>

@if ($plateQuery !== '')
  @if ($matchedVehicles->isNotEmpty())
    @foreach ($matchedVehicles as $veh)
      @php
        $vehCount = $veh->relationLoaded('workOrders')
          ? $veh->workOrders->count()
          : ($veh->work_orders_count ?? 0);
      @endphp
      <div class="card mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-1">{{ $veh->plate_number }}</h5>
            <div class="text-muted small">
              {{ $veh->brand_model ?? '-' }}
              @if (!empty($veh->year)) &middot; {{ $veh->year }} @endif
              @if (!empty($veh->customer?->name))
                &middot; Pemilik: <span class="text-body fw-medium">{{ $veh->customer->name }}</span>
              @endif
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-label-primary">{{ $vehCount }} Riwayat</span>
            @if (\Illuminate\Support\Facades\Route::has('service-history.show'))
              <a href="{{ route('service-history.show', $veh->id) }}" class="btn btn-sm btn-outline-secondary text-nowrap">
                Detail Kendaraan
              </a>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  @endif

  <div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h5 class="mb-0">Hasil Pencarian: <span class="text-primary">{{ $plateQuery }}</span></h5>
      @if ($selectedVehicle)
        <span class="text-muted small">Kendaraan aktif: {{ $selectedVehicle->plate_number }}</span>
      @endif
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Kode WO</th>
            <th>Tanggal</th>
            <th>Kendaraan</th>
            <th>Jenis Servis</th>
            <th>Status</th>
            <th class="text-end">Total</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($ordersCollection as $wo)
            @php
              $vehicleId = $wo->vehicle_id ?? $selectedVehicle?->id;
            @endphp
            <tr>
              <td class="fw-semibold">{{ $wo->code ?? ('WO-' . $wo->id) }}</td>
              <td>{{ optional($wo->completed_at ?? $wo->created_at)->format('d/m/Y H:i') ?? '-' }}</td>
              <td>{{ $wo->vehicle->plate_number ?? $selectedVehicle?->plate_number ?? $plateQuery }}</td>
              <td>{{ $wo->serviceType->name ?? '-' }}</td>
              <td><span class="badge bg-label-info">{{ $wo->status ?? '-' }}</span></td>
              <td class="text-end">Rp {{ number_format((int) ($wo->grand_total ?? $wo->total_amount ?? 0), 0, ',', '.') }}</td>
              <td class="text-end">
                @if (\Illuminate\Support\Facades\Route::has('work-orders.show'))
                  <a href="{{ route('work-orders.show', $wo->id) }}" class="btn btn-sm btn-outline-primary">Detail WO</a>
                @elseif (\Illuminate\Support\Facades\Route::has('service-history.show') && $vehicleId)
                  <a href="{{ route('service-history.show', $vehicleId) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">
                Tidak ada riwayat servis ditemukan untuk plat <strong>{{ $plateQuery }}</strong>.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endif
@endsection
