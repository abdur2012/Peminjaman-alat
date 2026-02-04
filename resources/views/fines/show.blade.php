@extends('layouts.app')

@section('title', 'Detail Denda')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-receipt me-2" style="color: var(--warning);"></i>Detail Denda</h2>
            <p class="text-muted mb-0">Informasi lengkap denda peminjaman</p>
        </div>
        <a href="{{ route('fines.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Detail Denda -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informasi Denda
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Peminjam</h6>
                        <p class="fs-5"><strong>{{ $fine->borrowing->user->name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Alat</h6>
                        <p class="fs-5"><strong>{{ $fine->borrowing->item->name }}</strong></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Jumlah Denda</h6>
                        <p class="fs-5">
                            <span class="badge bg-danger" style="font-size: 1rem;">
                                Rp {{ number_format($fine->amount, 0, ',', '.') }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Status</h6>
                        <p>
                            @if($fine->status === 'paid')
                                <span class="badge bg-success" style="font-size: 0.9rem;">Sudah Dibayar</span>
                            @else
                                <span class="badge bg-danger" style="font-size: 0.9rem;">Belum Dibayar</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Tanggal Denda</h6>
                        <p>{{ $fine->fine_date->format('d M Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Alasan Denda</h6>
                        <p>Keterlambatan pengembalian alat</p>
                    </div>
                </div>

                <hr>

                <!-- Info Peminjaman -->
                <h6 class="mb-3"><i class="fas fa-hand-holding me-2"></i>Informasi Peminjaman</h6>
                <div class="row text-muted small">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Tanggal Peminjaman:</strong></p>
                        <p>{{ $fine->borrowing->borrow_date->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Tanggal Kembali Seharusnya:</strong></p>
                        <p>{{ $fine->borrowing->due_date->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="row text-muted small">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Jumlah Dipinjam:</strong></p>
                        <p>{{ $fine->borrowing->quantity }} unit</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Status Peminjaman:</strong></p>
                        <p>
                            @switch($fine->borrowing->status)
                                @case('pending')
                                    <span class="badge bg-warning">Menunggu Approval</span>
                                @break
                                @case('approved')
                                    <span class="badge bg-info">Disetujui</span>
                                @break
                                @case('borrowed')
                                    <span class="badge bg-danger">Sedang Dipinjam</span>
                                @break
                                @case('returned')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @break
                                @default
                                    <span class="badge bg-secondary">{{ $fine->borrowing->status }}</span>
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        @if($fine->status === 'unpaid' && auth()->user()->id === $fine->borrowing->user_id)
            <div class="card border-success">
                <div class="card-body">
                    <form action="{{ route('fines.pay', $fine) }}" method="POST">
                        @csrf
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Bayar Denda Sekarang</h6>
                                <p class="text-muted small mb-0">Klik tombol di bawah untuk menandai denda sebagai sudah dibayar</p>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-money-bill-wave me-2"></i>Bayar Denda
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @elseif($fine->status === 'paid')
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Denda Sudah Dibayar</strong>
                <p class="small mb-0 mt-1">Terima kasih telah membayar denda</p>
            </div>
        @endif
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
                <div class="mb-3">
                    <h6 class="text-muted mb-2">Jumlah Denda</h6>
                    <p class="fs-4"><strong>Rp {{ number_format($fine->amount, 0, ',', '.') }}</strong></p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted mb-2">Status Pembayaran</h6>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-{{ $fine->status === 'paid' ? 'success' : 'danger' }}" 
                             role="progressbar" style="width: {{ $fine->status === 'paid' ? '100' : '0' }}%"
                             aria-valuenow="{{ $fine->status === 'paid' ? 100 : 0 }}" 
                             aria-valuemin="0" aria-valuemax="100">
                            {{ $fine->status === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                        </div>
                    </div>
                </div>

                <hr>

                <div class="list-unstyled small">
                    <div class="mb-2">
                        <i class="fas fa-calendar me-2 text-muted"></i>
                        <strong>Dibuat:</strong> {{ $fine->created_at->format('d M Y H:i') }}
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-clock me-2 text-muted"></i>
                        <strong>Diperbarui:</strong> {{ $fine->updated_at->format('d M Y H:i') }}
                    </div>
                    <div>
                        <i class="fas fa-user me-2 text-muted"></i>
                        <strong>Peminjam:</strong> {{ $fine->borrowing->user->name }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
