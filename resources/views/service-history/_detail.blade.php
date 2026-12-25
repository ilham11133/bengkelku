<div class="card mb-4">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-3">
        <small class="text-muted d-block">Plat Nomor</small>
        <span class="fw-bold fs-6">{{ $vehicle->plate_number }}</span>
      </div>
      <div class="col-md-3">
        <small class="text-muted d-block">Kendaraan</small>
        <span>{{ $vehicle->brand_model }} ({{ $vehicle->year ?? '-' }})</span>
      </div>
      <div class="col-md-3">
        <small class="text-muted d-block">Pemilik</small>
        <span>{{ $vehicle->customer->name ?? '-' }}</span>
      </div>
      <div class="col-md-3">
        <small class="text-muted d-block">Telepon</small>
        <span>{{ $vehicle->customer->phone ?? '-' }}</span>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar Work Order ({{ $vehicle->workOrders->count() }})</h5>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Kode WO</th>
          <th>Tanggal</th>
          <th>Jenis Jasa</th>
          <th>Keluhan</th>
          <th>Status</th>
          <th class="text-end">Total</th>
        </tr>
      </thead>
      <tbody>
        @forelse($vehicle->workOrders as $wo)
          <tr>
            <td class="fw-semibold">{{ $wo->code ?? ('WO-' . $wo->id) }}</td>
            <td>{{ optional($wo->completed_at ?? $wo->created_at)->format('d M Y') }}</td>
            <td>{{ $wo->serviceType->name ?? '-' }}</td>
            <td>{{ $wo->complaint ?? '-' }}</td>
            <td><span class="badge bg-label-primary">{{ $wo->status }}</span></td>
            <td class="text-end">Rp {{ number_format($wo->grand_total ?? 0, 0, ',', '.') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat servis untuk kendaraan ini.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
