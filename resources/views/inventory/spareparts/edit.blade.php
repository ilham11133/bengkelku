@extends('inventory.layouts.app')

@section('title', 'Edit Sparepart')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Edit Sparepart</h4>
    <a href="{{ route('inventory.spareparts.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('inventory.spareparts.update', $sparepart) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="part_code" class="form-label">Kode Sparepart</label>
                            <input id="part_code" name="part_code" type="text" class="form-control" value="{{ old('part_code', $sparepart->part_code) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Sparepart</label>
                            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $sparepart->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="stock" class="form-label">Stok</label>
                            <input id="stock" name="stock" type="number" min="0" class="form-control" value="{{ old('stock', $sparepart->stock) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="min_stock" class="form-label">Minimum Stok</label>
                            <input id="min_stock" name="min_stock" type="number" min="0" class="form-control" value="{{ old('min_stock', $sparepart->min_stock) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="buy_price" class="form-label">Harga Beli</label>
                            <input id="buy_price" name="buy_price" type="number" min="0" class="form-control" value="{{ old('buy_price', $sparepart->buy_price) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="sell_price" class="form-label">Harga Jual</label>
                            <input id="sell_price" name="sell_price" type="number" min="0" class="form-control" value="{{ old('sell_price', $sparepart->sell_price) }}" required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Update</button>
                        <a href="{{ route('inventory.spareparts.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection