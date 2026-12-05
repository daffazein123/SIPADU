@extends('adminlte::page')

@section('title', 'Edit Kategori SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
        <div>
            <h1 class="mb-1">Edit Kategori Dokumen</h1>
            <p class="text-muted small mb-0">
                Perbarui nama atau deskripsi kategori arsip dokumen perencanaan.
            </p>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ route('categories.index') }}"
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

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-pencil-square me-2" aria-hidden="true"></i>
                        Formulir Edit Kategori
                    </h3>
                </div>

                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $category->name) }}"
                                maxlength="100"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label for="description" class="form-label fw-semibold small">
                                Deskripsi
                            </label>
                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Masukkan keterangan singkat mengenai kategori ini..."
                            >{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="small text-muted mt-2">
                            <span class="text-danger">*</span> Wajib diisi. Perubahan nama kategori otomatis berlaku pada seluruh dokumen terkait.
                        </div>
                    </div>

                    <div class="card-footer d-flex flex-wrap gap-2 justify-content-end">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-save" aria-hidden="true"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                        Informasi Kategori
                    </h3>
                </div>
                <div class="card-body small text-muted">
                    <div class="mb-2">
                        <div class="sipadu-meta-label">Nama Saat Ini</div>
                        <div class="fw-semibold text-dark">{{ $category->name }}</div>
                    </div>
                    <div>
                        <div class="sipadu-meta-label">Terakhir Diperbarui</div>
                        <div class="text-dark tabular-nums">
                            {{ $category->updated_at
                                ? $category->updated_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') . ' WIB'
                                : '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
