@extends('layouts.app')

@section('title', 'Detail Alat - ' . $item->name)

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-eye me-2" style="color: var(--info);"></i>{{ $item->name }}</h2>
            <p class="text-muted mb-0">Detail lengkap alat dan riwayat peminjaman</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('items.edit', $item) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Detail Alat -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informasi Alat
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Nama Alat</h6>
                        <p class="fs-5"><strong>{{ $item->name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Kode Alat</h6>
                        <p class="fs-5"><code>{{ $item->item_code }}</code></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Kategori</h6>
                        <p>
                            <span class="badge bg-primary">{{ $item->category->name }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Total Stok</h6>
                        <p class="fs-5">
                            <strong>{{ $item->stock }}</strong> unit
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Stok Tersedia</h6>
                        <p>
                            @if($item->getAvailableQuantity() > 0)
                                <span class="badge bg-success" style="font-size: 1rem;">
                                    {{ $item->getAvailableQuantity() }} unit
                                </span>
                            @else
                                <span class="badge bg-danger" style="font-size: 1rem;">Habis</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Sedang Dipinjam</h6>
                        <p>
                            <span class="badge bg-warning" style="font-size: 1rem;">
                                {{ $item->getBorrowingCount() }} unit
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="text-muted mb-2">Deskripsi</h6>
                    <p class="text-justify">
                        {{ $item->description ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>

                <hr>

                <div class="row text-muted small">
                    <div class="col-md-6">
                        <p class="mb-0">
                            <strong>Dibuat:</strong> {{ $item->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">
                            <strong>Diperbarui:</strong> {{ $item->updated_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Card -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Status Alat
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-card-icon">
                                <i class="fas fa-boxes" style="color: #3498db;"></i>
                            </div>
                            <div class="stat-value">{{ $item->stock }}</div>
                            <div class="stat-label">Total Stok</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-card-icon">
                                <i class="fas fa-check-circle" style="color: #27ae60;"></i>
                            </div>
                            <div class="stat-value">{{ $item->getAvailableQuantity() }}</div>
                            <div class="stat-label">Tersedia</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-card-icon">
                                <i class="fas fa-hand-holding-box" style="color: #e74c3c;"></i>
                            </div>
                            <div class="stat-value">{{ $item->getBorrowingCount() }}</div>
                            <div class="stat-label">Sedang Dipinjam</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Riwayat Peminjaman
                </h5>
            </div>
            <div class="card-body">
                @if($borrowingHistory->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($borrowingHistory as $borrowing)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $borrowing->user->name }}</h6>
                                        <small class="text-muted">
                                            @if($borrowing->status === 'borrowed')
                                                <span class="badge bg-warning">Sedang Dipinjam</span>
                                            @elseif($borrowing->status === 'returned')
                                                <span class="badge bg-success">Dikembalikan</span>
                                            @elseif($borrowing->status === 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-info">{{ ucfirst($borrowing->status) }}</span>
                                            @endif
                                        </small>
                                    </div>
                                    <small class="text-muted text-nowrap ms-2">
                                        {{ $borrowing->created_at->format('d M Y') }}
                                    </small>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    Qty: {{ $borrowing->quantity }} unit
                                </small>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $borrowingHistory->links() }}
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2" style="opacity: 0.5;"></i>
                        <p>Belum ada riwayat peminjaman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
