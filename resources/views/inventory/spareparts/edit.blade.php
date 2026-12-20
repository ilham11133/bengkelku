@extends('inventory.layouts.app')

@section('title', 'Edit Sparepart')

@section('content')
    <h1>Edit Sparepart</h1>
    <form action="{{ route('inventory.spareparts.update', $sparepart) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-row">
            <label for="part_code">Kode Sparepart</label>
            <input id="part_code" name="part_code" type="text" value="{{ old('part_code', $sparepart->part_code) }}" required>
        </div>
        <div class="form-row">
            <label for="name">Nama Sparepart</label>
            <input id="name" name="name" type="text" value="{{ old('name', $sparepart->name) }}" required>
        </div>
        <div class="form-row">
            <label for="stock">Stok</label>
            <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $sparepart->stock) }}" required>
        </div>
        <div class="form-row">
            <label for="min_stock">Minimum Stok</label>
            <input id="min_stock" name="min_stock" type="number" min="0" value="{{ old('min_stock', $sparepart->min_stock) }}" required>
        </div>
        <div class="form-row">
            <label for="buy_price">Harga Beli</label>
            <input id="buy_price" name="buy_price" type="number" min="0" value="{{ old('buy_price', $sparepart->buy_price) }}" required>
        </div>
        <div class="form-row">
            <label for="sell_price">Harga Jual</label>
            <input id="sell_price" name="sell_price" type="number" min="0" value="{{ old('sell_price', $sparepart->sell_price) }}" required>
        </div>
        <button class="btn" type="submit">Update</button>
        <a href="{{ route('inventory.spareparts.index') }}">Batal</a>
    </form>
@endsection
