@extends('layouts.app')

@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="page-header mb-4">
    <div>
        <h2 class="mb-0">{{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h2>
        <p class="text-muted mb-0">{{ isset($user) ? 'Update data pengguna' : 'Buat akun pengguna baru' }}</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}" method="POST">
                    @csrf
                    @if(isset($user))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user me-2" style="color: var(--primary);"></i>
                            Nama Lengkap
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-2" style="color: var(--primary);"></i>
                            Email
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">
                            <i class="fas fa-crown me-2" style="color: var(--primary);"></i>
                            Role
                        </label>
                        <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="officer" {{ old('role', $user->role ?? '') === 'officer' ? 'selected' : '' }}>Petugas</option>
                            <option value="borrower" {{ old('role', $user->role ?? '') === 'borrower' ? 'selected' : '' }}>Peminjam</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            <i class="fas fa-phone me-2" style="color: var(--primary);"></i>
                            Telepon
                        </label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">
                            <i class="fas fa-map-marker-alt me-2" style="color: var(--primary);"></i>
                            Alamat
                        </label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address', $user->address ?? '') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if(!isset($user))
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2" style="color: var(--primary);"></i>
                                Password
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-lock me-2" style="color: var(--primary);"></i>
                                Konfirmasi Password
                            </label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($user) ? 'Perbarui' : 'Buat Pengguna' }}
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2" style="color: #1abc9c;"></i>
                    Informasi
                </h5>
            </div>
            <div class="card-body">
                <h6 class="mb-3" style="color: var(--primary);">📋 Role Pengguna:</h6>
                <ul class="small">
                    <li class="mb-2">
                        <strong style="color: #e74c3c;">Admin</strong><br>
                        <small class="text-muted">Mengelola semua aspek sistem</small>
                    </li>
                    <li class="mb-2">
                        <strong style="color: #3498db;">Petugas</strong><br>
                        <small class="text-muted">Mengelola peminjaman dan pengembalian</small>
                    </li>
                    <li class="mb-2">
                        <strong style="color: #27ae60;">Peminjam</strong><br>
                        <small class="text-muted">Melakukan peminjaman alat</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
