<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mekanik</title>
</head>
<body>
    <h2>Edit Mekanik</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.mechanics.update', $mechanic) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Nama</label><br>
            <input type="text" name="name" value="{{ old('name', $mechanic->name) }}" required>
        </div>
        <div>
            <label>Telepon</label><br>
            <input type="text" name="phone" value="{{ old('phone', $mechanic->phone) }}" required>
        </div>
        <div>
            <label>Spesialisasi</label><br>
            <input type="text" name="specialty" value="{{ old('specialty', $mechanic->specialty) }}">
        </div>
        <div>
            <label>Komisi (%)</label><br>
            <input type="number" step="0.01" min="0" max="100" name="commission_rate" value="{{ old('commission_rate', $mechanic->commission_rate) }}" required>
        </div>
        <button type="submit">Update</button>
        <a href="{{ route('admin.mechanics.index') }}">Kembali</a>
    </form>
</body>
</html>