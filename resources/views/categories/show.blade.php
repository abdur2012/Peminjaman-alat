@extends('layouts.app')

@section('title', 'Detail Kategori - ' . $category->name)

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-eye me-2" style="color: var(--info);"></i>{{ $category->name }}</h2>
            <p class="text-muted mb-0">Detail kategori dan daftar alat</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Detail Kategori -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informasi Kategori
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Nama Kategori</h6>
                        <p class="fs-5"><strong>{{ $category->name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Total Alat</h6>
                        <p class="fs-5">
                            <span class="badge bg-primary" style="font-size: 1rem;">
                                {{ $category->items_count ?? $category->items()->count() }} alat
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="text-muted mb-2">Deskripsi</h6>
                    <p class="text-justify">
                        {{ $category->description ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>

                <hr>

                <div class="row text-muted small">
                    <div class="col-md-6">
                        <p class="mb-0">
                            <strong>Dibuat:</strong> {{ $category->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">
                            <strong>Diperbarui:</strong> {{ $category->updated_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Alat dalam Kategori -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Alat dalam Kategori Ini
                </h5>
            </div>
            <div class="card-body">
                @if($category->items->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Alat</th>
                                    <th>Kode</th>
                                    <th>Stok</th>
                                    <th>Tersedia</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->name }}</strong>
                                        </td>
                                        <td>
                                            <code class="text-muted">{{ $item->item_code }}</code>
                                        </td>
                                        <td>
                                            <span class="badge badge-light" style="background-color: #ecf0f1; color: #2c3e50;">
                                                {{ $item->stock }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($item->getAvailableQuantity() > 0)
                                                <span class="badge bg-success">{{ $item->getAvailableQuantity() }}</span>
                                            @else
                                                <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-2" style="opacity: 0.5;"></i>
                        <p>Tidak ada alat dalam kategori ini</p>
                        <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm mt-2">
                            <i class="fas fa-plus me-1"></i>Tambah Alat
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Ringkasan
                </h5>
            </div>
            <div class="card-body">
                <div class="stat-card">
                    <div class="stat-card-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="stat-value">{{ $category->items_count ?? $category->items()->count() }}</div>
                    <div class="stat-label">Total Alat</div>
                </div>

                <hr class="my-3">

                <div class="list-unstyled small">
                    <div class="mb-2">
                        <strong>Informasi Penting:</strong>
                    </div>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Kategori dapat diedit kapan saja
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Menghapus tidak akan menghapus alat
                    </li>
                    <li>
                        <i class="fas fa-check text-success me-2"></i>
                        Alat akan kehilangan kategorinya jika kategori dihapus
                    </li>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
