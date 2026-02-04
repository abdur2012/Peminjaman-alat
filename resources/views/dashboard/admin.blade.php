@extends('layouts.app')

@section('title', '📊 Dashboard Admin')

@section('content')
<div class="row mb-5">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total User Sistem</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card danger">
            <div class="stat-card-icon">
                <i class="fas fa-toolbox"></i>
            </div>
            <div class="stat-value">{{ $totalItems }}</div>
            <div class="stat-label">Total Stok Alat</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value">{{ $overdueBorrowings }}</div>
            <div class="stat-label">Peminjaman Overdue</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-card-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="stat-value">Rp {{ number_format($totalFines, 0, ',', '.') }}</div>
            <div class="stat-label">Denda Belum Dibayar</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2" style="color: var(--primary);"></i>
                    Peminjaman Terbaru
                </h5>
            </div>
            <div class="card-body">
                @if($recentBorrowings->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Qty</th>
                                    <th>Tanggal Peminjaman</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBorrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-2" style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--info)); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.8rem;">
                                                    {{ substr($borrowing->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <strong>{{ $borrowing->user->name }}</strong>
                                                    <br><small class="text-muted">{{ $borrowing->user->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <i class="fas fa-toolbox me-2" style="color: var(--primary);"></i>
                                            {{ $borrowing->item->name }}
                                        </td>
                                        <td><span class="badge badge-info">{{ $borrowing->quantity }}</span></td>
                                        <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                                        <td>
                                            @if($borrowing->status === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @elseif($borrowing->status === 'approved')
                                                <span class="badge badge-info">Approved</span>
                                            @elseif($borrowing->status === 'borrowed')
                                                <span class="badge badge-primary">Borrowed</span>
                                            @elseif($borrowing->status === 'returned')
                                                <span class="badge badge-success">Returned</span>
                                            @elseif($borrowing->status === 'overdue')
                                                <span class="badge badge-danger">Overdue</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3" style="opacity: 0.5;"></i>
                        <p class="text-muted">Belum ada data peminjaman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tachometer-alt me-2" style="color: var(--primary);"></i>
                    Ringkasan & Aksi
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <p class="text-muted small mb-2">OVERVIEW PEMINJAMAN</p>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Peminjaman</span>
                            <strong>{{ $totalBorrowings }}</strong>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" style="width: 100%; background: linear-gradient(90deg, var(--primary), var(--info));"></div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <p class="text-muted small mb-3">AKSI CEPAT</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i> Tambah User
                        </a>
                        <a href="{{ route('items.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Tambah Alat
                        </a>
                        <a href="{{ route('categories.create') }}" class="btn btn-primary">
                            <i class="fas fa-tags me-2"></i> Tambah Kategori
                        </a>
                    </div>
                </div>

                <hr>

                <div>
                    <p class="text-muted small mb-3">QUICK NAVIGATION</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-users"></i> Kelola Users
                        </a>
                        <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-toolbox"></i> Kelola Items
                        </a>
                        <a href="{{ route('borrowings.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-exchange-alt"></i> Peminjaman
                        </a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-cog"></i> Profil Saya
                        </a>
                    </div>

                    <hr>

                    <div>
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
        </div>
    </div>
</div>
@endsection
