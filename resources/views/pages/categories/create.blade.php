@extends('adminlte::page')

@section('title', 'Tambah Kategori SIPADU')

@section('content_header')
    <div class="sipadu-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
        <div>
            <h1 class="mb-1">Tambah Kategori Dokumen</h1>
            <p class="text-muted small mb-0">
                Tambahkan kategori baru untuk pengelompokan dokumen perencanaan.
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
                        <i class="bi bi-folder-plus me-2" aria-hidden="true"></i>
                        Formulir Tambah Kategori
                    </h3>
                </div>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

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
                                placeholder="Contoh: Rencana Strategis"
                                value="{{ old('name') }}"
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
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="small text-muted mt-2">
                            <span class="text-danger">*</span> Wajib diisi. Nama kategori harus unik dan maksimal 100 karakter.
                        </div>
                    </div>

                    <div class="card-footer d-flex flex-wrap gap-2 justify-content-end">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-save" aria-hidden="true"></i>
                            <span>Simpan Kategori</span>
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
                        Panduan Penamaan
                    </h3>
                </div>
                <div class="card-body small text-muted">
                    <p class="mb-2">
                        Gunakan nama kategori yang jelas dan ringkas agar memudahkan pencarian dan pengelompokan dokumen pada laporan.
                    </p>
                    <ul class="mb-0 ps-3">
                        <li class="mb-1">Nama kategori tidak boleh sama dengan kategori yang sudah ada.</li>
                        <li>Deskripsi bersifat opsional untuk menjelaskan cakupan arsip.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop
