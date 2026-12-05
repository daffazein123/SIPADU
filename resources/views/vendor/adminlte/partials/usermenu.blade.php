@php
    $user = auth()->user();
    $name = $user->name ?? ($user->email ?? 'Pengguna');
    $email = $user->email ?? '-';
    $memberSince = $user?->created_at
        ? $user->created_at->timezone('Asia/Jakarta')->format('d M Y')
        : null;

    $initials = collect(preg_split('/\s+/', trim($name)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $initials = $initials !== '' ? $initials : 'U';
@endphp

<li class="nav-item dropdown user-menu sipadu-user-menu">
    <a href="#"
       class="nav-link dropdown-toggle d-flex align-items-center gap-2 sipadu-user-trigger"
       data-bs-toggle="dropdown"
       aria-expanded="false">
        <span class="sipadu-avatar-badge" aria-hidden="true">{{ $initials }}</span>

        <span class="d-none d-md-flex flex-column text-start lh-sm">
            <span class="sipadu-user-name">{{ $name }}</span>
            <span class="sipadu-user-role">Pegawai Perencanaan</span>
        </span>
        <i class="bi bi-chevron-down sipadu-user-caret d-none d-md-inline ms-1" aria-hidden="true"></i>
    </a>

    <ul class="dropdown-menu dropdown-menu-end sipadu-user-dropdown">
        <li class="sipadu-user-dropdown-header">
            <div class="d-flex align-items-center gap-3">
                <span class="sipadu-avatar-badge sipadu-avatar-badge-lg" aria-hidden="true">{{ $initials }}</span>
                <div class="min-w-0">
                    <div class="fw-semibold text-dark text-truncate">{{ $name }}</div>
                    <div class="small text-muted text-truncate">{{ $email }}</div>
                    @if ($memberSince)
                        <div class="sipadu-user-since mt-1">
                            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                            Terdaftar sejak {{ $memberSince }}
                        </div>
                    @endif
                </div>
            </div>
        </li>

        <li><hr class="dropdown-divider my-0"></li>

        <li class="p-2">
            <a href="{{ route('logout') }}"
               class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2"
               onclick="event.preventDefault(); document.getElementById('adminlte-logout-form').submit();">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                <span>Keluar</span>
            </a>

            <form id="adminlte-logout-form"
                  action="{{ route('logout') }}"
                  method="POST"
                  class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</li>
