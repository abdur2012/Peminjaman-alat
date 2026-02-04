@extends('layouts.app')

@section('title', '🛠️ Kelola Alat')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Kelola Alat</h2>
            <p class="text-muted mb-0">Daftar semua alat yang tersedia</p>
        </div>
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Tambah Alat
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-toolbox"></i>
            </div>
            <div class="stat-value">{{ $totalItems }}</div>
            <div class="stat-label">Total Alat</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $totalAvailable }}</div>
            <div class="stat-label">Tersedia</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-card-icon">
                <i class="fas fa-hand-holding"></i>
            </div>
            <div class="stat-value">{{ $totalBorrowed }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card info">
            <div class="stat-card-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stat-value">{{ $totalCategories }}</div>
            <div class="stat-label">Kategori</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($items->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Kode</th>
                            <th>Stok</th>
                            <th>Tersedia</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: #ecf0f1; color: #2c3e50;">
                                        {{ $item->category->name }}
                                    </span>
                                </td>
                                <td>
                                    <code class="text-muted">{{ $item->code }}</code>
                                </td>
                                <td>
                                    <span class="badge badge-light" style="background-color: #ecf0f1; color: #2c3e50;">
                                        {{ $item->total_quantity }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->getAvailableQuantity() > 0)
                                        <span class="badge badge-success">{{ $item->getAvailableQuantity() }}</span>
                                    @else
                                        <span class="badge badge-danger">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($item->description, 30) }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $items->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-2" style="opacity: 0.7;"></i>
                <p class="text-muted">Tidak ada alat terdaftar</p>
                <a href="{{ route('items.create') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-plus me-2"></i> Tambah Alat Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
