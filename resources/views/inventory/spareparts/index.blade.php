@extends('inventory.layouts.app')

@section('title', 'Daftar Sparepart')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Daftar Sparepart</h4>
        <p class="text-muted mb-0">
            Stok kritis (&le; min stok): <span class="badge bg-label-warning">{{ $lowStockCount }} item</span>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-success" href="{{ route('inventory.spareparts.export') }}">
            <i class="bx bx-export me-1"></i> Export Excel
        </a>
        <a class="btn btn-primary" href="{{ route('inventory.spareparts.create') }}">
            <i class="bx bx-plus me-1"></i> Tambah Sparepart
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Min Stok</th>
                    <th class="text-end">Harga Beli</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($spareparts as $sparepart)
                    <tr>
                        <td class="fw-semibold">{{ $sparepart->part_code }}</td>
                        <td>
                            {{ $sparepart->name }}
                            @if ($sparepart->stock <= $sparepart->min_stock)
                                <span class="badge bg-label-warning ms-1">Stok Kritis</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $sparepart->stock }}</td>
                        <td class="text-center">{{ $sparepart->min_stock }}</td>
                        <td class="text-end">Rp {{ number_format($sparepart->buy_price, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($sparepart->sell_price, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-warning" href="{{ route('inventory.spareparts.edit', $sparepart) }}">Edit</a>
                            <form action="{{ route('inventory.spareparts.destroy', $sparepart) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus sparepart ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data sparepart.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $spareparts->links() }}</div>
@endsection