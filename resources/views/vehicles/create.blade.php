@extends('layouts.app')

@section('title', 'Tambah Kendaraan - BengkelKu')

@section('content')
<h4 class="mb-4">Tambah Kendaraan</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route('vehicles.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label class="form-label">Pemilik (Customer)</label>
        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
          <option value="">-- Pilih Customer --</option>
          @foreach($customers as $customer)
            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
              {{ $customer->name }} ({{ $customer->phone }})
            </option>
          @endforeach
        </select>
        @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Plat Nomor</label>
        <input type="text" name="plate_number" value="{{ old('plate_number') }}" class="form-control @error('plate_number') is-invalid @enderror" placeholder="Contoh: BK 1234 ABC" required>
        @error('plate_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Merek / Model</label>
        <input type="text" name="brand_model" value="{{ old('brand_model') }}" class="form-control @error('brand_model') is-invalid @enderror" placeholder="Contoh: Toyota Avanza" required>
        @error('brand_model') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="year" value="{{ old('year', date('Y')) }}" class="form-control @error('year') is-invalid @enderror" required>
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
