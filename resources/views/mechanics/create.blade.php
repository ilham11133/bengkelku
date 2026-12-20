<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mekanik</title>
</head>
<body>
    <h2>Tambah Mekanik</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.mechanics.store') }}">
        @csrf
        <div>
            <label>Nama</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>Telepon</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}" required>
        </div>
        <div>
            <label>Spesialisasi</label><br>
            <input type="text" name="specialty" value="{{ old('specialty') }}">
        </div>
        <div>
            <label>Komisi (%)</label><br>
            <input type="number" step="0.01" min="0" max="100" name="commission_rate" value="{{ old('commission_rate', 10) }}" required>
        </div>
        <button type="submit">Simpan</button>
        <a href="{{ route('admin.mechanics.index') }}">Kembali</a>
    </form>
</body>
</html>