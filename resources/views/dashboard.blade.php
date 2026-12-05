@extends('adminlte::page')

@section('title', 'Dashboard SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <div>
            <h1 class="mb-1">Dashboard SIPADU</h1>
            <p class="text-muted small mb-0">
                Selamat datang, <span class="fw-semibold text-dark">{{ Auth::user()->name }}</span> &middot;
                Ringkasan arsip dokumen perencanaan ({{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }})
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <a href="{{ route('documents.create') }}"
               class="btn btn-primary btn-sm sipadu-header-cta d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Dokumen</span>
            </a>
        </div>
    </div>
@stop

@section('content')
    @php
        $categoryPalette = [
            '#0f2942',
            '#1d4ed8',
            '#0ea5e9',
            '#475569',
            '#0d9488',
            '#64748b',
            '#3b82f6',
            '#94a3b8',
        ];

        $yearChartSeries = [[
            'label' => 'Jumlah Dokumen',
            'data' => $yearTotals,
            'backgroundColor' => '#0f2942',
            'hoverBackgroundColor' => '#1b436b',
            'borderRadius' => 6,
            'maxBarThickness' => 40,
        ]];

        $yearChartOptions = [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'x' => [
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                    'grid' => ['color' => 'rgba(15, 41, 66, 0.06)'],
                ],
            ],
        ];

        $categoryChartSeries = [[
            'label' => 'Dokumen',
            'data' => $categoryTotals,
            'backgroundColor' => array_map(
                fn ($index) => $categoryPalette[$index % count($categoryPalette)],
                array_keys($categoryLabels)
            ),
            'borderWidth' => 2,
            'borderColor' => '#ffffff',
        ]];

        $categoryChartOptions = [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'cutout' => '66%',
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'boxWidth' => 8,
                        'padding' => 14,
                    ],
                ],
            ],
        ];

        $activityBadgeMap = [
            'CREATE' => ['label' => 'Tambah', 'class' => 'sipadu-log-badge-create', 'icon' => 'bi-plus-circle'],
            'UPDATE' => ['label' => 'Ubah', 'class' => 'sipadu-log-badge-update', 'icon' => 'bi-pencil-square'],
            'DELETE' => ['label' => 'Hapus', 'class' => 'sipadu-log-badge-delete', 'icon' => 'bi-trash'],
            'DOWNLOAD' => ['label' => 'Unduh', 'class' => 'sipadu-log-badge-download', 'icon' => 'bi-download'],
        ];
    @endphp

    {{-- Tiga Kartu KPI Utama --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="card sipadu-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="sipadu-kpi-label">Total Dokumen</div>
                            <div class="sipadu-kpi-value tabular-nums">{{ number_format($totalDocuments, 0, ',', '.') }}</div>
                        </div>
                        <span class="sipadu-kpi-icon">
                            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="sipadu-kpi-meta">
                        <a href="{{ route('documents.index') }}" class="sipadu-kpi-link">
                            <span>Lihat semua dokumen</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card sipadu-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="sipadu-kpi-label">Dokumen Tahun Ini ({{ now()->year }})</div>
                            <div class="sipadu-kpi-value tabular-nums">{{ number_format($documentsThisYear, 0, ',', '.') }}</div>
                        </div>
                        <span class="sipadu-kpi-icon">
                            <i class="bi bi-calendar-check" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="sipadu-kpi-meta">
                        <a href="{{ route('documents.index', ['year' => now()->year]) }}" class="sipadu-kpi-link">
                            <span>Arsip tahun {{ now()->year }}</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card sipadu-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="sipadu-kpi-label">Kategori Dokumen</div>
                            <div class="sipadu-kpi-value tabular-nums">{{ number_format($totalCategories, 0, ',', '.') }}</div>
                        </div>
                        <span class="sipadu-kpi-icon">
                            <i class="bi bi-folder2-open" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="sipadu-kpi-meta">
                        <a href="{{ route('categories.index') }}" class="sipadu-kpi-link">
                            <span>Kelola kategori</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Chart.js: Dokumen per Tahun & Distribusi per Kategori --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h3 class="card-title">
                        <i class="bi bi-bar-chart-fill me-2" aria-hidden="true"></i>
                        Dokumen per Tahun
                    </h3>
                    <span class="badge badge-sipadu-soft">Grafik Batang</span>
                </div>
                <div class="card-body">
                    @if (!empty($yearLabels))
                        <x-adminlte-chart
                            id="sipadu-documents-year-chart"
                            type="bar"
                            :categories="$yearLabels"
                            :series="$yearChartSeries"
                            :options="$yearChartOptions"
                            height="240px"
                        />
                    @else
                        <div class="sipadu-empty-state">
                            <span class="sipadu-empty-icon">
                                <i class="bi bi-bar-chart" aria-hidden="true"></i>
                            </span>
                            <div class="fw-semibold text-dark small mt-2">Belum ada data dokumen per tahun</div>
                            <p class="text-muted sipadu-empty-desc mb-0">
                                Grafik batang akan muncul otomatis setelah dokumen perencanaan diunggah.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h3 class="card-title">
                        <i class="bi bi-pie-chart-fill me-2" aria-hidden="true"></i>
                        Distribusi Dokumen per Kategori
                    </h3>
                    <span class="badge badge-sipadu-soft">{{ $totalCategories }} Kategori</span>
                </div>
                <div class="card-body">
                    @if ($hasCategoryDocuments)
                        <x-adminlte-chart
                            id="sipadu-documents-category-chart"
                            type="doughnut"
                            :categories="$categoryLabels"
                            :series="$categoryChartSeries"
                            :options="$categoryChartOptions"
                            height="240px"
                        />
                    @else
                        <div class="sipadu-empty-state">
                            <span class="sipadu-empty-icon">
                                <i class="bi bi-pie-chart" aria-hidden="true"></i>
                            </span>
                            <div class="fw-semibold text-dark small mt-2">Belum ada distribusi dokumen pada kategori</div>
                            <p class="text-muted sipadu-empty-desc mb-2">
                                @if ($documentsByCategory->isNotEmpty())
                                    {{ $documentsByCategory->count() }} kategori tersedia dan siap diisi dokumen.
                                @else
                                    Belum ada kategori dokumen yang terdaftar.
                                @endif
                            </p>
                            @if ($documentsByCategory->isNotEmpty())
                                <div class="d-flex flex-wrap justify-content-center gap-1">
                                    @foreach ($documentsByCategory as $category)
                                        <span class="badge text-bg-light border fw-medium">
                                            {{ $category->name }} ({{ $category->documents_count }})
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Bawah Komposisi 7:5: 5 Dokumen Terbaru & 5 Aktivitas Terbaru --}}
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h3 class="card-title">
                        <i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>
                        Dokumen Terbaru
                    </h3>
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-primary btn-sm py-1 px-2 small">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    @if ($recentDocuments->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 sipadu-clean-table">
                                <thead>
                                    <tr>
                                        <th>Dokumen</th>
                                        <th>Kategori</th>
                                        <th class="text-nowrap">Tahun &amp; Format</th>
                                        <th class="text-nowrap text-end">Diunggah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentDocuments as $document)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-start gap-2">
                                                    <i class="bi {{ $document->fileIconClass() }} mt-1 fs-6 flex-shrink-0" aria-hidden="true"></i>
                                                    <div class="min-w-0">
                                                        <a href="{{ route('documents.show', $document->id) }}"
                                                           class="fw-semibold text-dark text-decoration-none sipadu-table-link d-block text-truncate"
                                                           style="max-width: 260px;">
                                                            {{ $document->title }}
                                                        </a>
                                                        <div class="sipadu-meta-sub text-muted">
                                                            {{ $document->document_number ?: ($document->original_filename ?: 'Tanpa nomor dokumen') }}
                                                            &middot; {{ $document->formattedFileSize() }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-sipadu-soft">
                                                    {{ $document->category->name ?? 'Tanpa Kategori' }}
                                                </span>
                                            </td>
                                            <td class="text-nowrap">
                                                <div class="d-inline-flex align-items-center gap-1">
                                                    <span class="badge sipadu-year-badge tabular-nums">{{ $document->year ?? '-' }}</span>
                                                    <span class="badge sipadu-file-badge {{ $document->fileBadgeClass() }}">
                                                        {{ $document->fileTypeLabel() }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-nowrap text-end small text-muted tabular-nums">
                                                {{ $document->created_at ? $document->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="sipadu-empty-state">
                            <span class="sipadu-empty-icon">
                                <i class="bi bi-folder-x" aria-hidden="true"></i>
                            </span>
                            <div class="fw-semibold text-dark small mt-2">Belum ada dokumen terbaru</div>
                            <p class="text-muted sipadu-empty-desc mb-3">
                                Mulai unggah arsip dokumen perencanaan dalam format PDF, Excel, atau Word.
                            </p>
                            <a href="{{ route('documents.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                Tambah Dokumen
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h3 class="card-title">
                        <i class="bi bi-clock-history me-2" aria-hidden="true"></i>
                        Aktivitas Terbaru
                    </h3>
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-primary btn-sm py-1 px-2 small">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    @if ($recentActivities->isNotEmpty())
                        <div class="list-group list-group-flush">
                            @foreach ($recentActivities as $activity)
                                @php
                                    $badge = $activityBadgeMap[$activity->activity] ?? [
                                        'label' => $activity->activity,
                                        'class' => 'sipadu-log-badge-default',
                                        'icon' => 'bi-activity',
                                    ];
                                @endphp
                                <div class="list-group-item sipadu-activity-item">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <span class="sipadu-log-badge {{ $badge['class'] }}">
                                            <i class="bi {{ $badge['icon'] }} me-1" aria-hidden="true"></i>
                                            {{ $badge['label'] }}
                                        </span>
                                        <span class="sipadu-meta-sub text-muted tabular-nums">
                                            {{ $activity->created_at ? $activity->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                                        </span>
                                    </div>
                                    <div class="small text-dark fw-medium mb-1">
                                        {{ $activity->description ?? '-' }}
                                    </div>
                                    <div class="sipadu-meta-sub text-muted d-flex align-items-center gap-1">
                                        <i class="bi bi-person" aria-hidden="true"></i>
                                        <span>{{ $activity->user->name ?? 'Sistem' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="sipadu-empty-state">
                            <span class="sipadu-empty-icon">
                                <i class="bi bi-clock-history" aria-hidden="true"></i>
                            </span>
                            <div class="fw-semibold text-dark small mt-2">Belum ada riwayat aktivitas</div>
                            <p class="text-muted sipadu-empty-desc mb-0">
                                Aktivitas pengelolaan dokumen akan tercatat secara otomatis di sini.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
