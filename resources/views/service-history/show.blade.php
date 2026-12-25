@extends('layouts.app')

@section('title', 'Riwayat ' . $vehicle->plate_number . ' - BengkelKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Riwayat Servis — {{ $vehicle->plate_number }}</h4>
  <div class="d-flex gap-2">
    <a href="{{ route('service-history.index', ['plate' => $vehicle->plate_number]) }}" class="btn btn-outline-secondary">Cari Plat Lain</a>
    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary">Kembali</a>
  </div>
</div>

@include('service-history._detail', ['vehicle' => $vehicle])
@endsection
