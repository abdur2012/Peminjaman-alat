@extends('layouts.app')

@section('title', '📦 Dashboard Peminjam')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-circle me-2" style="color: var(--primary);"></i>
                    Informasi Profil Anda
                </h5>
            </div>
            <div class="card-body">
                <div class="profile-info">
                    <p class="mb-2">
                        <strong>Nama:</strong>
                        <span class="d-block text-muted">{{ auth()->user()->name }}</span>
                    </p>
                    <p class="mb-2">
                        <strong>Email:</strong>
                        <span class="d-block text-muted">{{ auth()->user()->email }}</span>
                    </p>
                    <p class="mb-2">
                        <strong>Telepon:</strong>
                        <span class="d-block text-muted">{{ auth()->user()->phone ?? 'Tidak ada' }}</span>
                    </p>
                    <p class="mb-3">
                        <strong>Alamat:</strong>
                        <span class="d-block text-muted">{{ auth()->user()->address ?? 'Tidak ada' }}</span>
                    </p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-edit me-2"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="row">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-card-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="stat-value">{{ $activeBorrowings->count() }}</div>
                    <div class="stat-label">Alat Dipinjam</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card warning">
                    <div class="stat-card-icon">
                        <i class="fas fa-hourglass-start"></i>
                    </div>
                    <div class="stat-value">{{ $pendingBorrowings->count() }}</div>
                    <div class="stat-label">Menunggu Disetujui</div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="stat-card danger">
                    <div class="stat-card-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div class="stat-value">Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }}</div>
                    <div class="stat-label">Denda Belum Bayar</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-exchange-alt me-2" style="color: #1abc9c;"></i>
                    Riwayat Peminjaman Anda
                </h5>
            </div>
            <div class="card-body">
                @if($myBorrowings->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Alat</th>
                                    <th>Kategori</th>
                                    <th>Qty</th>
                                    <th>Peminjaman</th>
                                    <th>Pengembalian</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($myBorrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <strong class="d-block">{{ $borrowing->item->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-light" style="background-color: #ecf0f1; color: #2c3e50;">
                                                {{ $borrowing->item->category->name }}
                                            </span>
                                        </td>
                                        <td><span class="badge badge-info">{{ $borrowing->quantity }}</span></td>
                                        <td>
                                            <small>{{ $borrowing->borrow_date->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            <small>{{ $borrowing->due_date->format('d/m/Y') }}</small>
                                            @if($borrowing->status === 'borrowed' && $borrowing->isOverdue())
                                                <br><span class="badge badge-danger">OVERDUE</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($borrowing->status === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @elseif($borrowing->status === 'approved')
                                                <span class="badge badge-info">Approved</span>
                                            @elseif($borrowing->status === 'borrowed')
                                                <span class="badge badge-primary">Dipinjam</span>
                                            @elseif($borrowing->status === 'returned')
                                                <span class="badge badge-success">Dikembalikan</span>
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
                        <i class="fas fa-inbox fa-3x text-muted mb-2" style="opacity: 0.7;"></i>
                        <p class="text-muted">Anda belum pernah melakukan peminjaman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2" style="color: var(--primary);"></i>
                    Ajukan Peminjaman
                </h5>
            </div>
            <div class="card-body text-center py-4">
                <p class="text-muted mb-3">Ingin meminjam alat? Klik tombol di bawah untuk melanjutkan.</p>
                <a href="{{ route('borrowings.create') }}" class="btn btn-primary w-100">
                    <i class="fas fa-plus me-2"></i> Ajukan Peminjaman
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2" style="color: #1abc9c;"></i>
                    Informasi Penting
                </h5>
            </div>
            <div class="card-body">
                <h6 class="mb-3" style="color: var(--primary);">📋 Peraturan Peminjaman:</h6>
                <ul class="small">
                    <li class="mb-1">
                        <i class="fas fa-calendar-alt me-2" style="color: #3498db;"></i>
                        Maksimal 7 hari peminjaman
                    </li>
                    <li class="mb-1">
                        <i class="fas fa-money-bill me-2" style="color: #e74c3c;"></i>
                        Denda Rp 10.000/hari keterlambatan
                    </li>
                    <li class="mb-1">
                        <i class="fas fa-check-circle me-2" style="color: #27ae60;"></i>
                        Barang harus dalam kondisi baik
                    </li>
                    <li class="mb-1">
                        <i class="fas fa-phone me-2" style="color: #f39c12;"></i>
                        Lapor jika ada kerusakan
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@if($unpaidFines->count() > 0)
    <div class="row mt-5">
        <div class="col-lg-12">
            <div class="card border-danger">
                <div class="card-header" style="background: linear-gradient(135deg, var(--danger), #c0392b);">
                    <h5 class="mb-0 text-white">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Denda yang Harus Dibayar
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-bell me-2"></i>
                        <strong>Perhatian!</strong> Anda memiliki denda yang belum dibayar. Segera lakukan pembayaran untuk menghindari masalah.
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Alat yang Dipinjam</th>
                                    <th>Nominal Denda</th>
                                    <th>Tanggal Denda</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unpaidFines as $fine)
                                    <tr>
                                        <td>
                                            <i class="fas fa-toolbox me-2" style="color: var(--primary);"></i>
                                            {{ $fine->borrowing->item->name }}
                                        </td>
                                        <td>
                                            <strong class="badge badge-danger" style="padding: 8px 12px; font-size: 0.9rem;">
                                                {{ $fine->getFormattedAmount() }}
                                            </strong>
                                        </td>
                                        <td>{{ $fine->fine_date->format('d/m/Y') }}</td>
                                        <td><span class="badge badge-danger">Belum Dibayar</span></td>
                                        <td>
                                            <a href="{{ route('fines.show', $fine) }}" class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('fines.pay', $fine) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Bayar denda {{ $fine->getFormattedAmount() }}?')" title="Bayar Sekarang">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info mt-4 mb-0">
                        <strong>Total Denda:</strong> 
                        <span class="h5 text-danger ms-2">Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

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
                    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i> Ajukan Peminjaman Baru
                    </a>
                    <a href="{{ route('borrowings.index') }}" class="btn btn-primary">
                        <i class="fas fa-list me-2"></i> Riwayat Peminjaman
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
                    Statistik Peminjaman Anda
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-hourglass-start me-2" style="color: #f39c12;"></i>Menunggu Approval</span>
                        <strong>{{ $pendingBorrowings ?? 0 }}</strong>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-box-open me-2" style="color: #3498db;"></i>Sedang Dipinjam</span>
                        <strong>{{ $activeBorrowings->count() }}</strong>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-exclamation-circle me-2" style="color: #e74c3c;"></i>Overdue</span>
                        <strong>{{ $overdueCount ?? 0 }}</strong>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-file-invoice-dollar me-2" style="color: #e74c3c;"></i>Denda Pending</span>
                        <strong class="text-danger">Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
