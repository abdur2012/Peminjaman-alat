@extends('layouts.app')

@section('title', 'Edit Kategori - ' . $category->name)

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-edit me-2" style="color: var(--warning);"></i>Edit Kategori</h2>
            <p class="text-muted mb-0">Perbarui data kategori: <strong>{{ $category->name }}</strong></p>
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
                    <i class="fas fa-clipboard-list me-2"></i>Form Edit Kategori
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Kategori -->
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-tag me-2" style="color: var(--primary);"></i>
                            <strong>Nama Kategori</strong>
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $category->name) }}" 
                               placeholder="Masukkan nama kategori" required>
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
                                  placeholder="Jelaskan kategori ini...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Info Tanggal -->
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-clock me-2"></i>
                        <strong>Catatan:</strong> Data terakhir diperbarui pada {{ $category->updated_at->format('d M Y H:i') }}
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-2"></i>Perbarui Kategori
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
                    <i class="fas fa-info-circle me-2" style="color: var(--primary);"></i>
                    Informasi Kategori
                </h5>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <strong>Dibuat:</strong><br>
                        <span class="text-muted">{{ $category->created_at->format('d M Y H:i') }}</span>
                    </li>
                    <li class="mb-3">
                        <strong>Diperbarui:</strong><br>
                        <span class="text-muted">{{ $category->updated_at->format('d M Y H:i') }}</span>
                    </li>
                    <li>
                        <strong>Jumlah Alat:</strong><br>
                        <span class="badge bg-primary">{{ $category->items_count ?? $category->items()->count() }} alat</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Delete Button -->
        <div class="card border-danger mt-3">
            <div class="card-body">
                <h6 class="card-title text-danger mb-3">
                    <i class="fas fa-trash me-2"></i>Zona Berbahaya
                </h6>
                <p class="small text-muted mb-3">
                    Menghapus kategori tidak akan menghapus alat, hanya akan menghapus kategorinya saja.
                </p>
                <form action="{{ route('categories.destroy', $category) }}" method="POST" 
                      onsubmit="return confirm('Yakin ingin menghapus kategori ini? Tindakan ini tidak dapat dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-trash me-2"></i>Hapus Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
