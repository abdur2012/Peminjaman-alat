@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-plus-circle me-2" style="color: var(--primary);"></i>Tambah Kategori Baru</h2>
            <p class="text-muted mb-0">Daftarkan kategori baru untuk mengorganisir alat</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>Form Kategori
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <!-- Nama Kategori -->
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-tag me-2" style="color: var(--primary);"></i>
                            <strong>Nama Kategori</strong>
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Contoh: Elektronik, Peralatan Olahraga, Alat Tulis" required>
                        <small class="text-muted">Nama harus unik dan mudah diingat</small>
                        @error('name')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-2" style="color: var(--primary);"></i>
                            <strong>Deskripsi</strong>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Jelaskan kategori ini secara singkat...">{{ old('description') }}</textarea>
                        <small class="text-muted">Deskripsi membantu pengguna memahami jenis alat dalam kategori ini</small>
                        @error('description')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Kategori
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="fas fa-lightbulb me-2" style="color: var(--warning);"></i>
                    Tips Membuat Kategori
                </h5>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan nama yang <strong>singkat dan jelas</strong>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Hindari nama yang <strong>terlalu panjang</strong>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Setiap kategori harus <strong>unik</strong>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Tambahkan <strong>deskripsi</strong> untuk penjelasan
                    </li>
                    <li>
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan nama yang <strong>mudah diingat</strong>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title mb-2">
                    <i class="fas fa-folder-open me-2"></i>
                    Contoh Kategori
                </h6>
                <ul class="list-unstyled small text-muted">
                    <li>📱 Elektronik & Teknologi</li>
                    <li>⚽ Peralatan Olahraga</li>
                    <li>🖊️ Perlengkapan Kantor</li>
                    <li>📚 Peralatan Pembelajaran</li>
                    <li>🔧 Alat Maintenance</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
