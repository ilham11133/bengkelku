<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Antrean Work Order</title>
</head>
<body>
    <h1>Antrean Work Order</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('work-orders.store') }}">
        @csrf
        <input type="number" name="customer_id" placeholder="Customer ID" required>
        <input type="number" name="vehicle_id" placeholder="Vehicle ID" required>
        <select name="mechanic_id">
            <option value="">-- Pilih Mekanik --</option>
            @foreach ($mechanics as $mechanic)
                <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>
            @endforeach
        </select>
        <input type="text" name="notes" placeholder="Catatan">
        <button type="submit">Buat WO</button>
    </form>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Mekanik</th>
                <th>Status</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workOrders as $wo)
                <tr>
                    <td>{{ $wo->code }}</td>
                    <td>{{ $wo->mechanic->name ?? '-' }}</td>
                    <td>{{ $wo->status }}</td>
                    <td>Rp {{ number_format($wo->total_amount, 0, ',', '.') }}</td>
                    <td><a href="{{ route('work-orders.show', $wo) }}">Detail</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $workOrders->links() }}
</body>
</html>