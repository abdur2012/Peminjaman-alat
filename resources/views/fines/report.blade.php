@extends('layouts.app')

@section('title', '📊 Laporan Denda')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-file-alt me-2" style="color: var(--primary);"></i>Laporan Denda</h2>
            <p class="text-muted mb-0">Ringkasan semua denda sistem</p>
        </div>
        <a href="{{ route('fines.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-value">{{ $unpaidFines->count() }}</div>
            <div class="stat-label">Denda Belum Dibayar</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $paidFines->count() }}</div>
            <div class="stat-label">Denda Sudah Dibayar</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-card-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-value">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
            <div class="stat-label">Total Belum Dibayar</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card info">
            <div class="stat-card-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stat-value">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
            <div class="stat-label">Total Sudah Dibayar</div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Denda Belum Dibayar -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Denda Belum Dibayar
                </h5>
            </div>
            <div class="card-body">
                @if($unpaidFines->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unpaidFines as $fine)
                                    <tr>
                                        <td>
                                            <strong>{{ $fine->borrowing->user->name }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $fine->borrowing->item->name }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger">
                                                Rp {{ number_format($fine->amount, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $fine->fine_date->format('d/m/Y') }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="text-end">
                        <strong>Total: </strong>
                        <span class="fs-5">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</span>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-check-circle fa-3x mb-2" style="opacity: 0.5;"></i>
                        <p>Semua denda sudah dibayarkan!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Denda Sudah Dibayar -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-check-circle me-2"></i>Denda Sudah Dibayar
                </h5>
            </div>
            <div class="card-body">
                @if($paidFines->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paidFines as $fine)
                                    <tr>
                                        <td>
                                            <strong>{{ $fine->borrowing->user->name }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $fine->borrowing->item->name }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                Rp {{ number_format($fine->amount, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $fine->fine_date->format('d/m/Y') }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="text-end">
                        <strong>Total: </strong>
                        <span class="fs-5">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-2" style="opacity: 0.5;"></i>
                        <p>Belum ada denda yang dibayarkan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Summary -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="fas fa-info-circle me-2"></i>Ringkasan Laporan
                </h5>
                <div class="row">
                    <div class="col-md-4">
                        <p class="mb-1"><strong>Total Denda:</strong></p>
                        <p class="fs-5">{{ $unpaidFines->count() + $paidFines->count() }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1"><strong>Total Semua Denda:</strong></p>
                        <p class="fs-5">Rp {{ number_format($totalUnpaid + $totalPaid, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1"><strong>Persentase Pembayaran:</strong></p>
                        <p class="fs-5">
                            @if(($unpaidFines->count() + $paidFines->count()) > 0)
                                {{ round(($paidFines->count() / ($unpaidFines->count() + $paidFines->count())) * 100) }}%
                            @else
                                0%
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
