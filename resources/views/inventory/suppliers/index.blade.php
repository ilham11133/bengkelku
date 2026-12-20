@extends('inventory.layouts.app')

@section('title', 'Daftar Supplier')

@section('content')
    <h1>Daftar Supplier</h1>
    <a class="btn" href="{{ route('inventory.suppliers.create') }}">+ Tambah Supplier</a>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->phone }}</td>
                    <td>{{ $supplier->address ?? '-' }}</td>
                    <td>
                        <a class="btn" href="{{ route('inventory.suppliers.edit', $supplier) }}">Edit</a>
                        <form action="{{ route('inventory.suppliers.destroy', $supplier) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data supplier.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 12px;">{{ $suppliers->links() }}</div>
@endsection
