@extends('layouts.app')

@section('title', '👨‍🔧 Dashboard Petugas')

@section('content')
<div class="row mb-5">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-card-icon">
                <i class="fas fa-hourglass-start"></i>
            </div>
            <div class="stat-value">{{ $pendingBorrowings->count() }}</div>
            <div class="stat-label">Persetujuan Pending</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <div class="stat-value">{{ $borrowedItems->count() }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card danger">
            <div class="stat-card-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="stat-value">{{ $overdueCount }}</div>
            <div class="stat-label">Status Overdue</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-card-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="stat-value">{{ $unpaidFines->count() }}</div>
            <div class="stat-label">Denda Belum Dibayar</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2" style="color: #f39c12;"></i>
                    Permintaan Menunggu Persetujuan
                </h5>
            </div>
            <div class="card-body">
                @if($pendingBorrowings->count())
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Qty</th>
                                    <th>Batas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingBorrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <strong class="d-block">{{ $borrowing->user->name }}</strong>
                                            <small class="text-muted">{{ $borrowing->user->phone }}</small>
                                        </td>
                                        <td>{{ $borrowing->item->name }}</td>
                                        <td><span class="badge badge-info">{{ $borrowing->quantity }}</span></td>
                                        <td>
                                            <small class="badge badge-light">
                                                {{ $borrowing->due_date->format('d/m/Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger" title="Tolak">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-2x text-success mb-2" style="opacity: 0.7;"></i>
                        <p class="text-muted">Tidak ada permintaan pending</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-box me-2" style="color: #3498db;"></i>
                    Alat yang Sedang Dipinjam
                </h5>
            </div>
            <div class="card-body">
                @if($borrowedItems->count())
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Batas</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($borrowedItems as $borrowing)
                                    <tr>
                                        <td>{{ $borrowing->user->name }}</td>
                                        <td>{{ $borrowing->item->name }}</td>
                                        <td>
                                            {{ $borrowing->due_date->format('d/m/Y') }}
                                            @if($borrowing->isOverdue())
                                                <br><span class="badge badge-danger mt-1">{{ $borrowing->getDaysOverdue() }} hari telat</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($borrowing->status === 'approved')
                                                <span class="badge badge-info">Approved</span>
                                            @elseif($borrowing->status === 'borrowed')
                                                <span class="badge badge-primary">Borrowed</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($borrowing->status === 'approved')
                                                <form action="{{ route('borrowings.confirmBorrow', $borrowing) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary" title="Confirm Borrow">
                                                        <i class="fas fa-check-circle"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Return Item">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-2x text-muted mb-2" style="opacity: 0.7;"></i>
                        <p class="text-muted">Tidak ada alat yang sedang dipinjam</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tachometer-alt me-2" style="color: var(--primary);"></i>
                    Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('items.index') }}" class="btn btn-primary">
                        <i class="fas fa-toolbox me-2"></i> Kelola Alat
                    </a>
                    <a href="{{ route('borrowings.index') }}" class="btn btn-primary">
                        <i class="fas fa-exchange-alt me-2"></i> Kelola Peminjaman
                    </a>
                    <a href="{{ route('fines.index') }}" class="btn btn-primary">
                        <i class="fas fa-file-invoice-dollar me-2"></i> Kelola Denda
                    </a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                        <i class="fas fa-cog me-2"></i> Profil Saya
                    </a>
                </div>
                <hr>
                <p class="text-muted small mb-2">SESSION</p>
                <form method="POST" action="{{ route('logout') }}" style="display: block; width: 100%;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2" style="color: var(--success);"></i>
                    Statistik Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-hourglass-start me-2" style="color: #f39c12;"></i>Menunggu Approval</span>
                        <strong>{{ $pendingBorrowings->count() }}</strong>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-box-open me-2" style="color: #3498db;"></i>Sedang Dipinjam</span>
                        <strong>{{ $borrowedItems->count() }}</strong>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-exclamation-circle me-2" style="color: #e74c3c;"></i>Overdue</span>
                        <strong>{{ $overdueCount }}</strong>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-file-invoice-dollar me-2" style="color: #27ae60;"></i>Denda Pending</span>
                        <strong>{{ $unpaidFines->count() }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-file-invoice-dollar me-2" style="color: #e74c3c;"></i>
                    Daftar Denda yang Belum Dibayar
                </h5>
            </div>
            <div class="card-body">
                @if($unpaidFines->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Nominal Denda</th>
                                    <th>Tanggal Denda</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unpaidFines as $fine)
                                    <tr>
                                        <td>
                                            <strong>{{ $fine->borrowing->user->name }}</strong>
                                        </td>
                                        <td>
                                            <i class="fas fa-toolbox me-2" style="color: var(--primary);"></i>
                                            {{ $fine->borrowing->item->name }}
                                        </td>
                                        <td>
                                            <span class="badge badge-danger" style="padding: 8px 12px; font-size: 0.9rem;">
                                                {{ $fine->getFormattedAmount() }}
                                            </span>
                                        </td>
                                        <td>{{ $fine->fine_date->format('d/m/Y') }}</td>
                                        <td><span class="badge badge-danger">Belum Dibayar</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-smile-wink fa-3x text-success mb-2" style="opacity: 0.7;"></i>
                        <p class="text-muted">Tidak ada denda yang belum dibayar - Bagus!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
