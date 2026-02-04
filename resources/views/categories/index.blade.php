@extends('layouts.app')

@section('title', '📂 Kelola Kategori')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Kelola Kategori</h2>
            <p class="text-muted mb-0">Atur kategori alat dalam sistem</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Tambah Kategori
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
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stat-value">{{ $totalCategories }}</div>
            <div class="stat-label">Total Kategori</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($categories->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Alat</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $category->description ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        {{ $category->items->count() }} alat
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $category->created_at->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                {{ $categories->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-2" style="opacity: 0.7;"></i>
                <p class="text-muted">Tidak ada kategori terdaftar</p>
                <a href="{{ route('categories.create') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-plus me-2"></i> Buat Kategori Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
