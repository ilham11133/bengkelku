@extends('inventory.layouts.app')

@section('title', 'Edit Supplier')

@section('content')
    <h1>Edit Supplier</h1>
    <form action="{{ route('inventory.suppliers.update', $supplier) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-row">
            <label for="name">Nama Supplier</label>
            <input id="name" name="name" type="text" value="{{ old('name', $supplier->name) }}" required>
        </div>
        <div class="form-row">
            <label for="phone">Telepon</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $supplier->phone) }}" required>
        </div>
        <div class="form-row">
            <label for="address">Alamat</label>
            <textarea id="address" name="address" rows="3">{{ old('address', $supplier->address) }}</textarea>
        </div>
        <button class="btn" type="submit">Update</button>
        <a href="{{ route('inventory.suppliers.index') }}">Batal</a>
    </form>
@endsection
