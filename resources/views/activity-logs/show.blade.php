@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <a href="{{ route('activity-logs.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                </svg>
                Kembali ke Log Aktivitas
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Detail Aktivitas</h1>
        </div>

        <!-- Activity Details Card -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="px-6 py-6 border-b border-gray-200">
                <div class="flex items-center gap-4">
                    <div class="p-4 rounded-lg {{ $log->action == 'login' ? 'bg-green-100' : ($log->action == 'created' ? 'bg-blue-100' : ($log->action == 'updated' ? 'bg-yellow-100' : 'bg-red-100')) }}">
                        <i class="fas fa-lg {{ $log->action == 'login' ? 'fa-sign-in-alt text-green-600' : ($log->action == 'created' ? 'fa-plus text-blue-600' : ($log->action == 'updated' ? 'fa-edit text-yellow-600' : 'fa-trash text-red-600')) }}"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ ucfirst($log->action) }}</h2>
                        <p class="text-gray-600">{{ $log->created_at->format('d F Y H:i:s') }}</p>
                    </div>
                </div>
            </div>

            <!-- Information Grid -->
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- User Info -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pengguna</label>
                            @if($log->user)
                                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold">
                                        {{ substr($log->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $log->user->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $log->user->email }}</p>
                                    </div>
                                </div>
                            @else
                                <p class="text-gray-500 italic">Pengguna telah dihapus dari sistem</p>
                            @endif
                        </div>

                        <!-- Action -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Aksi</label>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <span class="px-4 py-2 rounded-lg text-sm font-semibold
                                    @if($log->action == 'login') bg-green-100 text-green-800
                                    @elseif($log->action == 'created') bg-blue-100 text-blue-800
                                    @elseif($log->action == 'updated') bg-yellow-100 text-yellow-800
                                    @elseif($log->action == 'deleted') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($log->action) }}
                                </span>
                            </div>
                        </div>

                        <!-- Model Type -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Data</label>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-gray-900 font-mono">{{ $log->model_type }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Model ID -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">ID Data</label>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-gray-900 font-mono">#{{ $log->model_id }}</p>
                            </div>
                        </div>

                        <!-- IP Address -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat IP</label>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-gray-900 font-mono">{{ $log->ip_address ?? 'Tidak tercatat' }}</p>
                            </div>
                        </div>

                        <!-- Timestamp -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu</label>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-gray-900">{{ $log->created_at->format('d F Y H:i:s') }}</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ $log->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Changes Data -->
                @if($log->changes)
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Perubahan Data</h3>
                        <div class="bg-gray-50 rounded-lg p-4 overflow-auto">
                            <pre class="text-sm text-gray-900 font-mono">{{ json_encode($log->changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
