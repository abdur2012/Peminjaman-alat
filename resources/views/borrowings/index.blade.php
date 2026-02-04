@extends('layouts.app')

@section('title', '📋 Daftar Peminjaman')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Daftar Peminjaman</h2>
            <p class="text-muted mb-0">Kelola semua data peminjaman alat</p>
        </div>
        @if(auth()->user()->isBorrower())
            <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Ajukan Peminjaman
            </a>
        @endif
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
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stat-value">{{ $borrowings->count() }}</div>
            <div class="stat-label">Total</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-card-icon">
                <i class="fas fa-hourglass-start"></i>
            </div>
            <div class="stat-value">{{ $borrowings->where('status', 'pending')->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card info">
            <div class="stat-card-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <div class="stat-value">{{ $borrowings->where('status', 'borrowed')->count() }}</div>
            <div class="stat-label">Dipinjam</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $borrowings->where('status', 'returned')->count() }}</div>
            <div class="stat-label">Dikembalikan</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#all">
                    <i class="fas fa-list me-2"></i>Semua
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#pending">
                    <i class="fas fa-hourglass-start me-2"></i>Pending
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#borrowed">
                    <i class="fas fa-box-open me-2"></i>Sedang Dipinjam
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#returned">
                    <i class="fas fa-check-circle me-2"></i>Dikembalikan
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <div id="all" class="tab-pane fade show active">
                @include('borrowings._table', ['borrowings' => $borrowings->filter(fn($b) => true)])
            </div>
            <div id="pending" class="tab-pane fade">
                @include('borrowings._table', ['borrowings' => $borrowings->filter(fn($b) => $b->status === 'pending')])
            </div>
            <div id="borrowed" class="tab-pane fade">
                @include('borrowings._table', ['borrowings' => $borrowings->filter(fn($b) => $b->status === 'borrowed')])
            </div>
            <div id="returned" class="tab-pane fade">
                @include('borrowings._table', ['borrowings' => $borrowings->filter(fn($b) => $b->status === 'returned')])
            </div>
        </div>

        <div class="mt-4">
            {{ $borrowings->links() }}
        </div>
    </div>
</div>
@endsection
