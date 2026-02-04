@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-6">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-gradient-to-br from-green-600 to-green-700 rounded-lg shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">Login Masuk</h1>
                            <p class="text-sm text-gray-600">Riwayat login pengguna sistem</p>
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('activity-logs.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L9 5.414V18a1 1 0 102 0V5.414l6.293 6.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Login Activities Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-green-600 to-green-700 text-white">
                            <th class="px-6 py-4 text-left text-sm font-semibold">Waktu Login</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Nama Pengguna</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Role</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">IP Address</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Durasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($logs as $log)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-sign-in-alt text-green-500"></i>
                                        <div>
                                            <div class="font-medium">{{ $log->created_at->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $log->created_at->format('H:i:s') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($log->user)
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white text-xs font-bold">
                                                {{ substr($log->user->name, 0, 1) }}
                                            </div>
                                            <span class="font-medium text-gray-900">{{ $log->user->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-500 italic">Pengguna Dihapus</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @if($log->user)
                                        {{ $log->user->email }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($log->user)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            @if($log->user->role == 'admin') bg-red-100 text-red-800
                                            @elseif($log->user->role == 'petugas') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($log->user->role) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 font-mono">
                                    <span class="bg-gray-100 px-2 py-1 rounded">{{ $log->ip_address ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-50 text-blue-700 rounded">
                                        <i class="fas fa-clock"></i>
                                        ~ {{ $log->created_at->diffForHumans() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                                        <p class="text-gray-600">Belum ada riwayat login</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
