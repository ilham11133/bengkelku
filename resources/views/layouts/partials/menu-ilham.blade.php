<li class="menu-header small text-uppercase">
  <span class="menu-header-text">Layanan & Pelanggan</span>
</li>
<li class="menu-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
  <a href="{{ route('customers.index') }}" class="menu-link">
    <i class="menu-icon bx bx-user"></i>
    <div>Data Customer</div>
  </a>
</li>
<li class="menu-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
  <a href="{{ route('vehicles.index') }}" class="menu-link">
    <i class="menu-icon bx bx-car"></i>
    <div>Data Kendaraan</div>
  </a>
</li>
<li class="menu-item {{ request()->routeIs('service-types.*') ? 'active' : '' }}">
  <a href="{{ route('service-types.index') }}" class="menu-link">
    <i class="menu-icon bx bx-wrench"></i>
    <div>Jenis Jasa Servis</div>
  </a>
</li>

