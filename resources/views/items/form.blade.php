@extends('layouts.app')

@section('title', isset($item) ? 'Edit Alat' : 'Tambah Alat')

@section('content')
<div class="page-header mb-4">
    <div>
        <h2 class="mb-0">{{ isset($item) ? 'Edit Alat' : 'Tambah Alat Baru' }}</h2>
        <p class="text-muted mb-0">{{ isset($item) ? 'Update data alat' : 'Daftarkan alat baru ke sistem' }}</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($item) ? route('items.update', $item) : route('items.store') }}" method="POST">
                    @csrf
                    @if(isset($item))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-toolbox me-2" style="color: var(--primary);"></i>
                            Nama Alat
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $item->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="code" class="form-label">
                            <i class="fas fa-barcode me-2" style="color: var(--primary);"></i>
                            Kode Alat
                        </label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $item->code ?? '') }}" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">
                            <i class="fas fa-layer-group me-2" style="color: var(--primary);"></i>
                            Kategori
                        </label>
                        <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="total_quantity" class="form-label">
                            <i class="fas fa-boxes me-2" style="color: var(--primary);"></i>
                            Jumlah Stok
                        </label>
                        <input type="number" class="form-control @error('total_quantity') is-invalid @enderror" id="total_quantity" name="total_quantity" value="{{ old('total_quantity', $item->total_quantity ?? 0) }}" min="0" required>
                        @error('total_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-2" style="color: var(--primary);"></i>
                            Deskripsi
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $item->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($item) ? 'Perbarui Alat' : 'Tambah Alat' }}
                        </button>
                        <a href="{{ route('items.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2" style="color: #1abc9c;"></i>
                    Panduan
                </h5>
            </div>
            <div class="card-body">
                <h6 class="mb-3" style="color: var(--primary);">📝 Informasi Penting:</h6>
                <ul class="small">
                    <li class="mb-2">
                        <strong>Nama Alat</strong><br>
                        <small class="text-muted">Nama unik untuk alat</small>
                    </li>
                    <li class="mb-2">
                        <strong>Kode Alat</strong><br>
                        <small class="text-muted">Identitas unik untuk tracking</small>
                    </li>
                    <li class="mb-2">
                        <strong>Kategori</strong><br>
                        <small class="text-muted">Pengelompokan alat</small>
                    </li>
                    <li class="mb-2">
                        <strong>Jumlah Stok</strong><br>
                        <small class="text-muted">Ketersediaan alat</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
