<nav class="app-header {{ config('adminlte.classes_topnav', 'navbar-expand bg-body') }} navbar sipadu-navbar">
    <div class="{{ config('adminlte.classes_topnav_container', 'container-fluid') }}">

        {{-- Sisi Kiri --}}
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link sipadu-nav-toggle"
                   data-lte-toggle="sidebar"
                   href="#"
                   role="button"
                   aria-label="Buka atau tutup menu samping">
                    <i class="bi bi-list fs-5" aria-hidden="true"></i>
                </a>
            </li>

           {{-- <li class="nav-item d-none d-md-flex align-items-center ms-2">
                <div class="sipadu-topbar-context">
                    <span class="sipadu-topbar-agency">Disdukcapil Kabupaten Subang</span>
                    <span class="sipadu-topbar-divider" aria-hidden="true">/</span>
                    <span class="sipadu-topbar-unit">Bagian Perencanaan</span>
                </div>
            </li>  --}}
        </ul>
        {{-- Sisi Kanan --}}
        <ul class="navbar-nav ms-auto align-items-center gap-2">
            @if (config('adminlte.usermenu_enabled', true))
                <li class="nav-item d-none d-sm-block" aria-hidden="true">
                    <span class="sipadu-navbar-sep d-block"></span>
                </li>
                @include('adminlte::partials.usermenu')
            @endif
        </ul>

    </div>
</nav>

@include('adminlte::partials.command-palette')
