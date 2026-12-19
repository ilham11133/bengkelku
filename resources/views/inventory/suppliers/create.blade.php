@extends('inventory.layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
    <h1>Tambah Supplier</h1>
    <form action="{{ route('inventory.suppliers.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <label for="name">Nama Supplier</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required>
        </div>
        <div class="form-row">
            <label for="phone">Telepon</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required>
        </div>
        <div class="form-row">
            <label for="address">Alamat</label>
            <textarea id="address" name="address" rows="3">{{ old('address') }}</textarea>
        </div>
        <button class="btn" type="submit">Simpan</button>
        <a href="{{ route('inventory.suppliers.index') }}">Batal</a>
    </form>
@endsection
