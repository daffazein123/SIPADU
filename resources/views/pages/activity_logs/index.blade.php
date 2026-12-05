@extends('adminlte::page')

@section('title', 'Riwayat Aktivitas SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
        <div>
            <h1 class="mb-1">Riwayat Aktivitas</h1>
            <p class="text-muted small mb-0">
                Catatan dan pemantauan aktivitas pengelolaan arsip dokumen SIPADU.
            </p>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ request()->fullUrl() }}"
               class="btn btn-outline-primary btn-sm sipadu-header-btn d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                <span>Muat Ulang</span>
            </a>
        </div>
    </div>
@stop

@section('content')
    @php
        $activityMeta = [
            'CREATE' => [
                'label' => 'Tambah',
                'icon' => 'bi-plus-circle',
                'class' => 'sipadu-log-badge-create',
            ],
            'UPDATE' => [
                'label' => 'Ubah',
                'icon' => 'bi-pencil-square',
                'class' => 'sipadu-log-badge-update',
            ],
            'DELETE' => [
                'label' => 'Hapus',
                'icon' => 'bi-trash',
                'class' => 'sipadu-log-badge-delete',
            ],
            'DOWNLOAD' => [
                'label' => 'Unduh',
                'icon' => 'bi-download',
                'class' => 'sipadu-log-badge-download',
            ],
        ];
    @endphp

    {{-- Filter & Pencarian Aktivitas --}}
    <div class="card sipadu-filter-card mb-3">
        <div class="card-body">
            <form action="{{ route('activity-logs.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Aktivitas</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </span>
                            <input
                                type="text"
                                id="search"
                                name="search"
                                class="form-control"
                                placeholder="Deskripsi aktivitas atau nama pengguna..."
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="activity" class="form-label small fw-semibold text-muted mb-1">Jenis Aktivitas</label>
                        <select name="activity" id="activity" class="form-select">
                            <option value="">Semua Aktivitas</option>
                            @foreach ($activityMeta as $type => $meta)
                                <option value="{{ $type }}"
                                    {{ request('activity') === $type ? 'selected' : '' }}>
                                    {{ $meta['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1">
                                <i class="bi bi-funnel" aria-hidden="true"></i>
                                <span>Filter</span>
                            </button>

                            <a href="{{ route('activity-logs.index') }}"
                               class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                <span>Reset</span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Riwayat Aktivitas --}}
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3 class="card-title">
                <i class="bi bi-clock-history me-2" aria-hidden="true"></i>
                Daftar Aktivitas Pengguna
            </h3>

            <span class="badge badge-sipadu-soft tabular-nums">
                Total: {{ number_format($activities->total(), 0, ',', '.') }} aktivitas
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sipadu-clean-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 56px;">No.</th>
                            <th class="text-nowrap">Pengguna</th>
                            <th class="text-center" style="width: 120px;">Aktivitas</th>
                            <th>Dokumen Terkait</th>
                            <th>Deskripsi</th>
                            <th class="text-nowrap" style="width: 190px;">Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($activities as $activity)
                            @php
                                $meta = $activityMeta[$activity->activity] ?? [
                                    'label' => $activity->activity,
                                    'icon' => 'bi-activity',
                                    'class' => 'sipadu-log-badge-default',
                                ];
                            @endphp
                            <tr>
                                <td class="text-center text-muted small tabular-nums">
                                    {{ $activities->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark small">
                                        {{ $activity->user->name ?? 'Pengguna tidak tersedia' }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="sipadu-log-badge {{ $meta['class'] }}">
                                        <i class="bi {{ $meta['icon'] }} me-1" aria-hidden="true"></i>
                                        {{ $meta['label'] }}
                                    </span>
                                </td>

                                <td>
                                    @if ($activity->subject instanceof \App\Models\Document)
                                        <a href="{{ route('documents.show', $activity->subject->id) }}"
                                           class="fw-semibold text-dark text-decoration-none sipadu-table-link small">
                                            <i class="bi {{ $activity->subject->fileIconClass() }} me-1" aria-hidden="true"></i>
                                            {{ $activity->subject->title }}
                                        </a>
                                    @elseif ($activity->subject_id)
                                        <span class="small text-muted fst-italic">
                                            Dokumen telah dihapus (#{{ $activity->subject_id }})
                                        </span>
                                    @else
                                        <span class="small text-muted">-</span>
                                    @endif
                                </td>

                                <td class="small text-dark">
                                    {{ $activity->description ?? '-' }}
                                </td>

                                <td class="text-nowrap small text-muted tabular-nums">
                                    {{ $activity->created_at
                                        ? $activity->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i:s') . ' WIB'
                                        : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="sipadu-empty-state">
                                        <span class="sipadu-empty-icon">
                                            <i class="bi bi-inbox" aria-hidden="true"></i>
                                        </span>
                                        <div class="fw-semibold text-dark small mt-2">Belum Ada Riwayat Aktivitas</div>
                                        <p class="text-muted sipadu-empty-desc mb-0">
                                            @if (request()->filled('search') || request()->filled('activity'))
                                                Tidak ditemukan aktivitas yang sesuai dengan pencarian atau filter.
                                            @else
                                                Belum ada catatan aktivitas pengelolaan dokumen di sistem.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($activities->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small tabular-nums">
                    Menampilkan
                    <strong>{{ $activities->firstItem() }}</strong>
                    sampai
                    <strong>{{ $activities->lastItem() }}</strong>
                    dari
                    <strong>{{ $activities->total() }}</strong>
                    aktivitas
                </div>

                <div>
                    {{ $activities->links() }}
                </div>
            </div>
        @endif
    </div>
@stop
