@extends('layouts.app')

@section('title', '💰 Kelola Denda')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Kelola Denda</h2>
            <p class="text-muted mb-0">Daftar semua denda dalam sistem</p>
        </div>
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
        <div class="stat-card danger">
            <div class="stat-card-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="stat-value">{{ $totalFines }}</div>
            <div class="stat-label">Total Denda</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-card-icon">
                <i class="fas fa-hourglass-end"></i>
            </div>
            <div class="stat-value">{{ $unpaidCount }}</div>
            <div class="stat-label">Belum Dibayar</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $paidCount }}</div>
            <div class="stat-label">Sudah Dibayar</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card info">
            <div class="stat-card-icon">
                <i class="fas fa-money-bill"></i>
            </div>
            <div class="stat-value">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
            <div class="stat-label">Total Nilai</div>
        </div>
    </div>
</div>

{{-- Tabs untuk filter --}}
<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
            Semua ({{ $fines->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="unpaid-tab" data-bs-toggle="tab" data-bs-target="#unpaid" type="button" role="tab">
            Belum Dibayar ({{ $unpaidCount }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="paid-tab" data-bs-toggle="tab" data-bs-target="#paid" type="button" role="tab">
            Sudah Dibayar ({{ $paidCount }})
        </button>
    </li>
</ul>

<div class="tab-content">
    {{-- Tab Semua --}}
    <div class="tab-pane fade show active" id="all" role="tabpanel">
        <div class="card">
            <div class="card-body">
                @if($fines->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Nominal</th>
                                    <th>Tanggal Denda</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fines as $fine)
                                    <tr>
                                        <td>
                                            <strong>{{ $fine->borrowing->user->name }}</strong>
                                        </td>
                                        <td>
                                            <i class="fas fa-toolbox me-1" style="color: var(--primary);"></i>
                                            {{ $fine->borrowing->item->name }}
                                        </td>
                                        <td>
                                            <strong class="badge badge-danger" style="padding: 8px 12px; font-size: 0.9rem;">
                                                {{ $fine->getFormattedAmount() }}
                                            </strong>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $fine->fine_date->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            @if($fine->status === 'unpaid')
                                                <span class="badge badge-warning">Belum Dibayar</span>
                                            @else
                                                <span class="badge badge-success">Sudah Dibayar</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('fines.show', $fine) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($fine->status === 'unpaid')
                                                <form action="{{ route('fines.pay', $fine) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Bayar denda?')" title="Bayar">
                                                        <i class="fas fa-money-bill-wave"></i>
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
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-2" style="opacity: 0.7;"></i>
                        <p class="text-muted">Tidak ada denda</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Tab Belum Dibayar --}}
    <div class="tab-pane fade" id="unpaid" role="tabpanel">
        <div class="card">
            <div class="card-body">
                @php $unpaidFines = $fines->where('status', 'unpaid'); @endphp
                @if($unpaidFines->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Nominal</th>
                                    <th>Tanggal Denda</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unpaidFines as $fine)
                                    <tr>
                                        <td><strong>{{ $fine->borrowing->user->name }}</strong></td>
                                        <td>{{ $fine->borrowing->item->name }}</td>
                                        <td>
                                            <strong class="badge badge-danger" style="padding: 8px 12px; font-size: 0.9rem;">
                                                {{ $fine->getFormattedAmount() }}
                                            </strong>
                                        </td>
                                        <td><small class="text-muted">{{ $fine->fine_date->format('d/m/Y') }}</small></td>
                                        <td>
                                            <a href="{{ route('fines.show', $fine) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('fines.pay', $fine) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Bayar denda?')">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </button>
                                            </form>
                                        </td>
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

    {{-- Tab Sudah Dibayar --}}
    <div class="tab-pane fade" id="paid" role="tabpanel">
        <div class="card">
            <div class="card-body">
                @php $paidFines = $fines->where('status', 'paid'); @endphp
                @if($paidFines->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Nominal</th>
                                    <th>Tanggal Denda</th>
                                    <th>Tanggal Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paidFines as $fine)
                                    <tr>
                                        <td><strong>{{ $fine->borrowing->user->name }}</strong></td>
                                        <td>{{ $fine->borrowing->item->name }}</td>
                                        <td>
                                            <strong class="badge badge-success" style="padding: 8px 12px; font-size: 0.9rem;">
                                                {{ $fine->getFormattedAmount() }}
                                            </strong>
                                        </td>
                                        <td><small class="text-muted">{{ $fine->fine_date->format('d/m/Y') }}</small></td>
                                        <td><small class="text-muted">{{ $fine->paid_date?->format('d/m/Y') ?? '-' }}</small></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-2" style="opacity: 0.7;"></i>
                        <p class="text-muted">Tidak ada denda yang sudah dibayar</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
