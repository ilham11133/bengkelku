@extends('layouts.app')

@section('title', 'Detail Customer - BengkelKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Detail Customer</h4>
  <div>
    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body">
    <p class="mb-1"><strong>Nama:</strong> {{ $customer->name }}</p>
    <p class="mb-1"><strong>No. HP:</strong> {{ $customer->phone }}</p>
    <p class="mb-0"><strong>Alamat:</strong> {{ $customer->address ?? '-' }}</p>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar Kendaraan</h5>
    <a href="{{ route('vehicles.create') }}" class="btn btn-sm btn-primary">+ Tambah Kendaraan</a>
  </div>
  <div class="card-body">
    <table class="table table-sm">
      <thead>
        <tr>
          <th>Plat Nomor</th>
          <th>Merek / Model</th>
          <th>Tahun</th>
        </tr>
      </thead>
      <tbody>
        @forelse($customer->vehicles as $vehicle)
          <tr>
            <td class="fw-semibold">{{ $vehicle->plate_number }}</td>
            <td>{{ $vehicle->brand_model }}</td>
            <td>{{ $vehicle->year }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="3" class="text-muted">Belum ada kendaraan terdaftar.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
