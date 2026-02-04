@extends('layouts.app')

@section('title', 'Edit Alat - ' . $item->name)

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-edit me-2" style="color: var(--warning);"></i>Edit Alat</h2>
            <p class="text-muted mb-0">Perbarui data alat: <strong>{{ $item->name }}</strong></p>
        </div>
        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>Form Edit Alat
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('items.update', $item) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Alat -->
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-toolbox me-2" style="color: var(--primary);"></i>
                            <strong>Nama Alat</strong>
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $item->name) }}" 
                               placeholder="Masukkan nama alat" required>
                        @error('name')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Kode Alat -->
                    <div class="mb-3">
                        <label for="item_code" class="form-label">
                            <i class="fas fa-barcode me-2" style="color: var(--primary);"></i>
                            <strong>Kode Alat</strong>
                        </label>
                        <input type="text" class="form-control @error('item_code') is-invalid @enderror" 
                               id="item_code" name="item_code" value="{{ old('item_code', $item->item_code) }}" 
                               placeholder="Masukkan kode alat" required>
                        <small class="text-muted">Kode unik untuk identifikasi alat</small>
                        @error('item_code')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label">
                            <i class="fas fa-layer-group me-2" style="color: var(--primary);"></i>
                            <strong>Kategori</strong>
                        </label>
                        <select class="form-control @error('category_id') is-invalid @enderror" 
                                id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">
                            <i class="fas fa-boxes me-2" style="color: var(--primary);"></i>
                            <strong>Stok</strong>
                        </label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                               id="stock" name="stock" value="{{ old('stock', $item->stock) }}" 
                               min="0" required>
                        <small class="text-muted">Jumlah unit yang tersedia saat ini</small>
                        @error('stock')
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
                                  placeholder="Masukkan deskripsi atau spesifikasi alat">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Info Tanggal -->
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-clock me-2"></i>
                        <strong>Catatan:</strong> Data terakhir diperbarui pada {{ $item->updated_at->format('d M Y H:i') }}
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-2"></i>Perbarui Alat
                        </button>
                        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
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
                    Informasi Alat
                </h5>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <strong>Dibuat:</strong><br>
                        <span class="text-muted">{{ $item->created_at->format('d M Y H:i') }}</span>
                    </li>
                    <li class="mb-2">
                        <strong>Diperbarui:</strong><br>
                        <span class="text-muted">{{ $item->updated_at->format('d M Y H:i') }}</span>
                    </li>
                    <li class="mb-3">
                        <strong>Stok Tersedia:</strong><br>
                        <span class="badge bg-success">{{ $item->stock }} unit</span>
                    </li>
                    <li>
                        <strong>Kategori:</strong><br>
                        <span class="text-muted">{{ $item->category->name }}</span>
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
                <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus alat ini? Tindakan ini tidak dapat dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-trash me-2"></i>Hapus Alat
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
