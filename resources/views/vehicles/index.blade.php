@extends('layouts.app')

@section('title', 'Data Kendaraan - BengkelKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Data Kendaraan</h4>
  <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
    <i class="bx bx-plus me-1"></i> Tambah Kendaraan
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="GET" action="{{ route('vehicles.index') }}" class="row g-2 mb-3">
      <div class="col-md-5">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari plat nomor, merek/model, atau pemilik...">
      </div>
      <div class="col-auto">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        @if($search)
          <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Plat Nomor</th>
            <th>Merek / Model</th>
            <th>Tahun</th>
            <th>Pemilik</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($vehicles as $vehicle)
            <tr>
              <td>{{ $vehicles->firstItem() + $loop->index }}</td>
              <td class="fw-semibold">{{ $vehicle->plate_number }}</td>
              <td>{{ $vehicle->brand_model }}</td>
              <td>{{ $vehicle->year }}</td>
              <td>{{ $vehicle->customer?->name ?? '-' }}</td>
              <td class="text-end">
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada data kendaraan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $vehicles->links() }}
    </div>
  </div>
</div>
@endsection
