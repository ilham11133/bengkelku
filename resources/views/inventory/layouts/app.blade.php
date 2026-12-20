<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris') - Bengkelku</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f8fafc; color: #0f172a; }
        nav { display: flex; gap: 12px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #cbd5e1; }
        nav a { text-decoration: none; color: #1d4ed8; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #e2e8f0; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px; margin-bottom: 12px; border-radius: 4px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; margin-bottom: 12px; border-radius: 4px; }
        .badge-low { background: #fef08a; color: #854d0e; padding: 2px 6px; border-radius: 4px; font-size: 12px; font-weight: 700; }
        .btn { display: inline-block; padding: 6px 10px; background: #2563eb; color: #fff; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; }
        .btn-danger { background: #dc2626; }
        .form-row { margin-bottom: 12px; }
        .form-row label { display: block; font-weight: 600; margin-bottom: 4px; }
        .form-row input, .form-row textarea { width: 100%; max-width: 480px; padding: 8px; border: 1px solid #94a3b8; border-radius: 4px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('inventory.suppliers.index') }}">Suppliers</a>
        <a href="{{ route('inventory.spareparts.index') }}">Spareparts</a>
        <a href="{{ route('inventory.purchases.index') }}">Purchases</a>
    </nav>

    @if (session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert-err">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-err">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>
