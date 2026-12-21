@extends('inventory.layouts.app')

@section('title', 'Daftar Sparepart')

@section('content')
    <h1>Daftar Sparepart</h1>
    <p>Stok kritis (≤ min stok): <strong>{{ $lowStockCount }}</strong> item</p>
    <a class="btn" href="{{ route('inventory.spareparts.create') }}">+ Tambah Sparepart</a>
    <a class="btn" href="{{ route('inventory.spareparts.export') }}">Export Excel</a>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Stok</th>
                <th>Min Stok</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($spareparts as $sparepart)
                <tr>
                    <td>{{ $sparepart->part_code }}</td>
                    <td>
                        {{ $sparepart->name }}
                        @if ($sparepart->stock <= $sparepart->min_stock)
                            <span class="badge-low">Stok Kritis</span>
                        @endif
                    </td>
                    <td>{{ $sparepart->stock }}</td>
                    <td>{{ $sparepart->min_stock }}</td>
                    <td>Rp {{ number_format($sparepart->buy_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($sparepart->sell_price, 0, ',', '.') }}</td>
                    <td>
                        <a class="btn" href="{{ route('inventory.spareparts.edit', $sparepart) }}">Edit</a>
                        <form action="{{ route('inventory.spareparts.destroy', $sparepart) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus sparepart ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data sparepart.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 12px;">{{ $spareparts->links() }}</div>
@endsection