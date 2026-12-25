<li class="menu-header small text-uppercase">
  <span class="menu-header-text">Layanan &amp; Riwayat</span>
</li>

@if(\Illuminate\Support\Facades\Route::has('customers.index'))
  <li class="menu-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
    <a href="{{ route('customers.index') }}" class="menu-link">
      <i class="menu-icon tf-icons bx bx-user"></i>
      <div>Pelanggan</div>
    </a>
  </li>
@endif

@if(\Illuminate\Support\Facades\Route::has('vehicles.index'))
  <li class="menu-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
    <a href="{{ route('vehicles.index') }}" class="menu-link">
      <i class="menu-icon tf-icons bx bx-car"></i>
      <div>Kendaraan</div>
    </a>
  </li>
@endif

@if(\Illuminate\Support\Facades\Route::has('service-types.index'))
  <li class="menu-item {{ request()->routeIs('service-types.*') ? 'active' : '' }}">
    <a href="{{ route('service-types.index') }}" class="menu-link">
      <i class="menu-icon tf-icons bx bx-wrench"></i>
      <div>Jenis Servis</div>
    </a>
  </li>
@endif

@if(\Illuminate\Support\Facades\Route::has('service-history.index'))
  <li class="menu-item {{ request()->routeIs('service-history.*') ? 'active' : '' }}">
    <a href="{{ route('service-history.index') }}" class="menu-link">
      <i class="menu-icon tf-icons bx bx-history"></i>
      <div>Riwayat Servis</div>
    </a>
  </li>
@endif

@unless(\Illuminate\Support\Facades\View::exists('layouts.partials.menu-syakir'))
  <li class="menu-header small text-uppercase">
    <span class="menu-header-text">Inventaris</span>
  </li>

  @if(\Illuminate\Support\Facades\Route::has('inventory.spareparts.index'))
    <li class="menu-item {{ request()->routeIs('inventory.spareparts.*') ? 'active' : '' }}">
      <a href="{{ route('inventory.spareparts.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-package"></i>
        <div>Master Sparepart</div>
      </a>
    </li>
  @endif

  @if(\Illuminate\Support\Facades\Route::has('inventory.suppliers.index'))
    <li class="menu-item {{ request()->routeIs('inventory.suppliers.*') ? 'active' : '' }}">
      <a href="{{ route('inventory.suppliers.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-store"></i>
        <div>Master Supplier</div>
      </a>
    </li>
  @endif

  @if(\Illuminate\Support\Facades\Route::has('inventory.purchases.index'))
    <li class="menu-item {{ request()->routeIs('inventory.purchases.*') ? 'active' : '' }}">
      <a href="{{ route('inventory.purchases.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-cart-add"></i>
        <div>Restock PO</div>
      </a>
    </li>
  @endif
@endunless
