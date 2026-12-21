<table>
    <thead>
        <tr>
            <th>Kode WO</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Customer</th>
            <th>Plat / Kendaraan</th>
            <th>Jenis Servis</th>
            <th>Biaya Jasa</th>
            <th>Total Sparepart</th>
            <th>Grand Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($workOrders as $wo)
            <tr>
                <td>{{ $wo->code }}</td>
                <td>{{ optional($wo->created_at)->format('Y-m-d H:i') }}</td>
                <td>{{ $wo->status }}</td>
                <td>{{ $wo->customer->name ?? '-' }}</td>
                <td>{{ $wo->vehicle->plate_number ?? '-' }}</td>
                <td>{{ $wo->serviceType->name ?? '-' }}</td>
                <td>{{ (int) $wo->service_fee }}</td>
                <td>{{ (int) $wo->parts_total }}</td>
                <td>{{ (int) $wo->grand_total }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6">Total</th>
            <th>{{ $totalServiceFee }}</th>
            <th>{{ $totalParts }}</th>
            <th>{{ $grandTotal }}</th>
        </tr>
    </tfoot>
</table>