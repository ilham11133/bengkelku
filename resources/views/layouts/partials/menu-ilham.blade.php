@php
  $menus = [
    ['route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'bx-home-circle', 'label' => 'Dashboard'],
    ['header' => 'Operasional'],
    ['route' => 'customers.index', 'pattern' => 'customers.*', 'icon' => 'bx-user', 'label' => 'Pelanggan'],
    ['route' => 'vehicles.index', 'pattern' => 'vehicles.*', 'icon' => 'bx-car', 'label' => 'Kendaraan'],
    ['route' => 'service-types.index', 'pattern' => 'service-types.*', 'icon' => 'bx-wrench', 'label' => 'Jenis Servis'],
    ['route' => 'work-orders.index', 'pattern' => 'work-orders.*', 'icon' => 'bx-clipboard', 'label' => 'Work Orders'],
    ['route' => 'service-history.index', 'pattern' => 'service-history.*', 'icon' => 'bx-history', 'label' => 'Riwayat Servis'],
    ['header' => 'Inventaris'],
    ['route' => 'inventory.spareparts.index', 'pattern' => 'inventory.spareparts.*', 'icon' => 'bx-package', 'label' => 'Sparepart'],
    ['route' => 'inventory.suppliers.index', 'pattern' => 'inventory.suppliers.*', 'icon' => 'bx-store', 'label' => 'Supplier'],
    ['route' => 'inventory.purchases.index', 'pattern' => 'inventory.purchases.*', 'icon' => 'bx-cart-alt', 'label' => 'Restock PO'],
  ];
@endphp

@foreach ($menus as $item)
  @if (isset($item['header']))
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">{{ $item['header'] }}</span>
    </li>
  @elseif (Route::has($item['route']))
    <li class="menu-item {{ request()->routeIs($item['pattern']) ? 'active' : '' }}">
      <a href="{{ route($item['route']) }}" class="menu-link">
        <i class="menu-icon tf-icons bx {{ $item['icon'] }}"></i>
        <div>{{ $item['label'] }}</div>
      </a>
    </li>
  @endif
@endforeach
