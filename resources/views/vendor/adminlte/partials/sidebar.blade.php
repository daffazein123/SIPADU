@php
    $items = app('adminlte')->menu('sidebar');
    $sidebarTheme = config('adminlte.sidebar_theme', 'dark');
    $sidebarClasses = config('adminlte.classes_sidebar', 'bg-body-secondary shadow-sm');
    $brandUrl = auth()->check() ? route('dashboard') : url('/');
@endphp

<aside class="app-sidebar {{ $sidebarClasses }}" @if ($sidebarTheme === 'dark') data-bs-theme="dark" @endif>
        {{-- Brand SIPADU --}}
        <div class="sidebar-brand {{ config('adminlte.classes_brand') }}">
            <a href="{{ $brandUrl }}" class="brand-link sipadu-brand-link" title="Dashboard SIPADU">
                <span class="sipadu-brand-logo-box">
                    <img src="{{ asset(config('adminlte.logo_img', 'images/S.png')) }}"
                        alt="{{ config('adminlte.logo_img_alt', 'Logo SIPADU') }}"
                        class="sipadu-brand-logo">
                </span>
                <span class="brand-text {{ config('adminlte.classes_brand_text', 'fw-semibold') }} sipadu-brand-text-wrap">
                    <span class="sipadu-brand-name">{!! config('adminlte.logo', '<b>SIPA</b>DU') !!}</span>
                    <span class="sipadu-brand-sub">Arsip Perencanaan</span>
                </span>
            </a>
        </div>

    {{-- Navigasi Sidebar --}}
    <div class="sidebar-wrapper">
        <nav class="mt-1" aria-label="Navigasi utama">
            <ul class="nav sidebar-menu flex-column {{ config('adminlte.classes_sidebar_nav') }}"
                data-lte-toggle="treeview"
                data-accordion="false"
                role="menu"
                id="navigation">
                @foreach ($items as $item)
                    @include('adminlte::partials.menu-item', ['item' => $item])
                @endforeach
            </ul>
        </nav>
    </div>

    {{-- Identitas Unit di Bawah Sidebar --}}
    <div class="sipadu-sidebar-footer">
        <div class="sipadu-sidebar-unit-badge">
            <span class="sipadu-sidebar-unit-icon" aria-hidden="true">
                <i class="bi bi-building-check"></i>
            </span>
            <div class="min-w-0">
                <div class="sipadu-sidebar-unit-sub text-truncate">Disdukcapil Kab. Subang</div>
            </div>
        </div>
    </div>
</aside>
