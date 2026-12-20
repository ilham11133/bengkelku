@extends('layouts.app')

@section('title', 'Jenis Jasa Servis - BengkelKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Jenis Jasa Servis</h4>
  <a href="{{ route('service-types.create') }}" class="btn btn-primary">
    <i class="bx bx-plus me-1"></i> Tambah Jasa
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="GET" action="{{ route('service-types.index') }}" class="row g-2 mb-3">
      <div class="col-md-5">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama jasa servis...">
      </div>
      <div class="col-auto">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        @if($search)
          <a href="{{ route('service-types.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Jasa</th>
            <th>Tarif (Rp)</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($serviceTypes as $serviceType)
            <tr>
              <td>{{ $serviceTypes->firstItem() + $loop->index }}</td>
              <td class="fw-semibold">{{ $serviceType->name }}</td>
              <td>Rp {{ number_format($serviceType->fee, 0, ',', '.') }}</td>
              <td class="text-end">
                <a href="{{ route('service-types.edit', $serviceType) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                <form action="{{ route('service-types.destroy', $serviceType) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jenis jasa servis ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted py-4">Belum ada data jenis jasa servis.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $serviceTypes->links() }}
    </div>
  </div>
</div>
@endsection
