@extends('layouts.app')

@section('title', 'Work Orders - MechDesk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <h4 class="fw-bold mb-0">Work Orders</h4>

  <form method="GET" action="{{ url()->current() }}" class="d-flex flex-wrap align-items-center gap-2">
    <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control form-control-sm w-auto">
    <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control form-control-sm w-auto">

    @if (\Illuminate\Support\Facades\Route::has('work-orders.export'))
      <a href="{{ route('work-orders.export', request()->query()) }}" class="btn btn-sm btn-success text-nowrap">
        <i class="bx bx-export me-1"></i> Export Excel Laporan Servis &amp; Keuangan
      </a>
    @endif

    @if (\Illuminate\Support\Facades\Route::has('work-orders.create'))
      <a href="{{ route('work-orders.create') }}" class="btn btn-sm btn-primary text-nowrap">
        <i class="bx bx-plus me-1"></i> Tambah Work Order
      </a>
    @endif
  </form>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Kode</th>
          <th>Customer</th>
          <th>Plat Kendaraan</th>
          <th>Jenis Servis</th>
          <th>Status</th>
          <th class="text-end">Total</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($workOrders ?? collect() as $wo)
          <tr>
            <td class="fw-semibold">{{ $wo->code ?? ('WO-' . $wo->id) }}</td>
            <td>{{ $wo->customer->name ?? '-' }}</td>
            <td>{{ $wo->vehicle->plate_number ?? '-' }}</td>
            <td>{{ $wo->serviceType->name ?? '-' }}</td>
            <td><span class="badge bg-label-primary">{{ $wo->status }}</span></td>
            <td class="text-end">Rp {{ number_format((int) ($wo->grand_total ?? $wo->total_amount ?? 0), 0, ',', '.') }}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('work-orders.show', $wo) }}" class="btn btn-sm btn-outline-info">Detail</a>
                <a href="{{ route('work-orders.edit', $wo) }}" class="btn btn-sm btn-outline-warning">Edit</a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-muted py-4">Belum ada data Work Order.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
