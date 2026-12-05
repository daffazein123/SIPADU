@extends('adminlte::page')

@section('title', 'Tambah Dokumen SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
        <div>
            <h1 class="mb-1">Tambah Dokumen</h1>
            <p class="text-muted small mb-0">
                Unggah arsip dokumen perencanaan dalam format PDF, Excel, atau Word.
            </p>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ route('documents.index') }}"
               class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <div class="fw-semibold mb-1">
                <i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>
                Periksa kembali input Anda:
            </div>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <form action="{{ route('documents.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            {{-- Panel Informasi Dokumen --}}
            <div class="col-12 col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>
                            Informasi Dokumen
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold small">
                                Judul Dokumen <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Contoh: Rencana Kerja Tahunan 2026"
                                   value="{{ old('title') }}"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-5">
                                <label for="document_number" class="form-label fw-semibold small">
                                    Nomor Dokumen
                                </label>
                                <input type="text"
                                       id="document_number"
                                       name="document_number"
                                       class="form-control @error('document_number') is-invalid @enderror"
                                       placeholder="Opsional, misal: 001/REN/2026"
                                       value="{{ old('document_number') }}">
                                @error('document_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-4">
                                <label for="document_date" class="form-label fw-semibold small">
                                    Tanggal Dokumen <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       id="document_date"
                                       name="document_date"
                                       class="form-control @error('document_date') is-invalid @enderror"
                                       value="{{ old('document_date') }}"
                                       required>
                                @error('document_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-3">
                                <label for="document-year-preview" class="form-label fw-semibold small">
                                    Tahun (Otomatis)
                                </label>
                                <input type="text"
                                       id="document-year-preview"
                                       class="form-control bg-light text-center fw-semibold tabular-nums"
                                       value="{{ old('document_date') ? date('Y', strtotime(old('document_date'))) : '' }}"
                                       placeholder="-"
                                       readonly
                                       tabindex="-1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-semibold small">
                                Kategori Dokumen <span class="text-danger">*</span>
                            </label>
                            <select id="category_id"
                                    name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label for="description" class="form-label fw-semibold small">
                                Deskripsi / Catatan
                            </label>
                            <textarea id="description"
                                      name="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Ringkasan singkat isi atau keterangan dokumen...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="small text-muted mt-2">
                            <span class="text-danger">*</span> Wajib diisi. Tahun arsip otomatis diambil dari tanggal dokumen.
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel Lampiran Dokumen --}}
            <div class="col-12 col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-paperclip me-2" aria-hidden="true"></i>
                            Lampiran Dokumen
                        </h3>
                    </div>

                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <label for="document-file-input" class="form-label fw-semibold small">
                                Unggah File Dokumen <span class="text-danger">*</span>
                            </label>

                            <div class="sipadu-dropzone @error('file') is-invalid @enderror" id="sipadu-document-dropzone">
                                <input type="file"
                                       id="document-file-input"
                                       name="file"
                                       class="sipadu-dropzone-input"
                                       accept=".pdf,.xls,.xlsx,.doc,.docx,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                       required>

                                <div class="sipadu-dropzone-body text-center">
                                    <span class="sipadu-dropzone-icon">
                                        <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
                                    </span>
                                    <div class="fw-semibold text-dark small mt-2">
                                        Klik untuk memilih file atau seret ke area ini
                                    </div>
                                    <div class="text-muted sipadu-meta-sub mt-1">
                                        Mendukung PDF (.pdf), Excel (.xls, .xlsx), dan Word (.doc, .docx). Maksimal 10 MB.
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                                        <span class="badge sipadu-file-badge sipadu-file-badge-pdf">PDF</span>
                                        <span class="badge sipadu-file-badge sipadu-file-badge-excel">XLS / XLSX</span>
                                        <span class="badge sipadu-file-badge sipadu-file-badge-word">DOC / DOCX</span>
                                    </div>
                                </div>
                            </div>

                            <div id="sipadu-selected-file" class="sipadu-file-preview d-none mt-3">
                                <div class="d-flex align-items-center justify-content-between gap-2 min-w-0">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <i id="sipadu-selected-file-icon" class="bi bi-file-earmark-text fs-4 flex-shrink-0" aria-hidden="true"></i>
                                        <div class="min-w-0">
                                            <div class="fw-semibold small text-dark text-truncate" id="sipadu-selected-file-name"></div>
                                            <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                                <span id="sipadu-selected-file-format" class="badge sipadu-file-badge badge-sipadu-soft"></span>
                                                <span class="sipadu-meta-sub text-muted tabular-nums" id="sipadu-selected-file-size"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="button"
                                            id="sipadu-clear-file"
                                            class="btn btn-sm btn-outline-secondary py-0 px-2 flex-shrink-0"
                                            title="Hapus pilihan file"
                                            aria-label="Hapus pilihan file">
                                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <div id="sipadu-file-warning" class="small text-danger mt-2 d-none"></div>

                            @error('file')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="border-top pt-3 mt-4 d-flex flex-wrap gap-2 justify-content-end">
                            <a href="{{ route('documents.index') }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <i class="bi bi-save" aria-hidden="true"></i>
                                <span>Simpan Dokumen</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateInput = document.getElementById('document_date');
        const yearPreview = document.getElementById('document-year-preview');

        function syncYearFromDate() {
            if (!dateInput || !yearPreview) return;
            const val = String(dateInput.value || '');
            const match = val.match(/^(\d{4})-\d{2}-\d{2}$/);
            yearPreview.value = match ? match[1] : '';
        }

        if (dateInput && yearPreview) {
            syncYearFromDate();
            dateInput.addEventListener('change', syncYearFromDate);
            dateInput.addEventListener('input', syncYearFromDate);
        }

        const dropzone = document.getElementById('sipadu-document-dropzone');
        const input = document.getElementById('document-file-input');
        const preview = document.getElementById('sipadu-selected-file');
        const fileIconEl = document.getElementById('sipadu-selected-file-icon');
        const fileNameEl = document.getElementById('sipadu-selected-file-name');
        const fileFormatEl = document.getElementById('sipadu-selected-file-format');
        const fileSizeEl = document.getElementById('sipadu-selected-file-size');
        const clearBtn = document.getElementById('sipadu-clear-file');
        const warningEl = document.getElementById('sipadu-file-warning');
        const maxBytes = 10 * 1024 * 1024;
        const allowedExtensions = ['pdf', 'xls', 'xlsx', 'doc', 'docx'];

        if (!dropzone || !input) return;

        function getExtension(filename) {
            const parts = String(filename || '').toLowerCase().split('.');
            return parts.length > 1 ? parts.pop() : '';
        }

        function getIconClass(ext) {
            if (ext === 'pdf') return 'bi bi-file-earmark-pdf-fill text-danger fs-4 flex-shrink-0';
            if (ext === 'xls' || ext === 'xlsx') return 'bi bi-file-earmark-excel-fill text-success fs-4 flex-shrink-0';
            if (ext === 'doc' || ext === 'docx') return 'bi bi-file-earmark-word-fill text-primary fs-4 flex-shrink-0';
            return 'bi bi-file-earmark-text text-secondary fs-4 flex-shrink-0';
        }

        function getFormatMeta(ext) {
            if (ext === 'pdf') return { label: 'PDF (.pdf)', cls: 'badge sipadu-file-badge sipadu-file-badge-pdf' };
            if (ext === 'xls' || ext === 'xlsx') return { label: 'Excel (.' + ext + ')', cls: 'badge sipadu-file-badge sipadu-file-badge-excel' };
            if (ext === 'doc' || ext === 'docx') return { label: 'Word (.' + ext + ')', cls: 'badge sipadu-file-badge sipadu-file-badge-word' };
            return { label: ext ? '.' + ext.toUpperCase() : 'Tidak dikenal', cls: 'badge sipadu-file-badge badge-sipadu-soft' };
        }

        function formatBytes(bytes) {
            if (bytes >= 1024 * 1024) {
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }
            return (bytes / 1024).toFixed(2) + ' KB';
        }

        function updatePreview(file) {
            if (!file) {
                preview.classList.add('d-none');
                warningEl.classList.add('d-none');
                return;
            }

            const ext = getExtension(file.name);
            const formatMeta = getFormatMeta(ext);

            if (fileIconEl) {
                fileIconEl.className = getIconClass(ext);
            }
            if (fileFormatEl) {
                fileFormatEl.className = formatMeta.cls;
                fileFormatEl.textContent = formatMeta.label;
            }
            fileNameEl.textContent = file.name;
            fileSizeEl.textContent = formatBytes(file.size);
            preview.classList.remove('d-none');

            if (!allowedExtensions.includes(ext)) {
                warningEl.textContent = 'Peringatan: Format file harus PDF (.pdf), Excel (.xls, .xlsx), atau Word (.doc, .docx).';
                warningEl.classList.remove('d-none');
            } else if (file.size > maxBytes) {
                warningEl.textContent = 'Peringatan: Ukuran file melebihi batas maksimal 10 MB.';
                warningEl.classList.remove('d-none');
            } else {
                warningEl.classList.add('d-none');
            }
        }

        input.addEventListener('change', function () {
            updatePreview(input.files && input.files[0] ? input.files[0] : null);
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                input.value = '';
                updatePreview(null);
            });
        }

        ['dragenter', 'dragover'].forEach(function (evt) {
            dropzone.addEventListener(evt, function (e) {
                e.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (evt) {
            dropzone.addEventListener(evt, function (e) {
                e.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', function (e) {
            const files = e.dataTransfer ? e.dataTransfer.files : null;
            if (files && files.length > 0) {
                const dt = new DataTransfer();
                dt.items.add(files[0]);
                input.files = dt.files;
                updatePreview(files[0]);
            }
        });
    });
</script>
@stop
