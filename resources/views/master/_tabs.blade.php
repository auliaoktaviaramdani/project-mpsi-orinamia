<nav class="subtab-strip" aria-label="Navigasi Data Master" style="margin-bottom:18px;">
  @can('admin')
  <a href="{{ route('master.pelanggan.index') }}"
     class="subtab-link {{ request()->routeIs('master.pelanggan.*') ? 'active' : '' }}">
    <i class="ph ph-buildings" aria-hidden="true"></i>
    Pelanggan
  </a>
  @endcan
  @can('owner')
  <a href="{{ route('master.supplier.index') }}"
     class="subtab-link {{ request()->routeIs('master.supplier.*') ? 'active' : '' }}">
    <i class="ph ph-truck" aria-hidden="true"></i>
    Supplier
  </a>
  <a href="{{ route('master.bahan.index') }}"
     class="subtab-link {{ request()->routeIs('master.bahan.*') ? 'active' : '' }}">
    <i class="ph ph-swatches" aria-hidden="true"></i>
    Bahan Baku
  </a>
  @endcan
</nav>
