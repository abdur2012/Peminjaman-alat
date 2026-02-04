@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-10">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-6">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">Laporan Rekap</h1>
                            <p class="text-sm text-gray-600">{{ now()->format('d F Y') }}</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mt-3">Dashboard lengkap sistem peminjaman barang dengan analisis real-time</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <a href="{{ route('report.export') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-lg font-medium hover:shadow-lg hover:scale-105 transition-all duration-200">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Excel
                    </a>
                    <button onclick="window.print()" class="inline-flex items-center justify-center px-6 py-3 bg-white border-2 border-blue-500 text-blue-600 rounded-lg font-medium hover:bg-blue-50 transition-all duration-200">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                        </svg>
                        Cetak
                    </button>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Total Items -->
            <div class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-blue-100 to-blue-50 text-blue-600 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 4H3z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm font-medium">Total Barang</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalItems }}</p>
                    <div class="mt-4 h-1 bg-gradient-to-r from-blue-200 to-transparent rounded-full"></div>
                </div>
            </div>

            <!-- Total Borrowings -->
            <div class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-emerald-100 to-emerald-50 text-emerald-600 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm font-medium">Total Peminjaman</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBorrowings }}</p>
                    <div class="mt-4 h-1 bg-gradient-to-r from-emerald-200 to-transparent rounded-full"></div>
                </div>
            </div>

            <!-- Total Fines -->
            <div class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-red-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-red-100 to-red-50 text-red-600 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm font-medium">Total Denda</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalFines }}</p>
                    <div class="mt-4 h-1 bg-gradient-to-r from-red-200 to-transparent rounded-full"></div>
                </div>
            </div>

            <!-- Total Users -->
            <div class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-purple-100 to-purple-50 text-purple-600 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 11a6 6 0 01-6-6 3 3 0 016 0 3 3 0 01-6 0 6 6 0 0112 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm font-medium">Total Pengguna</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers }}</p>
                    <div class="mt-4 h-1 bg-gradient-to-r from-purple-200 to-transparent rounded-full"></div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            <!-- Borrowing Stats -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                <div class="px-6 py-5 bg-gradient-to-r from-blue-600 to-blue-700">
                    <div class="flex items-center">
                        <div class="p-2 bg-white bg-opacity-20 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4z"></path>
                            </svg>
                        </div>
                        <h2 class="text-lg font-bold text-white">Statistik Peminjaman</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">
                            <span class="text-gray-700 font-medium">Sedang Dipinjam</span>
                            <span class="px-4 py-2 bg-blue-500 text-white rounded-lg font-bold text-lg">{{ $activeBorrowings }}</span>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-emerald-50 rounded-xl hover:bg-emerald-100 transition-colors">
                            <span class="text-gray-700 font-medium">Sudah Dikembalikan</span>
                            <span class="px-4 py-2 bg-emerald-500 text-white rounded-lg font-bold text-lg">{{ $returnedBorrowings }}</span>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-red-50 rounded-xl hover:bg-red-100 transition-colors">
                            <span class="text-gray-700 font-medium">Terlambat</span>
                            <span class="px-4 py-2 bg-red-500 text-white rounded-lg font-bold text-lg">{{ $overdueBorrowings }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fines Stats -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                <div class="px-6 py-5 bg-gradient-to-r from-orange-600 to-red-600">
                    <div class="flex items-center">
                        <div class="p-2 bg-white bg-opacity-20 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h2 class="text-lg font-bold text-white">Statistik Denda</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition-colors">
                            <span class="text-gray-700 font-medium">Total Denda</span>
                            <span class="text-xl font-bold text-orange-600">Rp {{ number_format($totalFinesAmount ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-emerald-50 rounded-xl hover:bg-emerald-100 transition-colors">
                            <span class="text-gray-700 font-medium">Terbayar</span>
                            <span class="text-lg font-bold text-emerald-600">Rp {{ number_format($paidFines ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-red-50 rounded-xl hover:bg-red-100 transition-colors">
                            <span class="text-gray-700 font-medium">Belum Terbayar</span>
                            <span class="text-lg font-bold text-red-600">Rp {{ number_format($unpaidFines ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Options -->
        <div class="mb-10">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-1 h-6 bg-gradient-to-b from-blue-600 to-blue-400 rounded mr-3"></span>
                Download Laporan
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <a href="{{ route('report.export') }}" class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-600 to-purple-700 opacity-0 group-hover:opacity-5 transition-opacity"></div>
                    <div class="relative p-6 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="p-4 bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0113 2.586V4h2.586A2 2 0 0118 6v12a2 2 0 01-2 2H4a2 2 0 01-2-2V4z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">Export Lengkap</h3>
                        <p class="text-sm text-gray-600">Semua data (6 sheet)</p>
                    </div>
                </a>

                <a href="{{ route('report.export-borrowings') }}" class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-700 opacity-0 group-hover:opacity-5 transition-opacity"></div>
                    <div class="relative p-6 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="p-4 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0113 2.586V4h2.586A2 2 0 0118 6v12a2 2 0 01-2 2H4a2 2 0 01-2-2V4z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">Peminjaman</h3>
                        <p class="text-sm text-gray-600">Data peminjaman</p>
                    </div>
                </a>

                <a href="{{ route('report.export-fines') }}" class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-600 to-red-700 opacity-0 group-hover:opacity-5 transition-opacity"></div>
                    <div class="relative p-6 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="p-4 bg-gradient-to-br from-red-100 to-red-50 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0113 2.586V4h2.586A2 2 0 0118 6v12a2 2 0 01-2 2H4a2 2 0 01-2-2V4z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">Denda</h3>
                        <p class="text-sm text-gray-600">Data denda</p>
                    </div>
                </a>

                <a href="{{ route('report.export-items') }}" class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-600 to-emerald-700 opacity-0 group-hover:opacity-5 transition-opacity"></div>
                    <div class="relative p-6 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="p-4 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0113 2.586V4h2.586A2 2 0 0118 6v12a2 2 0 01-2 2H4a2 2 0 01-2-2V4z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">Stok Barang</h3>
                        <p class="text-sm text-gray-600">Data barang</p>
                    </div>
                </a>

                <a href="{{ route('report.export') }}" class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-600 to-purple-700 opacity-0 group-hover:opacity-5 transition-opacity"></div>
                    <div class="relative p-6 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="p-4 bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0113 2.586V4h2.586A2 2 0 0118 6v12a2 2 0 01-2 2H4a2 2 0 01-2-2V4z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">Semua Laporan</h3>
                        <p class="text-sm text-gray-600">Lengkap 6 sheet</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Top Items & Top Borrowers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Top Items -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="px-6 py-5 bg-gradient-to-r from-green-500 to-emerald-600">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H5.75A2.25 2.25 0 003.5 3.75v12.5A2.25 2.25 0 005.75 18.5h8.5a2.25 2.25 0 002.25-2.25V6.5m-8-5v5m0 0H8m2.5 0H8"></path>
                    </svg>
                    Top 10 Barang Sering Dipinjam
                </h2>
            </div>
            <div class="overflow-x-auto">
                <div class="divide-y divide-gray-100">
                    @forelse($topBorrowedItems as $index => $item)
                        <div class="px-6 py-4 hover:bg-green-50 transition-colors flex items-center justify-between group">
                            <div class="flex items-center gap-4 flex-1">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-green-100 text-green-700 font-bold text-sm">
                                    {{ $index + 1 }}
                                </div>
                                <span class="text-gray-900 font-medium group-hover:text-green-700 transition-colors">{{ $item->name }}</span>
                            </div>
                            <span class="px-3 py-1 bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 rounded-full text-sm font-semibold">
                                {{ $item->borrowings_count }}x
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 8h2.854a1 1 0 010 2h-2.669l1.125 5.977A1 1 0 0115.896 17H12.5a1 1 0 01-.967-1.276l1.125-5.977H9a1 1 0 010-2h2.854l.879-5.256A1 1 0 0112 2z"></path>
                            </svg>
                            Belum ada data
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Borrowers -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="px-6 py-5 bg-gradient-to-r from-purple-500 to-indigo-600">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 16a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Top 10 Peminjam
                </h2>
            </div>
            <div class="overflow-x-auto">
                <div class="divide-y divide-gray-100">
                    @forelse($topBorrowers as $index => $user)
                        <div class="px-6 py-4 hover:bg-purple-50 transition-colors flex items-center justify-between group">
                            <div class="flex items-center gap-4 flex-1">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-purple-100 text-purple-700 font-bold text-sm">
                                    {{ $index + 1 }}
                                </div>
                                <span class="text-gray-900 font-medium group-hover:text-purple-700 transition-colors">{{ $user->name }}</span>
                            </div>
                            <span class="px-3 py-1 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full text-sm font-semibold">
                                {{ $user->borrowings_count }}x
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                            </svg>
                            Belum ada data
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Borrowings -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="px-6 py-5 bg-gradient-to-r from-blue-500 to-cyan-600">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.669 0-3.218.51-4.5 1.385A7.968 7.968 0 009 4.804z"></path>
                    </svg>
                    Peminjaman Terbaru
                </h2>
            </div>
            <div class="overflow-x-auto">
                <div class="divide-y divide-gray-100">
                    @forelse($recentBorrowings as $borrowing)
                        <div class="px-6 py-4 hover:bg-blue-50 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-gray-900 font-medium text-sm">{{ $borrowing->user->name }}</span>
                                <span class="px-2 py-1 text-xs rounded-full font-semibold
                                    @if($borrowing->status === 'borrowed') bg-blue-100 text-blue-800
                                    @elseif($borrowing->status === 'returned') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($borrowing->status) }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-600">{{ $borrowing->item->name }}</p>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.669 0-3.218.51-4.5 1.385A7.968 7.968 0 009 4.804z"></path>
                            </svg>
                            Belum ada data
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Fines -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="px-6 py-5 bg-gradient-to-r from-red-500 to-orange-600">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"></path>
                    </svg>
                    Denda Terbaru
                </h2>
            </div>
            <div class="overflow-x-auto">
                <div class="divide-y divide-gray-100">
                    @forelse($recentFines as $fine)
                        <div class="px-6 py-4 hover:bg-red-50 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-gray-900 font-medium text-sm">{{ $fine->borrowing->user->name }}</span>
                                <span class="px-2 py-1 text-xs rounded-full font-semibold
                                    @if($fine->status === 'paid') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($fine->status) }}
                                </span>
                            </div>
                            <p class="text-sm font-semibold text-red-600">Rp {{ number_format($fine->amount, 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"></path>
                            </svg>
                            Belum ada data
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .flex.justify-between.items-center:first-child {
            display: none;
        }
        button, a[href*="export"] {
            display: none !important;
        }
    }
</style>
@endsection
