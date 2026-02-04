@extends('layouts.app')

@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="page-header mb-4">
    <div>
        <h2 class="mb-0">{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>
        <p class="text-muted mb-0">{{ isset($category) ? 'Update data kategori' : 'Buat kategori alat baru' }}</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($category) ? route('categories.update', $category) : route('categories.store') }}" method="POST">
                    @csrf
                    @if(isset($category))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-layer-group me-2" style="color: var(--primary);"></i>
                            Nama Kategori
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-2" style="color: var(--primary);"></i>
                            Deskripsi
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($category) ? 'Perbarui Kategori' : 'Tambah Kategori' }}
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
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
                <h6 class="mb-3" style="color: var(--primary);">📋 Contoh Kategori:</h6>
                <ul class="small">
                    <li class="mb-1">
                        <i class="fas fa-hammer me-2" style="color: var(--primary);"></i>
                        Peralatan Tangan
                    </li>
                    <li class="mb-1">
                        <i class="fas fa-electric me-2" style="color: var(--primary);"></i>
                        Peralatan Listrik
                    </li>
                    <li class="mb-1">
                        <i class="fas fa-wrench me-2" style="color: var(--primary);"></i>
                        Peralatan Berat
                    </li>
                    <li class="mb-1">
                        <i class="fas fa-desktop me-2" style="color: var(--primary);"></i>
                        Peralatan Elektronik
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
