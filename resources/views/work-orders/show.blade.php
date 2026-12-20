<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail {{ $workOrder->code }}</title>
</head>
<body>
    <h1>Work Order {{ $workOrder->code }}</h1>
    <p>Status: <strong>{{ $workOrder->status }}</strong></p>
    <p>Mekanik: {{ $workOrder->mechanic->name ?? '-' }}</p>
    <p>Subtotal Jasa: Rp {{ number_format($workOrder->service_subtotal, 0, ',', '.') }}</p>
    <p>Subtotal Part: Rp {{ number_format($workOrder->parts_subtotal, 0, ',', '.') }}</p>
    <p>Total: Rp {{ number_format($workOrder->total_amount, 0, ',', '.') }}</p>
    <p>Komisi Mekanik: Rp {{ number_format($workOrder->mechanic_commission, 0, ',', '.') }}</p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('work-orders.services.store', $workOrder) }}">
        @csrf
        <select name="service_type_id" required>
            @foreach ($serviceTypes as $service)
                <option value="{{ $service->id }}">{{ $service->name }}</option>
            @endforeach
        </select>
        <input type="number" name="qty" value="1" min="1" required>
        <button type="submit">Tambah Jasa</button>
    </form>

    <form method="POST" action="{{ route('work-orders.parts.store', $workOrder) }}">
        @csrf
        <select name="sparepart_id" required>
            @foreach ($spareparts as $part)
                <option value="{{ $part->id }}">{{ $part->name }} (Stok: {{ $part->stock }})</option>
            @endforeach
        </select>
        <input type="number" name="qty" value="1" min="1" required>
        <button type="submit">Tambah Part</button>
    </form>

    <form method="POST" action="{{ route('work-orders.status.update', $workOrder) }}">
        @csrf
        @method('PATCH')
        <select name="status" required>
            <option value="dikerjakan">dikerjakan</option>
            <option value="selesai">selesai</option>
            <option value="dibayar">dibayar</option>
        </select>
        <button type="submit">Update Status</button>
    </form>

    <a href="{{ route('work-orders.queue') }}">Kembali ke Antrean</a>
</body>
</html>