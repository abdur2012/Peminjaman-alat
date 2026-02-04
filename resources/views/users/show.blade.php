@extends('layouts.app')

@section('title', 'Detail Pengguna - ' . $user->name)

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-user-circle me-2" style="color: var(--info);"></i>{{ $user->name }}</h2>
            <p class="text-muted mb-0">Profil pengguna dan riwayat peminjaman</p>
        </div>
        <div class="d-flex gap-2">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
            @endif
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Profil Pengguna -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-id-card me-2"></i>Profil Pengguna
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="avatar-large mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                </div>

                <h5 class="card-title">{{ $user->name }}</h5>

                <div class="mb-3">
                    @if($user->role === 'admin')
                        <span class="badge bg-danger" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            <i class="fas fa-shield-alt me-2"></i>Admin
                        </span>
                    @elseif($user->role === 'petugas')
                        <span class="badge bg-warning" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            <i class="fas fa-user-tie me-2"></i>Petugas
                        </span>
                    @else
                        <span class="badge bg-info" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            <i class="fas fa-users me-2"></i>Peminjam
                        </span>
                    @endif
                </div>

                <hr>

                <div class="text-start mb-3">
                    <h6 class="text-muted mb-2">Informasi Kontak</h6>
                    <div class="mb-2">
                        <small class="text-muted d-block">Email</small>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                    @if($user->phone)
                    <div class="mb-2">
                        <small class="text-muted d-block">Telepon</small>
                        <p class="mb-0">{{ $user->phone }}</p>
                    </div>
                    @endif
                    @if($user->address)
                    <div class="mb-2">
                        <small class="text-muted d-block">Alamat</small>
                        <p class="mb-0">{{ $user->address }}</p>
                    </div>
                    @endif
                </div>

                <hr>

                <div class="text-start">
                    <h6 class="text-muted mb-2">Data Sistem</h6>
                    <div class="mb-2">
                        <small class="text-muted d-block">User ID</small>
                        <p class="mb-0">#{{ $user->id }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Terdaftar</small>
                        <p class="mb-0">{{ $user->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Terakhir Update</small>
                        <p class="mb-0">{{ $user->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Statistik
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Peminjaman</span>
                        <span class="badge bg-primary" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            {{ $borrowings->count() }}
                        </span>
                    </div>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Peminjaman Aktif</span>
                        <span class="badge bg-info" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            {{ $borrowings->whereIn('status', ['pending', 'approved', 'borrowed'])->count() }}
                        </span>
                    </div>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Denda</span>
                        <span class="badge bg-danger" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            Rp {{ number_format($unpaidFines, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="mb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Denda Belum Dibayar</span>
                        <span class="badge bg-warning" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            {{ $borrowings->flatMap(function($b) { return $b->fines; })->where('is_paid', false)->count() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Peminjaman
                    </h5>
                    <span class="badge bg-secondary">{{ $borrowings->count() }} Peminjaman</span>
                </div>
            </div>
            <div class="card-body">
                @if($borrowings->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Pengguna belum melakukan peminjaman
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Peminjaman</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowings as $borrowing)
                            <tr>
                                <td>
                                    <strong>{{ $borrowing->item->name }}</strong><br>
                                    <small class="text-muted">{{ $borrowing->item->category->name }}</small>
                                </td>
                                <td>{{ $borrowing->quantity }} unit</td>
                                <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                <td>{{ $borrowing->due_date->format('d M Y') }}</td>
                                <td>
                                    @if($borrowing->status === 'pending')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($borrowing->status === 'approved')
                                        <span class="badge bg-info">Disetujui</span>
                                    @elseif($borrowing->status === 'borrowed')
                                        <span class="badge bg-primary">Dipinjam</span>
                                    @elseif($borrowing->status === 'returned')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>

        <!-- Denda -->
        @php
            $fines = $borrowings->flatMap(function($b) { return $b->fines; });
        @endphp
        @if($fines->isNotEmpty())
        <div class="card mt-4">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>Daftar Denda
                    </h5>
                    <span class="badge bg-danger">{{ $fines->count() }} Denda</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Peminjaman</th>
                                <th>Hari Terlambat</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fines as $fine)
                            <tr>
                                <td>
                                    <strong>{{ $fine->borrowing->item->name }}</strong>
                                </td>
                                <td>{{ $fine->days_overdue }} hari</td>
                                <td class="fw-bold text-danger">
                                    Rp {{ number_format($fine->amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($fine->is_paid)
                                        <span class="badge bg-success">Sudah Dibayar</span>
                                    @else
                                        <span class="badge bg-danger">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('fines.show', $fine) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
