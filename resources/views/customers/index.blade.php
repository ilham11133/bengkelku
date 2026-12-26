@extends('layouts.app')

@section('title', 'Data Customer - MechDesk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold mb-0">Data Customer</h4>
  <a href="{{ route('customers.create') }}" class="btn btn-primary">
    <i class="bx bx-plus me-1"></i> Tambah Customer
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="GET" action="{{ route('customers.index') }}" class="row g-2 mb-3">
      <div class="col-md-5">
        <input type="text" name="q" value="{{ $search ?? request('q') }}" class="form-control" placeholder="Cari nama, no HP, atau alamat...">
      </div>
      <div class="col-auto">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        @if(!empty($search ?? request('q')))
          <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>

    <div class="table-responsive text-nowrap">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th>Kendaraan</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($customers as $customer)
            <tr>
              <td>{{ $customers->firstItem() + $loop->index }}</td>
              <td class="fw-semibold">{{ $customer->name }}</td>
              <td>{{ $customer->phone }}</td>
              <td>{{ $customer->address ?? '-' }}</td>
              <td><span class="badge bg-label-info">{{ $customer->vehicles_count }} unit</span></td>
              <td class="text-end">
                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus customer ini? Kendaraan terkait juga akan terhapus.')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada data customer.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $customers->links() }}
    </div>
  </div>
</div>
@endsection
