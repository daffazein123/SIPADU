@extends('adminlte::page')

@section('title', 'Kategori Dokumen SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
        <div>
            <h1 class="mb-1">Kategori Dokumen</h1>
            <p class="text-muted small mb-0">
                Pengelolaan pengelompokan arsip dokumen perencanaan SIPADU.
            </p>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ route('categories.create') }}"
               class="btn btn-primary btn-sm sipadu-header-cta d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Kategori</span>
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3 auto-dismiss-alert" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3 auto-dismiss-alert" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3 class="card-title">
                <i class="bi bi-folder2-open me-2" aria-hidden="true"></i>
                Daftar Kategori Dokumen
            </h3>

            <span class="badge badge-sipadu-soft tabular-nums">
                Total: {{ number_format($categories->total(), 0, ',', '.') }} kategori
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sipadu-clean-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 56px;">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 180px;">Jumlah Dokumen</th>
                            <th class="text-end" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            @php
                                $hasDocuments = $category->documents_count > 0;
                            @endphp
                            <tr>
                                <td class="text-center text-muted small tabular-nums">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="sipadu-category-dot">
                                            <i class="bi bi-folder2" aria-hidden="true"></i>
                                        </span>
                                        <span class="fw-semibold text-dark">{{ $category->name }}</span>
                                    </div>
                                </td>

                                <td class="small text-muted">
                                    {{ $category->description ?: '-' }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('documents.index', ['category_id' => $category->id]) }}"
                                       class="badge badge-sipadu-soft sipadu-count-link text-decoration-none d-inline-flex align-items-center gap-1 tabular-nums"
                                       title="Lihat dokumen dalam kategori {{ $category->name }}">
                                        <span>{{ number_format($category->documents_count, 0, ',', '.') }} Dokumen</span>
                                        <i class="bi bi-arrow-up-right" style="font-size: 0.65rem;" aria-hidden="true"></i>
                                    </a>
                                </td>

                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="btn btn-sm sipadu-action-btn sipadu-action-edit"
                                           title="Edit Kategori"
                                           aria-label="Edit {{ $category->name }}">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        @if ($hasDocuments)
                                            <button type="button"
                                                    class="btn btn-sm sipadu-action-btn sipadu-action-delete"
                                                    disabled
                                                    aria-disabled="true"
                                                    title="Tidak dapat dihapus karena masih memiliki {{ $category->documents_count }} dokumen"
                                                    aria-label="Kategori {{ $category->name }} tidak dapat dihapus karena masih memiliki dokumen">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="btn btn-sm sipadu-action-btn sipadu-action-delete"
                                                    title="Hapus Kategori"
                                                    aria-label="Hapus {{ $category->name }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#sipaduDeleteCategoryModal"
                                                    data-delete-url="{{ route('categories.destroy', $category->id) }}"
                                                    data-delete-name="{{ $category->name }}"
                                                    data-doc-count="{{ $category->documents_count }}">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="sipadu-empty-state">
                                        <span class="sipadu-empty-icon">
                                            <i class="bi bi-folder2-open" aria-hidden="true"></i>
                                        </span>
                                        <div class="fw-semibold text-dark small mt-2">Belum Ada Kategori</div>
                                        <p class="text-muted sipadu-empty-desc mb-3">
                                            Silakan tambahkan kategori dokumen perencanaan terlebih dahulu.
                                        </p>
                                        <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                            Tambah Kategori
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($categories->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    Menampilkan
                    <strong>{{ $categories->firstItem() }}</strong>
                    sampai
                    <strong>{{ $categories->lastItem() }}</strong>
                    dari
                    <strong>{{ $categories->total() }}</strong>
                    kategori
                </div>

                <div>
                    {{ $categories->links() }}
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus Kategori --}}
    <div class="modal fade" id="sipaduDeleteCategoryModal" tabindex="-1" aria-labelledby="sipaduDeleteCategoryLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content sipadu-modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold text-dark" id="sipaduDeleteCategoryLabel">
                        <i class="bi bi-exclamation-triangle text-danger me-2" aria-hidden="true"></i>
                        Konfirmasi Hapus Kategori
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form id="sipaduDeleteCategoryForm" method="POST" action="">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body">
                        <p class="mb-2 text-dark">
                            Apakah Anda yakin ingin menghapus kategori
                            <strong id="sipaduDeleteCategoryName"></strong>?
                        </p>
                        <div id="sipaduDeleteCategoryNote" class="alert alert-warning py-2 px-3 small mb-0 d-none">
                            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                            Kategori ini masih digunakan oleh <strong id="sipaduDeleteCategoryDocCount">0</strong> dokumen sehingga tidak dapat dihapus sebelum dokumen dipindahkan.
                        </div>
                        <p id="sipaduDeleteCategoryDefaultNote" class="small text-muted mb-0">
                            Kategori hanya dapat dihapus apabila belum memiliki arsip dokumen terkait.
                        </p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger btn-sm" id="sipaduDeleteCategorySubmit">
                            <i class="bi bi-trash me-1" aria-hidden="true"></i>
                            Ya, Hapus Kategori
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

        const deleteModal = document.getElementById('sipaduDeleteCategoryModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) return;

                const form = document.getElementById('sipaduDeleteCategoryForm');
                const nameEl = document.getElementById('sipaduDeleteCategoryName');
                const noteEl = document.getElementById('sipaduDeleteCategoryNote');
                const defaultNoteEl = document.getElementById('sipaduDeleteCategoryDefaultNote');
                const docCountEl = document.getElementById('sipaduDeleteCategoryDocCount');
                const docCount = parseInt(trigger.getAttribute('data-doc-count') || '0', 10);

                if (form) {
                    form.action = trigger.getAttribute('data-delete-url') || '';
                }
                if (nameEl) {
                    nameEl.textContent = trigger.getAttribute('data-delete-name') || 'ini';
                }
                if (docCountEl) {
                    docCountEl.textContent = String(docCount);
                }
                if (noteEl && defaultNoteEl) {
                    if (docCount > 0) {
                        noteEl.classList.remove('d-none');
                        defaultNoteEl.classList.add('d-none');
                    } else {
                        noteEl.classList.add('d-none');
                        defaultNoteEl.classList.remove('d-none');
                    }
                }
            });
        }
    });
</script>
@stop
