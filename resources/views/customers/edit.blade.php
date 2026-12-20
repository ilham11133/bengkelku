@extends('layouts.app')

@section('title', 'Edit Customer - BengkelKu')

@section('content')
<h4 class="mb-4">Edit Customer</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route('customers.update', $customer) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">No. HP / WhatsApp</label>
        <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $customer->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="btn btn-primary">Update</button>
      <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
