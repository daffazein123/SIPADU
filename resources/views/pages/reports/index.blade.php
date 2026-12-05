@extends('adminlte::page')

@section('title', 'Laporan Dokumen SIPADU')

@section('content_header')
    <div class="sipadu-page-header sipadu-report-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 gap-md-3 no-print">
        <div>
            <h1 class="mb-1">Laporan Dokumen</h1>
            <p class="text-muted small mb-0">
                Rekapitulasi, cetak, dan ekspor arsip dokumen Bagian Perencanaan SIPADU.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2 flex-shrink-0 sipadu-report-actions">
            <a href="{{ route('reports.export', request()->query()) }}"
               class="btn btn-success btn-sm sipadu-header-cta d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-excel" aria-hidden="true"></i>
                <span>Export Excel</span>
            </a>

            <a href="{{ route('reports.export-pdf', request()->query()) }}"
               class="btn btn-danger btn-sm sipadu-header-cta d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                <span>Export PDF</span>
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="btn btn-primary btn-sm sipadu-header-cta d-inline-flex align-items-center gap-2">
                <i class="bi bi-printer" aria-hidden="true"></i>
                <span>Print</span>
            </button>
        </div>
    </div>
@stop

@section('content')
    <div class="sipadu-report-page">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm sipadu-report-section no-print" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Header Resmi Khusus Cetak Browser --}}
    <div class="d-none d-print-block sipadu-print-header mb-3">
        <div class="sipadu-print-kop">
            <img src="{{ asset('images/Logo-Subang.jpeg') }}" alt="Logo Kabupaten Subang" class="sipadu-print-logo">
            <div class="sipadu-print-kop-text">
                <div class="sipadu-print-gov">PEMERINTAH KABUPATEN SUBANG</div>
                <div class="sipadu-print-agency">DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</div>
                <div class="sipadu-print-unit">BAGIAN PERENCANAAN</div>
            </div>
        </div>
        <div class="sipadu-print-divider"></div>
        <div class="text-center mt-2">
            <div class="sipadu-print-title">LAPORAN DOKUMEN SIPADU</div>
            <div class="sipadu-print-subtitle">
                Tahun: <strong>{{ $selectedYear ?? 'Semua Tahun' }}</strong> &middot;
                Kategori: <strong>{{ $selectedCategory?->name ?? 'Semua Kategori' }}</strong> &middot;
                Total Data: <strong class="tabular-nums">{{ number_format($totalDocuments, 0, ',', '.') }} Dokumen</strong>
            </div>
        </div>
    </div>

    {{-- Tiga Kartu Ringkasan Aktual --}}
    <div class="row g-2 g-md-3 sipadu-report-summary sipadu-report-section">
        <div class="col-12 col-md-4">
            <div class="card sipadu-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="sipadu-kpi-label">Dokumen Sesuai Filter</div>
                            <div class="sipadu-kpi-value tabular-nums">{{ number_format($totalDocuments, 0, ',', '.') }}</div>
                        </div>
                        <span class="sipadu-kpi-icon">
                            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="sipadu-kpi-meta">
                        <span class="sipadu-kpi-note">
                            <i class="bi bi-funnel me-1" aria-hidden="true"></i>
                            {{ $selectedYear || $selectedCategory ? 'Hasil filter aktif' : 'Seluruh arsip tersimpan' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card sipadu-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="sipadu-kpi-label">Kategori Tercakup</div>
                            <div class="sipadu-kpi-value tabular-nums">{{ number_format($activeCategoryCount, 0, ',', '.') }}</div>
                        </div>
                        <span class="sipadu-kpi-icon">
                            <i class="bi bi-folder2-open" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="sipadu-kpi-meta">
                        <span class="sipadu-kpi-note">
                            <i class="bi bi-collection me-1" aria-hidden="true"></i>
                            {{ $selectedCategory ? $selectedCategory->name : 'Dari ' . $categories->count() . ' kategori tersedia' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card sipadu-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="sipadu-kpi-label">Tahun Arsip Tercakup</div>
                            <div class="sipadu-kpi-value tabular-nums">{{ number_format($activeYearCount, 0, ',', '.') }}</div>
                        </div>
                        <span class="sipadu-kpi-icon">
                            <i class="bi bi-calendar-event" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="sipadu-kpi-meta">
                        <span class="sipadu-kpi-note">
                            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                            {{ $selectedYear ? 'Filter tahun ' . $selectedYear : 'Dari ' . $years->count() . ' tahun arsip' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Laporan --}}
    <div class="card sipadu-filter-card sipadu-report-filter sipadu-report-section no-print">
        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row g-2 g-md-3 align-items-end">
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="year" class="form-label small fw-semibold text-muted mb-1">Tahun Dokumen</label>
                        <select name="year" id="year" class="form-select">
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}"
                                    {{ (string) request('year') === (string) $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="category_id" class="form-label small fw-semibold text-muted mb-1">Kategori Dokumen</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="d-flex flex-wrap gap-2 justify-content-md-end sipadu-report-filter-actions">
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-funnel" aria-hidden="true"></i>
                                <span>Terapkan Filter</span>
                            </button>

                            <a href="{{ route('reports.index') }}"
                               class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                <span>Reset</span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Data Laporan Dokumen (Tampilan Layar dengan Pagination) --}}
    <div class="card sipadu-report-table-card sipadu-report-section d-print-none">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3 class="card-title">
                <i class="bi bi-table me-2" aria-hidden="true"></i>
                Data Laporan Dokumen
            </h3>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if ($selectedYear)
                    <span class="badge sipadu-year-badge tabular-nums">Tahun: {{ $selectedYear }}</span>
                @endif
                @if ($selectedCategory)
                    <span class="badge badge-sipadu-soft">Kategori: {{ $selectedCategory->name }}</span>
                @endif
                <span class="badge badge-sipadu-soft tabular-nums">
                    Total: {{ number_format($totalDocuments, 0, ',', '.') }} dokumen
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sipadu-clean-table sipadu-report-table">
                    <thead>
                        <tr>
                            <th class="text-center col-no">No.</th>
                            <th class="text-start text-nowrap col-doc-number">Nomor Dokumen</th>
                            <th class="text-start col-doc-title">Judul Dokumen</th>
                            <th class="text-start col-category">Kategori</th>
                            <th class="text-center text-nowrap col-date">Tanggal</th>
                            <th class="text-center col-year">Tahun</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                <td class="text-center text-muted small tabular-nums col-no">
                                    {{ $documents->firstItem() + $loop->index }}
                                </td>

                                <td class="text-start col-doc-number">
                                    <span class="sipadu-report-doc-number fw-semibold text-dark small tabular-nums"
                                          title="{{ $document->document_number ?: '-' }}">
                                        {{ $document->document_number ?: '-' }}
                                    </span>
                                </td>

                                <td class="text-start col-doc-title">
                                    <div class="sipadu-report-doc-title">{{ $document->title }}</div>
                                    @if ($document->original_filename)
                                        <div class="d-flex align-items-center sipadu-meta-sub sipadu-report-doc-meta text-muted">
                                            <span class="badge sipadu-file-badge {{ $document->fileBadgeClass() }}">
                                                {{ $document->fileTypeLabel() }}
                                            </span>
                                            <span class="text-truncate sipadu-report-filename" title="{{ $document->original_filename }}">
                                                {{ $document->original_filename }}
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td class="text-start col-category">
                                    <span class="badge badge-sipadu-soft sipadu-report-category-badge"
                                          title="{{ $document->category->name ?? '-' }}">
                                        {{ $document->category->name ?? '-' }}
                                    </span>
                                </td>

                                <td class="text-center text-nowrap small text-muted tabular-nums col-date">
                                    {{ $document->document_date
                                        ? \Carbon\Carbon::parse($document->document_date)->locale('id')->translatedFormat('d M Y')
                                        : '-' }}
                                </td>

                                <td class="text-center col-year">
                                    <span class="badge sipadu-year-badge sipadu-report-year-badge tabular-nums">
                                        {{ $document->year ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="sipadu-empty-state">
                                        <span class="sipadu-empty-icon">
                                            <i class="bi bi-folder2-open" aria-hidden="true"></i>
                                        </span>
                                        <div class="fw-semibold text-dark small mt-2">Tidak Ada Dokumen</div>
                                        <p class="text-muted sipadu-empty-desc mb-0">
                                            Tidak ditemukan dokumen yang sesuai dengan filter laporan.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($documents->hasPages())
            <div class="card-footer sipadu-report-pagination-footer">
                {{ $documents->links('pages.reports.partials.pagination') }}
            </div>
        @endif
    </div>

    {{-- Tabel Data Laporan Dokumen Khusus Print (Seluruh Data Sesuai Filter) --}}
    <div class="card mb-3 d-none d-print-block sipadu-print-all-docs">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">A. Data Laporan Dokumen ({{ number_format($printDocuments->count(), 0, ',', '.') }} Dokumen)</h3>
        </div>

        <div class="card-body p-0">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 44px;">No.</th>
                        <th>Nomor Dokumen</th>
                        <th>Judul Dokumen</th>
                        <th>Kategori</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center" style="width: 64px;">Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($printDocuments as $document)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $document->document_number ?: '-' }}</td>
                            <td>{{ $document->title }}</td>
                            <td>{{ $document->category->name ?? '-' }}</td>
                            <td class="text-center text-nowrap">
                                {{ $document->document_date
                                    ? \Carbon\Carbon::parse($document->document_date)->locale('id')->translatedFormat('d M Y')
                                    : '-' }}
                            </td>
                            <td class="text-center">{{ $document->year ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Tidak ada dokumen yang sesuai dengan filter laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Rekapitulasi Kategori --}}
    <div class="card sipadu-report-recap-card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3 class="card-title">
                <i class="bi bi-bar-chart-line me-2" aria-hidden="true"></i>
                Rekapitulasi Dokumen per Kategori
            </h3>

            <span class="small text-muted">
                Ringkasan jumlah dokumen sesuai filter
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sipadu-clean-table sipadu-recap-table">
                    <thead>
                        <tr>
                            <th class="text-center col-no">No.</th>
                            <th class="text-start">Nama Kategori</th>
                            <th class="text-center col-count">Jumlah Dokumen</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categoryReports as $category)
                            <tr>
                                <td class="text-center text-muted small tabular-nums col-no">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-start">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="sipadu-category-dot no-print">
                                            <i class="bi bi-folder2" aria-hidden="true"></i>
                                        </span>
                                        <span class="sipadu-recap-name">{{ $category->name }}</span>
                                    </div>
                                </td>

                                <td class="text-center col-count">
                                    <span class="badge badge-sipadu-soft sipadu-recap-count-badge tabular-nums">
                                        {{ number_format($category->documents_count, 0, ',', '.') }} Dokumen
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="sipadu-empty-state">
                                        <span class="sipadu-empty-icon">
                                            <i class="bi bi-folder2-open" aria-hidden="true"></i>
                                        </span>
                                        <div class="fw-semibold text-dark small mt-2">Belum Ada Data Rekap</div>
                                        <p class="text-muted sipadu-empty-desc mb-0">
                                            Belum ada data rekapitulasi kategori untuk ditampilkan.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Footer Khusus Cetak Browser --}}
    <div class="d-none d-print-block sipadu-print-footer mt-3">
        <div>
            Dicetak oleh: <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong> &middot;
            Tanggal cetak: {{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB
        </div>
    </div>
    </div>
@stop
