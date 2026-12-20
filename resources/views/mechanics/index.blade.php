<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Mekanik</title>
</head>
<body>
    <h2>Master Mekanik</h2>
    <a href="{{ route('admin.mechanics.create') }}">+ Tambah Mekanik</a>
    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Nama</th><th>Telepon</th><th>Spesialisasi</th><th>Komisi (%)</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mechanics as $m)
                <tr>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->phone }}</td>
                    <td>{{ $m->specialty ?? '-' }}</td>
                    <td>{{ $m->commission_rate }}%</td>
                    <td>
                        <a href="{{ route('admin.mechanics.edit', $m) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.mechanics.destroy', $m) }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus mekanik?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data mekanik.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $mechanics->links() }}
</body>
</html>