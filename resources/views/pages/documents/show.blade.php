@extends('adminlte::page')

@section('title', 'Detail Dokumen SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div>
            <h1 class="mb-1">Detail Dokumen</h1>
            <p class="text-muted small mb-0">
                Informasi lengkap arsip dan akses file dokumen perencanaan.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="{{ route('documents.index') }}"
               class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>

            <a href="{{ route('documents.edit', $document->id) }}"
               class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                <span>Edit</span>
            </a>

            <a href="{{ route('documents.download', $document->id) }}"
               class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-download" aria-hidden="true"></i>
                <span>Download File</span>
            </a>

            <button type="button"
                    class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#sipaduDeleteDocumentModal">
                <i class="bi bi-trash" aria-hidden="true"></i>
                <span>Hapus</span>
            </button>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-3">
        {{-- Kolom Kiri: Metadata Dokumen --}}
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h3 class="card-title">
                        <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                        Metadata Dokumen
                    </h3>
                    <span class="badge sipadu-year-badge">{{ $document->year ?? '-' }}</span>
                </div>

                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="sipadu-meta-label">Judul Dokumen</div>
                        <div class="fw-bold text-dark fs-6">{{ $document->title }}</div>
                    </div>

                    <dl class="sipadu-meta-list mb-0">
                        <div class="sipadu-meta-row">
                            <dt>Nomor Dokumen</dt>
                            <dd>{{ $document->document_number ?? '-' }}</dd>
                        </div>

                        <div class="sipadu-meta-row">
                            <dt>Kategori</dt>
                            <dd>
                                <span class="badge badge-sipadu-soft">
                                    {{ $document->category->name ?? '-' }}
                                </span>
                            </dd>
                        </div>

                        <div class="sipadu-meta-row">
                            <dt>Jenis File</dt>
                            <dd>
                                <span class="badge sipadu-file-badge {{ $document->fileBadgeClass() }}">
                                    <i class="bi {{ $document->fileIconClass() }} me-1" aria-hidden="true"></i>
                                    {{ $document->fileTypeLabel() }}
                                    @if ($document->fileExtension())
                                        (.{{ $document->fileExtension() }})
                                    @endif
                                </span>
                            </dd>
                        </div>

                        <div class="sipadu-meta-row">
                            <dt>Tanggal Dokumen</dt>
                            <dd class="tabular-nums">
                                {{ $document->document_date
                                    ? \Carbon\Carbon::parse($document->document_date)->locale('id')->translatedFormat('d F Y')
                                    : '-' }}
                            </dd>
                        </div>

                        <div class="sipadu-meta-row">
                            <dt>Tahun Arsip</dt>
                            <dd class="tabular-nums">{{ $document->year ?? '-' }}</dd>
                        </div>

                        <div class="sipadu-meta-row">
                            <dt>Nama File</dt>
                            <dd class="text-break">{{ $document->original_filename }}</dd>
                        </div>

                        <div class="sipadu-meta-row">
                            <dt>Ukuran File</dt>
                            <dd class="tabular-nums">{{ $document->formattedFileSize() }}</dd>
                        </div>

                        <div class="sipadu-meta-row">
                            <dt>Diunggah Oleh</dt>
                            <dd>{{ $document->uploader->name ?? '-' }}</dd>
                        </div>

                        <div class="sipadu-meta-row sipadu-meta-row-block">
                            <dt>Deskripsi</dt>
                            <dd class="text-muted">{{ $document->description ?: 'Tidak ada deskripsi tambahan.' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Preview PDF atau Info Download Excel/Word --}}
        <div class="col-12 col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h3 class="card-title">
                        <i class="bi {{ $document->fileIconClass() }} me-2" aria-hidden="true"></i>
                        @if ($document->isPdf())
                            Preview Dokumen PDF
                        @else
                            File Dokumen {{ $document->fileTypeLabel() }}
                        @endif
                    </h3>

                    <div class="d-flex flex-wrap gap-2">
                        @if ($document->isPdf())
                            <a href="{{ route('documents.preview', $document->id) }}"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                <span>Buka di Tab Baru</span>
                            </a>
                        @endif

                        <a href="{{ route('documents.download', $document->id) }}"
                           class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1">
                            <i class="bi bi-download" aria-hidden="true"></i>
                            <span>Download File</span>
                        </a>
                    </div>
                </div>

                @if ($document->isPdf())
                    <div class="card-body p-0 sipadu-pdf-viewer-wrap">
                        <iframe
                            src="{{ route('documents.preview', $document->id) }}"
                            title="Preview PDF {{ $document->title }}"
                            class="sipadu-pdf-frame">
                        </iframe>
                    </div>
                @else
                    <div class="card-body sipadu-nonpdf-preview">
                        <span class="sipadu-nonpdf-icon">
                            <i class="bi {{ $document->fileIconClass() }}" aria-hidden="true"></i>
                        </span>

                        <span class="badge sipadu-file-badge {{ $document->fileBadgeClass() }} mt-3">
                            Dokumen {{ $document->fileTypeLabel() }} (.{{ $document->fileExtension() }})
                        </span>

                        <h4 class="h6 fw-bold text-dark mt-3 mb-1 text-break">
                            {{ $document->original_filename }}
                        </h4>

                        <p class="small text-muted mb-3" style="max-width: 440px;">
                            Ukuran file {{ $document->formattedFileSize() }}. Pratinjau langsung di browser hanya tersedia untuk format PDF. Silakan unduh file ini untuk membukanya dengan Microsoft {{ $document->fileTypeLabel() }} atau aplikasi pengolah dokumen terkait.
                        </p>

                        <a href="{{ route('documents.download', $document->id) }}"
                           class="btn btn-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-download" aria-hidden="true"></i>
                            <span>Download File {{ $document->fileTypeLabel() }}</span>
                        </a>
                    </div>
                @endif
            </div>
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

                <form action="{{ route('documents.destroy', $document->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body">
                        <p class="mb-2 text-dark">
                            Apakah Anda yakin ingin menghapus dokumen
                            <strong>{{ $document->title }}</strong>?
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
