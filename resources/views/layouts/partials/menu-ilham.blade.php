@php
  $role = auth()->user()?->role;
  $isAdmin = $role === 'admin';
  $isMechanic = $role === 'mekanik';
  $isStaff = in_array($role, ['admin', 'mekanik'], true);
  $isCustomer = $role === 'customer';
@endphp

@if ($isStaff && \Illuminate\Support\Facades\Route::has('dashboard'))
  <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <a href="{{ route('dashboard') }}" class="menu-link">
      <i class="menu-icon tf-icons bx bx-home-circle"></i>
      <div>Dashboard</div>
    </a>
  </li>
@endif

@if ($isCustomer && \Illuminate\Support\Facades\Route::has('service-history.index'))
  <li class="menu-item {{ request()->routeIs('service-history.*') ? 'active' : '' }}">
    <a href="{{ route('service-history.index') }}" class="menu-link">
      <i class="menu-icon tf-icons bx bx-history"></i>
      <div>Riwayat Servis Saya</div>
    </a>
  </li>
@endif

@if ($isCustomer && \Illuminate\Support\Facades\Route::has('vehicles.index'))
  <li class="menu-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
    <a href="{{ route('vehicles.index') }}" class="menu-link">
      <i class="menu-icon tf-icons bx bx-car"></i>
      <div>Kendaraan Saya</div>
    </a>
  </li>
@endif

@if ($isStaff)
  <li class="menu-header small text-uppercase">
    <span class="menu-header-text">Operasional</span>
  </li>

  @if ($isAdmin && \Illuminate\Support\Facades\Route::has('customers.index'))
    <li class="menu-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
      <a href="{{ route('customers.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-user"></i>
        <div>Pelanggan</div>
      </a>
    </li>
  @endif

  @if ($isAdmin && \Illuminate\Support\Facades\Route::has('vehicles.index'))
    <li class="menu-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
      <a href="{{ route('vehicles.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-car"></i>
        <div>Kendaraan</div>
      </a>
    </li>
  @endif

  @if ($isAdmin && \Illuminate\Support\Facades\Route::has('service-types.index'))
    <li class="menu-item {{ request()->routeIs('service-types.*') ? 'active' : '' }}">
      <a href="{{ route('service-types.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-wrench"></i>
        <div>Jenis Servis</div>
      </a>
    </li>
  @endif

  @if (\Illuminate\Support\Facades\Route::has('work-orders.queue'))
    <li class="menu-item {{ request()->routeIs('work-orders.queue') ? 'active' : '' }}">
      <a href="{{ route('work-orders.queue') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-list-check"></i>
        <div>Antrean WO</div>
      </a>
    </li>
  @endif

  @if ($isAdmin && \Illuminate\Support\Facades\Route::has('work-orders.index'))
    <li class="menu-item {{ request()->routeIs('work-orders.index') ? 'active' : '' }}">
      <a href="{{ route('work-orders.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-clipboard"></i>
        <div>Work Orders</div>
      </a>
    </li>
  @endif

  @if (\Illuminate\Support\Facades\Route::has('service-history.index'))
    <li class="menu-item {{ request()->routeIs('service-history.*') ? 'active' : '' }}">
      <a href="{{ route('service-history.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-history"></i>
        <div>Riwayat Servis</div>
      </a>
    </li>
  @endif
@endif

@if ($isAdmin)
  <li class="menu-header small text-uppercase">
    <span class="menu-header-text">Inventaris</span>
  </li>

  @if (\Illuminate\Support\Facades\Route::has('inventory.spareparts.index'))
    <li class="menu-item {{ request()->routeIs('inventory.spareparts.*') ? 'active' : '' }}">
      <a href="{{ route('inventory.spareparts.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-package"></i>
        <div>Sparepart</div>
      </a>
    </li>
  @endif

  @if (\Illuminate\Support\Facades\Route::has('inventory.suppliers.index'))
    <li class="menu-item {{ request()->routeIs('inventory.suppliers.*') ? 'active' : '' }}">
      <a href="{{ route('inventory.suppliers.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-store"></i>
        <div>Supplier</div>
      </a>
    </li>
  @endif

  @if (\Illuminate\Support\Facades\Route::has('inventory.purchases.index'))
    <li class="menu-item {{ request()->routeIs('inventory.purchases.*') ? 'active' : '' }}">
      <a href="{{ route('inventory.purchases.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-cart-add"></i>
        <div>Restock PO</div>
      </a>
    </li>
  @endif
@endif
