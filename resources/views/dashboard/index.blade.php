<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard BengkelKu</title>
</head>
<body>
    <h1>Dashboard & Laporan Work Order</h1>

    <form method="GET" action="{{ route('dashboard') }}">
        <label>Dari Tanggal: <input type="date" name="start_date" value="{{ $startDate }}"></label>
        <label>Sampai Tanggal: <input type="date" name="end_date" value="{{ $endDate }}"></label>
        <button type="submit">Filter</button>
        <a href="{{ route('dashboard') }}">Reset</a>
    </form>

    <ul>
        <li>Antri: {{ $statusCounts['antri'] }}</li>
        <li>Dikerjakan: {{ $statusCounts['dikerjakan'] }}</li>
        <li>Selesai: {{ $statusCounts['selesai'] }}</li>
        <li>Dibayar: {{ $statusCounts['dibayar'] }}</li>
    </ul>

    <p>Total Omzet Terbayar: Rp {{ number_format($paidRevenue, 0, ',', '.') }}</p>
    <p>Total Komisi Mekanik: Rp {{ number_format($totalCommission, 0, ',', '.') }}</p>

    <a href="{{ route('work-orders.queue') }}">Ke Antrean Work Order</a>
</body>
</html>