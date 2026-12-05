@extends('adminlte::page')

@section('title', 'Data Dokumen SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
        <div>
            <h1 class="mb-1">Data Dokumen</h1>
            <p class="text-muted small mb-0">
                Pengelolaan arsip dokumen perencanaan Bagian Perencanaan SIPADU.
            </p>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ route('documents.create') }}"
               class="btn btn-primary btn-sm sipadu-header-cta d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Dokumen</span>
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="sipadu-documents-page">
    {{-- Notifikasi Berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3 auto-dismiss-alert" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Notifikasi Gagal --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3 auto-dismiss-alert" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Card Pencarian dan Filter --}}
    <div class="card sipadu-filter-card sipadu-documents-filter mb-3">
        <div class="card-body">
            <form action="{{ route('documents.index') }}" method="GET">
                <div class="row g-2 g-md-3 align-items-end">
                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Dokumen</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                id="search"
                                class="form-control"
                                placeholder="Judul atau nomor dokumen..."
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <label for="category_id" class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-2 col-lg-2">
                        <label for="year" class="form-label small fw-semibold text-muted mb-1">Tahun</label>
                        <input
                            type="number"
                            name="year"
                            id="year"
                            class="form-control"
                            placeholder="Contoh: {{ now()->year }}"
                            value="{{ request('year') }}"
                        >
                    </div>

                    <div class="col-12 col-lg-3">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end sipadu-documents-filter-actions">
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-funnel" aria-hidden="true"></i>
                                <span>Filter</span>
                            </button>

                            <a href="{{ route('documents.index') }}"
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

    {{-- Card Daftar Dokumen --}}
    <div class="card sipadu-documents-card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3 class="card-title">
                <i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>
                Daftar Arsip Dokumen
            </h3>

            <span class="badge badge-sipadu-soft tabular-nums">
                Total: {{ number_format($documents->total(), 0, ',', '.') }} dokumen
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sipadu-clean-table sipadu-documents-table">
                    <thead>
                        <tr>
                            <th class="text-center col-no">No</th>
                            <th class="text-start text-nowrap col-doc-number">Nomor Dokumen</th>
                            <th class="text-start col-doc-title">Nama Dokumen &amp; Format File</th>
                            <th class="text-start col-category">Kategori</th>
                            <th class="text-center text-nowrap col-date">Tanggal</th>
                            <th class="text-center col-year">Tahun</th>
                            <th class="text-center col-actions">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                <td class="text-center text-muted small tabular-nums col-no">
                                    {{ $documents->firstItem() + $loop->index }}
                                </td>

                                <td class="text-start col-doc-number">
                                    <span class="sipadu-doc-number fw-semibold text-dark small tabular-nums"
                                          title="{{ $document->document_number ?: '-' }}">
                                        {{ $document->document_number ?: '-' }}
                                    </span>
                                </td>

                                <td class="text-start col-doc-title">
                                    <a href="{{ route('documents.show', $document->id) }}"
                                       class="text-decoration-none sipadu-table-link sipadu-doc-title-link"
                                       title="{{ $document->title }}">
                                        {{ $document->title }}
                                    </a>
                                    @if ($document->original_filename)
                                        <div class="d-flex align-items-center sipadu-meta-sub sipadu-doc-file-meta text-muted">
                                            <i class="bi {{ $document->fileIconClass() }} flex-shrink-0" aria-hidden="true"></i>
                                            <span class="badge sipadu-file-badge {{ $document->fileBadgeClass() }} flex-shrink-0">
                                                {{ $document->fileTypeLabel() }}
                                            </span>
                                            <span class="text-truncate sipadu-doc-filename" title="{{ $document->original_filename }}">
                                                {{ $document->original_filename }}
                                            </span>
                                            <span class="tabular-nums flex-shrink-0 text-nowrap">&middot; {{ $document->formattedFileSize() }}</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="text-start col-category">
                                    <span class="badge badge-sipadu-soft sipadu-doc-category-badge"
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
                                    <span class="badge sipadu-year-badge sipadu-doc-year-badge tabular-nums">
                                        {{ $document->year ?? '-' }}
                                    </span>
                                </td>

                                <td class="text-center text-nowrap col-actions">
                                    <div class="d-inline-flex align-items-center justify-content-center sipadu-doc-actions-group">
                                        <a href="{{ route('documents.show', $document->id) }}"
                                           class="btn btn-sm sipadu-action-btn sipadu-action-view"
                                           title="Detail Dokumen"
                                           aria-label="Detail {{ $document->title }}">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </a>

                                        <a href="{{ route('documents.edit', $document->id) }}"
                                           class="btn btn-sm sipadu-action-btn sipadu-action-edit"
                                           title="Edit Dokumen"
                                           aria-label="Edit {{ $document->title }}">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <button type="button"
                                                class="btn btn-sm sipadu-action-btn sipadu-action-delete"
                                                title="Hapus Dokumen"
                                                aria-label="Hapus {{ $document->title }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#sipaduDeleteDocumentModal"
                                                data-delete-url="{{ route('documents.destroy', $document->id) }}"
                                                data-delete-name="{{ $document->title }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="sipadu-empty-state">
                                        <span class="sipadu-empty-icon">
                                            <i class="bi bi-folder2-open" aria-hidden="true"></i>
                                        </span>
                                        <div class="fw-semibold text-dark small mt-2">Belum Ada Dokumen</div>
                                        <p class="text-muted sipadu-empty-desc mb-3">
                                            @if (request()->filled('search') || request()->filled('category_id') || request()->filled('year'))
                                                Tidak ditemukan dokumen yang sesuai dengan kriteria pencarian atau filter.
                                            @else
                                                Belum ada dokumen perencanaan yang diunggah ke arsip SIPADU.
                                            @endif
                                        </p>
                                        <div class="d-flex flex-wrap justify-content-center gap-2">
                                            @if (request()->filled('search') || request()->filled('category_id') || request()->filled('year'))
                                                <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>
                                                    Reset Filter
                                                </a>
                                            @endif
                                            <a href="{{ route('documents.create') }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                                Tambah Dokumen
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($documents->hasPages())
            <div class="card-footer sipadu-documents-pagination-footer">
                {{ $documents->links('pages.documents.partials.pagination') }}
            </div>
        @endif
    </div>
    </div>

    {{-- Modal Konfirmasi Hapus Dokumen --}}
    <div class="modal fade" id="sipaduDeleteDocumentModal" tabindex="-1" aria-labelledby="sipaduDeleteDocumentLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content sipadu-modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold text-dark" id="sipaduDeleteDocumentLabel">
                        <i class="bi bi-exclamation-triangle text-danger me-2" aria-hidden="true"></i>
                        Konfirmasi Hapus Dokumen
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form id="sipaduDeleteDocumentForm" method="POST" action="">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body">
                        <p class="mb-2 text-dark">
                            Apakah Anda yakin ingin menghapus dokumen
                            <strong id="sipaduDeleteDocumentName"></strong>?
                        </p>
                        <p class="small text-muted mb-0">
                            Data arsip dan file dokumen terkait akan dihapus permanen dan tidak dapat dikembalikan.
                        </p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1" aria-hidden="true"></i>
                            Ya, Hapus Dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alerts = document.querySelectorAll('.auto-dismiss-alert');
        alerts.forEach(function (alert) {
            setTimeout(function () {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function () {
                    alert.remove();
                }, 500);
            }, 3500);
        });

        const deleteModal = document.getElementById('sipaduDeleteDocumentModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) return;

                const form = document.getElementById('sipaduDeleteDocumentForm');
                const nameEl = document.getElementById('sipaduDeleteDocumentName');

                if (form) {
                    form.action = trigger.getAttribute('data-delete-url') || '';
                }
                if (nameEl) {
                    nameEl.textContent = trigger.getAttribute('data-delete-name') || 'ini';
                }
            });
        }
    });
</script>
@stop
