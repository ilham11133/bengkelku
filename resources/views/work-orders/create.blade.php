@extends('layouts.app')

@section('title', 'Tambah Work Order')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Tambah Work Order</h4>
    <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('work-orders.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="customer_id" class="form-label">Customer</label>
                <select name="customer_id" id="customer_id" class="form-select" required>
                    <option value="">-- Pilih Customer --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="vehicle_id" class="form-label">Kendaraan (Plat Nomor)</label>
                <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" @selected(old('vehicle_id') == $vehicle->id)>
                            {{ $vehicle->plate_number }}
                            @if ($vehicle->brand_model)
                                - {{ $vehicle->brand_model }}
                            @endif
                            @if ($vehicle->customer)
                                ({{ $vehicle->customer->name }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="service_type_id" class="form-label">Jenis Servis</label>
                <select name="service_type_id" id="service_type_id" class="form-select">
                    <option value="">-- Pilih Jenis Servis (Opsional) --</option>
                    @foreach ($serviceTypes as $serviceType)
                        <option value="{{ $serviceType->id }}" @selected(old('service_type_id') == $serviceType->id)>
                            {{ $serviceType->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', 'pending') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="complaint" class="form-label">Keluhan</label>
                <textarea name="complaint" id="complaint" rows="3" class="form-control">{{ old('complaint') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="service_fee" class="form-label">Biaya Jasa (Rp)</label>
                    <input type="number" name="service_fee" id="service_fee" min="0"
                           value="{{ old('service_fee', 0) }}" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="parts_total" class="form-label">Total Sparepart (Rp)</label>
                    <input type="number" name="parts_total" id="parts_total" min="0"
                           value="{{ old('parts_total', 0) }}" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Work Order</button>
        </form>
    </div>
</div>
@endsection