<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris') - BengkelKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f9;
            color: #566a7f;
        }
        .card {
            border: 0;
            border-radius: 0.5rem;
            box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
        }
        .bg-label-warning {
            background-color: #fff2d6 !important;
            color: #ffab00 !important;
        }
        .bg-label-success {
            background-color: #e8fadf !important;
            color: #71dd37 !important;
        }
        .bg-label-primary {
            background-color: #e7e7ff !important;
            color: #696cff !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom mb-4 shadow-sm">
        <div class="container-xxl">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('inventory.spareparts.index') }}">
                <i class="bx bx-wrench me-1"></i> BengkelKu Inventory
            </a>
            <div class="navbar-nav flex-row gap-3">
                <a class="nav-link {{ request()->routeIs('inventory.suppliers.*') ? 'active fw-semibold text-primary' : '' }}"
                   href="{{ route('inventory.suppliers.index') }}">Suppliers</a>
                <a class="nav-link {{ request()->routeIs('inventory.spareparts.*') ? 'active fw-semibold text-primary' : '' }}"
                   href="{{ route('inventory.spareparts.index') }}">Spareparts</a>
                <a class="nav-link {{ request()->routeIs('inventory.purchases.*') ? 'active fw-semibold text-primary' : '' }}"
                   href="{{ route('inventory.purchases.index') }}">Purchases</a>
            </div>
        </div>
    </nav>

    <main class="container-xxl pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>