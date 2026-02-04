@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-eye me-2" style="color: var(--info);"></i>Detail Peminjaman</h2>
            <p class="text-muted mb-0">Informasi lengkap permintaan peminjaman alat</p>
        </div>
        <div class="d-flex gap-2">
            @if($borrowing->status === 'pending' && auth()->user()->id === $borrowing->user_id)
                <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
                <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" style="display: inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus peminjaman ini?')">
                        <i class="fas fa-trash me-2"></i>Hapus
                    </button>
                </form>
            @endif
            <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Detail Peminjaman -->
    <div class="col-lg-8">
        <!-- Status & Informasi Utama -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Peminjaman
                    </h5>
                    <span class="badge bg-{{ $borrowing->status === 'pending' ? 'warning' : ($borrowing->status === 'approved' ? 'info' : ($borrowing->status === 'borrowed' ? 'primary' : ($borrowing->status === 'returned' ? 'success' : 'danger'))) }}" style="font-size: 0.9rem;">
                        {{ ucfirst($borrowing->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <!-- Status Peminjaman -->
                <div class="mb-4">
                    <div class="progress" style="height: 25px;">
                        @php
                            $statusSteps = ['pending' => 0, 'approved' => 33, 'borrowed' => 66, 'returned' => 100];
                            $currentProgress = $statusSteps[$borrowing->status] ?? 0;
                        @endphp
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $currentProgress }}%" 
                             aria-valuenow="{{ $currentProgress }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $borrowing->status }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Pending → Disetujui → Diambil → Dikembalikan
                    </small>
                </div>

                <!-- Informasi Alat -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Alat yang Dipinjam</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->item->name }}</strong>
                        </p>
                        <small class="text-muted">Kode: <code>{{ $borrowing->item->item_code }}</code></small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Kategori</h6>
                        <p class="mb-0">
                            <span class="badge bg-primary">{{ $borrowing->item->category->name }}</span>
                        </p>
                    </div>
                </div>

                <hr>

                <!-- Informasi Peminjam -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Nama Peminjam</h6>
                        <p class="fs-6 mb-0"><strong>{{ $borrowing->user->name }}</strong></p>
                        <small class="text-muted">{{ $borrowing->user->email }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Role</h6>
                        <p class="mb-0">
                            @if($borrowing->user->isAdmin())
                                <span class="badge bg-danger">Admin</span>
                            @elseif($borrowing->user->isOfficer())
                                <span class="badge bg-warning">Petugas</span>
                            @else
                                <span class="badge bg-info">Peminjam</span>
                            @endif
                        </p>
                    </div>
                </div>

                <hr>

                <!-- Tanggal dan Waktu -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Tanggal Peminjaman</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->borrow_date->format('d M Y') }}</strong>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Tanggal Kembali</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->due_date->format('d M Y') }}</strong>
                        </p>
                    </div>
                </div>

                @if($borrowing->return_date)
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Tanggal Dikembalikan</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->return_date->format('d M Y') }}</strong>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Durasi Peminjaman</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->borrow_date->diffInDays($borrowing->return_date) }} hari</strong>
                        </p>
                    </div>
                </div>
                @else
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Durasi Peminjaman</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->borrow_date->diffInDays($borrowing->due_date) }} hari</strong>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Waktu Tersisa</h6>
                        @php
                            $daysLeft = now()->diffInDays($borrowing->due_date, false);
                        @endphp
                        <p class="fs-6 mb-0">
                            @if($daysLeft > 0)
                                <span class="badge bg-success">{{ $daysLeft }} hari lagi</span>
                            @elseif($daysLeft === 0)
                                <span class="badge bg-warning">Hari ini harus dikembalikan</span>
                            @else
                                <span class="badge bg-danger">{{ abs($daysLeft) }} hari terlambat</span>
                            @endif
                        </p>
                    </div>
                </div>
                @endif

                <hr>

                <!-- Jumlah -->
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Jumlah Peminjaman</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->quantity }} unit</strong>
                        </p>
                    </div>
                </div>

                @if($borrowing->notes)
                <hr>
                <div class="mb-0">
                    <h6 class="text-muted mb-2">Catatan</h6>
                    <p class="text-justify mb-0">{{ $borrowing->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Informasi Persetujuan -->
        @if($borrowing->approved_by)
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-check-circle me-2"></i>Informasi Persetujuan
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Disetujui Oleh</h6>
                        <p class="fs-6 mb-0"><strong>{{ $borrowing->approver->name }}</strong></p>
                        <small class="text-muted">{{ $borrowing->approver->email }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Tanggal Persetujuan</h6>
                        <p class="fs-6 mb-0">
                            <strong>{{ $borrowing->updated_at->format('d M Y H:i') }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Informasi Denda (jika ada) -->
        @if($borrowing->fines->count() > 0)
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-money-bill-wave me-2"></i>Informasi Denda
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Hari Terlambat</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowing->fines as $fine)
                            <tr>
                                <td>{{ $fine->created_at->format('d M Y') }}</td>
                                <td>{{ $fine->days_overdue }} hari</td>
                                <td><strong>Rp {{ number_format($fine->amount, 0, ',', '.') }}</strong></td>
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

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Ringkasan -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Ringkasan
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block">Status Saat Ini</small>
                    <div class="mt-2">
                        <span class="badge bg-{{ $borrowing->status === 'pending' ? 'warning' : ($borrowing->status === 'approved' ? 'info' : ($borrowing->status === 'borrowed' ? 'primary' : ($borrowing->status === 'returned' ? 'success' : 'danger'))) }}" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            {{ ucfirst($borrowing->status) }}
                        </span>
                    </div>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block">Alat</small>
                    <p class="mb-0 fw-bold">{{ $borrowing->item->name }}</p>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block">Peminjam</small>
                    <p class="mb-0 fw-bold">{{ $borrowing->user->name }}</p>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block">Jumlah</small>
                    <p class="mb-0 fw-bold">{{ $borrowing->quantity }} unit</p>
                </div>

                <div>
                    <small class="text-muted d-block">Total Denda</small>
                    <p class="mb-0 fw-bold text-danger">
                        Rp {{ number_format($borrowing->fines()->sum('amount'), 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Aksi Cepat (untuk Officer/Admin) -->
        @if(auth()->user()->isOfficer() || auth()->user()->isAdmin())
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tasks me-2"></i>Aksi
                </h5>
            </div>
            <div class="card-body">
                @if($borrowing->status === 'pending')
                    <div class="d-flex gap-2 flex-column">
                        <form method="POST" action="{{ route('borrowings.approve', $borrowing) }}">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Setujui peminjaman ini?')">
                                <i class="fas fa-check me-2"></i>Setujui
                            </button>
                        </form>
                        <form method="POST" action="{{ route('borrowings.reject', $borrowing) }}">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Tolak peminjaman ini?')">
                                <i class="fas fa-times me-2"></i>Tolak
                            </button>
                        </form>
                    </div>
                @elseif($borrowing->status === 'approved')
                    <form method="POST" action="{{ route('borrowings.confirmBorrow', $borrowing) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Konfirmasi pengambilan alat ini?')">
                            <i class="fas fa-hand-holding me-2"></i>Konfirmasi Pengambilan
                        </button>
                    </form>
                @elseif($borrowing->status === 'borrowed')
                    <form method="POST" action="{{ route('borrowings.return', $borrowing) }}">
                        @csrf
                        <button type="submit" class="btn btn-success w-100" onclick="return confirm('Konfirmasi pengembalian alat ini?')">
                            <i class="fas fa-undo me-2"></i>Konfirmasi Pengembalian
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
