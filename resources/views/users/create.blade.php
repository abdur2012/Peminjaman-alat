@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-plus-circle me-2" style="color: var(--primary);"></i>Tambah Pengguna Baru</h2>
            <p class="text-muted mb-0">Buat akun pengguna baru di sistem</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-plus me-2"></i>Form Tambah Pengguna
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user me-2" style="color: var(--primary);"></i>
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-2" style="color: var(--primary);"></i>
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">
                            <i class="fas fa-crown me-2" style="color: var(--primary);"></i>
                            Role <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('role') is-invalid @enderror" 
                                id="role" name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                <i class="fas fa-shield-alt"></i> Admin
                            </option>
                            <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>
                                <i class="fas fa-user-tie"></i> Petugas
                            </option>
                            <option value="peminjam" {{ old('role') === 'peminjam' ? 'selected' : '' }}>
                                <i class="fas fa-users"></i> Peminjam
                            </option>
                        </select>
                        @error('role')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted d-block mt-2">
                            <strong>Admin:</strong> Akses penuh ke semua fitur<br>
                            <strong>Petugas:</strong> Mengelola peminjaman dan denda<br>
                            <strong>Peminjam:</strong> Membuat permintaan peminjaman
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            <i class="fas fa-phone me-2" style="color: var(--primary);"></i>
                            Telepon
                        </label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone') }}" placeholder="Nomor telepon (opsional)">
                        @error('phone')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">
                            <i class="fas fa-map-marker-alt me-2" style="color: var(--primary);"></i>
                            Alamat
                        </label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="3" 
                                  placeholder="Alamat lengkap (opsional)">{{ old('address') }}</textarea>
                        @error('address')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2" style="color: var(--primary);"></i>
                            Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Minimal 8 karakter" required>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted d-block mt-2">Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol untuk keamanan lebih baik</small>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-lock me-2" style="color: var(--primary);"></i>
                            Konfirmasi Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                               id="password_confirmation" name="password_confirmation" 
                               placeholder="Ulangi password" required>
                        @error('password_confirmation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Pengguna Baru
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tips -->
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-lightbulb me-2"></i>Tips Pembuatan Pengguna
                </h5>
            </div>
            <div class="card-body">
                <h6 class="mb-3">Panduan:</h6>
                <div class="mb-3">
                    <strong class="text-info">Email</strong>
                    <p class="small mb-2">Email harus unik dan belum terdaftar di sistem. Email digunakan untuk login.</p>
                </div>
                <div class="mb-3">
                    <strong class="text-info">Role</strong>
                    <ul class="small mb-0 ps-3">
                        <li><strong>Admin:</strong> Akses penuh, bisa mengelola semua data</li>
                        <li><strong>Petugas:</strong> Bisa menyetujui dan mengelola peminjaman</li>
                        <li><strong>Peminjam:</strong> Hanya bisa membuat permintaan peminjaman</li>
                    </ul>
                </div>
                <div class="mb-3">
                    <strong class="text-info">Password</strong>
                    <p class="small mb-2">Minimal 8 karakter. Rekomendasikan kepada pengguna untuk mengubah password setelah login pertama.</p>
                </div>
                <div class="alert alert-info small mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Pastikan semua data yang diinputkan benar sebelum menyimpan.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
