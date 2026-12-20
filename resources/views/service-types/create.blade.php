@extends('layouts.app')

@section('title', 'Tambah Jenis Jasa Servis - BengkelKu')

@section('content')
<h4 class="mb-4">Tambah Jenis Jasa Servis</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route('service-types.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label class="form-label">Nama Jasa Servis</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Ganti Oli Mesin" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Tarif (Rp)</label>
        <input type="number" name="fee" value="{{ old('fee', 0) }}" min="0" step="1" class="form-control @error('fee') is-invalid @enderror" required>
        @error('fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('service-types.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
