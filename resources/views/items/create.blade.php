@extends('layouts.app')

@section('title', 'Tambah Alat')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-plus-circle me-2" style="color: var(--primary);"></i>Tambah Alat Baru</h2>
            <p class="text-muted mb-0">Daftarkan alat baru ke dalam sistem</p>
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
                    <i class="fas fa-clipboard-list me-2"></i>Form Alat
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf

                    <!-- Nama Alat -->
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-toolbox me-2" style="color: var(--primary);"></i>
                            <strong>Nama Alat</strong>
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Contoh: Proyektor, Laptop, Mikrofon" required>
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
                               id="item_code" name="item_code" value="{{ old('item_code') }}" 
                               placeholder="Contoh: PRJ001, LAP002" required>
                        <small class="text-muted">Kode harus unik dan tidak boleh sama dengan alat lain</small>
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
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                               id="stock" name="stock" value="{{ old('stock', 0) }}" 
                               min="0" required>
                        <small class="text-muted">Jumlah alat yang tersedia</small>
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
                                  placeholder="Masukkan deskripsi atau spesifikasi alat">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Alat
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
                    Petunjuk
                </h5>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Nama Alat:</strong> Nama yang mudah dikenali
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Kode Alat:</strong> Identitas unik untuk setiap alat
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Kategori:</strong> Golongan jenis alat
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Stok:</strong> Jumlah unit yang tersedia
                    </li>
                    <li>
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Deskripsi:</strong> Spesifikasi atau catatan penting
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
