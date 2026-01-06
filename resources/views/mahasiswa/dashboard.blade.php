@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Mahasiswa</h1>
                <p class="text-gray-600">Selamat datang, {{ $user->name }}</p>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Status Pengajuan Proposal -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 {{ $latestProposal ? ($latestProposal->status == 'diterima' ? 'border-green-500' : ($latestProposal->status == 'ditolak' ? 'border-red-500' : ($latestProposal->status == 'selesai' ? 'border-blue-500' : 'border-yellow-500'))) : 'border-gray-300' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Sidang Proposal</p>
                            <p class="text-2xl font-bold {{ $latestProposal ? ($latestProposal->status == 'diterima' ? 'text-green-600' : ($latestProposal->status == 'ditolak' ? 'text-red-600' : ($latestProposal->status == 'selesai' ? 'text-blue-600' : 'text-yellow-600'))) : 'text-gray-400' }}">
                                @if ($latestProposal)
                                    {{ $latestProposal->status_text }}
                                @else
                                    Belum
                                @endif
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $latestProposal ? ($latestProposal->status == 'diterima' ? 'bg-green-100' : ($latestProposal->status == 'ditolak' ? 'bg-red-100' : ($latestProposal->status == 'selesai' ? 'bg-blue-100' : 'bg-yellow-100'))) : 'bg-gray-100' }}">
                            <i data-lucide="file-text" class="w-6 h-6 {{ $latestProposal ? ($latestProposal->status == 'diterima' ? 'text-green-600' : ($latestProposal->status == 'ditolak' ? 'text-red-600' : ($latestProposal->status == 'selesai' ? 'text-blue-600' : 'text-yellow-600'))) : 'text-gray-400' }}"></i>
                        </div>
                    </div>
                    @if ($latestProposal)
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <p class="text-xs text-gray-500">
                                <i data-lucide="calendar" class="w-3 h-3 inline mr-1"></i>
                                {{ $latestProposal->created_at->format('d M Y') }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Status Pengajuan Hasil -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 {{ $latestHasil ? ($latestHasil->status == 'diterima' ? 'border-green-500' : ($latestHasil->status == 'ditolak' ? 'border-red-500' : ($latestHasil->status == 'selesai' ? 'border-blue-500' : 'border-yellow-500'))) : 'border-gray-300' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Sidang Hasil</p>
                            <p class="text-2xl font-bold {{ $latestHasil ? ($latestHasil->status == 'diterima' ? 'text-green-600' : ($latestHasil->status == 'ditolak' ? 'text-red-600' : ($latestHasil->status == 'selesai' ? 'text-blue-600' : 'text-yellow-600'))) : 'text-gray-400' }}">
                                @if ($latestHasil)
                                    {{ $latestHasil->status_text }}
                                @else
                                    Belum
                                @endif
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $latestHasil ? ($latestHasil->status == 'diterima' ? 'bg-green-100' : ($latestHasil->status == 'ditolak' ? 'bg-red-100' : ($latestHasil->status == 'selesai' ? 'bg-blue-100' : 'bg-yellow-100'))) : 'bg-gray-100' }}">
                            <i data-lucide="clipboard-check" class="w-6 h-6 {{ $latestHasil ? ($latestHasil->status == 'diterima' ? 'text-green-600' : ($latestHasil->status == 'ditolak' ? 'text-red-600' : ($latestHasil->status == 'selesai' ? 'text-blue-600' : 'text-yellow-600'))) : 'text-gray-400' }}"></i>
                        </div>
                    </div>
                    @if ($latestHasil)
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <p class="text-xs text-gray-500">
                                <i data-lucide="calendar" class="w-3 h-3 inline mr-1"></i>
                                {{ $latestHasil->created_at->format('d M Y') }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- NIM Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">NIM</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $user->nim }}</p>
                        </div>
                    </div>
                </div>

                <!-- Laboratorium Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Laboratorium</p>
                            <p class="text-2xl font-bold text-purple-600">
                                @if ($latestProposal || $latestHasil)
                                    {{ $latestHasil?->lab ?? ($latestProposal?->lab ?? '-') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i data-lucide="building" class="w-6 h-6 text-purple-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ SECTION PENGAJUAN YANG SUDAH DI-PLOTTING/DI-ACC ============ -->
            @if(($latestProposal && $latestProposal->isPlotted()) || ($latestHasil && $latestHasil->isPlotted()))
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">📅 Jadwal Sidang Anda</h2>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Card Sidang Proposal yang sudah di-plotting -->
                        @if($latestProposal && $latestProposal->isPlotted())
                            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-green-200 hover:border-green-300 transition-all duration-300">
                                <!-- Header Card -->
                                <div class="bg-gradient-to-r from-green-600 to-emerald-600 p-5 text-white">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                                                <i data-lucide="calendar-check" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-lg">Sidang Proposal</h3>
                                                <p class="text-green-100 text-sm">Status: {{ $latestProposal->status_text }}</p>
                                            </div>
                                        </div>
                                        <span class="px-3 py-1 bg-white text-green-700 text-xs font-bold rounded-full">
                                            TERJADWAL
                                        </span>
                                    </div>
                                </div>

                                <!-- Body Card -->
                                <div class="p-6">
                                    <!-- Judul -->
                                    <div class="mb-5">
                                        <p class="text-sm font-medium text-gray-600 mb-2">Judul Tugas Akhir:</p>
                                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg p-3">
                                            <p class="text-gray-800 font-medium italic leading-relaxed">"{{ $latestProposal->judul_ta }}"</p>
                                        </div>
                                    </div>

                                    <!-- Detail Jadwal -->
                                    <div class="space-y-4 mb-5">
                                        <!-- Tanggal & Waktu -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-3">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                        <i data-lucide="calendar" class="w-4 h-4 text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-gray-600">Tanggal</p>
                                                        <p class="font-bold text-gray-800">
                                                            {{ \Carbon\Carbon::parse($latestProposal->tanggal_ujian)->format('d F Y') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="bg-green-50 border border-green-200 rounded-xl p-3">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                                        <i data-lucide="clock" class="w-4 h-4 text-green-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-gray-600">Waktu</p>
                                                        <p class="font-bold text-gray-800">
                                                            {{ \Carbon\Carbon::parse($latestProposal->waktu)->format('H:i') }} WIB
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Ruangan -->
                                        <div class="bg-purple-50 border border-purple-200 rounded-xl p-3">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i data-lucide="map-pin" class="w-4 h-4 text-purple-600"></i>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-gray-600">Ruangan</p>
                                                    <p class="font-bold text-gray-800">{{ $latestProposal->ruangan }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dosen Penguji -->
                                    <div class="mb-5">
                                        <p class="text-sm font-medium text-gray-600 mb-3">Dosen Penguji:</p>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-3">
                                                <p class="text-xs text-gray-600 mb-1">Penguji 1</p>
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                                        <i data-lucide="user" class="w-4 h-4 text-blue-600"></i>
                                                    </div>
                                                    <p class="font-semibold text-gray-800">
                                                        {{ $latestProposal->dosenPenguji1?->nama ?? 'Belum ditentukan' }}
                                                    </p>
                                                </div>
                                                @if($latestProposal->approval_dosen_1)
                                                    <div class="mt-2">
                                                        <span class="px-2 py-1 text-xs rounded-full {{ $latestProposal->getApprovalBadgeClass($latestProposal->approval_dosen_1) }}">
                                                            {{ ucfirst($latestProposal->approval_dosen_1) }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-200 rounded-xl p-3">
                                                <p class="text-xs text-gray-600 mb-1">Penguji 2</p>
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-2">
                                                        <i data-lucide="user" class="w-4 h-4 text-indigo-600"></i>
                                                    </div>
                                                    <p class="font-semibold text-gray-800">
                                                        {{ $latestProposal->dosenPenguji2?->nama ?? 'Belum ditentukan' }}
                                                    </p>
                                                </div>
                                                @if($latestProposal->approval_dosen_2)
                                                    <div class="mt-2">
                                                        <span class="px-2 py-1 text-xs rounded-full {{ $latestProposal->getApprovalBadgeClass($latestProposal->approval_dosen_2) }}">
                                                            {{ ucfirst($latestProposal->approval_dosen_2) }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Informasi Tambahan -->
                                    <div class="border-t border-gray-200 pt-4">
                                        <div class="flex justify-between items-center text-sm text-gray-600">
                                            <div class="flex items-center">
                                                <i data-lucide="info" class="w-4 h-4 mr-2"></i>
                                                <span>Pengajuan: {{ $latestProposal->created_at->format('d/m/Y') }}</span>
                                            </div>
                                            <a href="{{ route('mahasiswa.pengajuan.show', $latestProposal->id) }}"
                                                class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                                Lihat detail lengkap
                                                <i data-lucide="external-link" class="w-4 h-4 ml-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Card Sidang Hasil yang sudah di-plotting -->
                        @if($latestHasil && $latestHasil->isPlotted())
                            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-blue-200 hover:border-blue-300 transition-all duration-300">
                                <!-- Header Card -->
                                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 p-5 text-white">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                                                <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-lg">Sidang Hasil</h3>
                                                <p class="text-blue-100 text-sm">Status: {{ $latestHasil->status_text }}</p>
                                            </div>
                                        </div>
                                        <span class="px-3 py-1 bg-white text-blue-700 text-xs font-bold rounded-full">
                                            TERJADWAL
                                        </span>
                                    </div>
                                </div>

                                <!-- Body Card -->
                                <div class="p-6">
                                    <!-- Judul -->
                                    <div class="mb-5">
                                        <p class="text-sm font-medium text-gray-600 mb-2">Judul Tugas Akhir:</p>
                                        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 border border-blue-200 rounded-lg p-3">
                                            <p class="text-gray-800 font-medium italic leading-relaxed">"{{ $latestHasil->judul_ta }}"</p>
                                        </div>
                                    </div>

                                    <!-- Detail Jadwal -->
                                    <div class="space-y-4 mb-5">
                                        <!-- Tanggal & Waktu -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-3">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                        <i data-lucide="calendar" class="w-4 h-4 text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-gray-600">Tanggal</p>
                                                        <p class="font-bold text-gray-800">
                                                            {{ \Carbon\Carbon::parse($latestHasil->tanggal_ujian)->format('d F Y') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="bg-cyan-50 border border-cyan-200 rounded-xl p-3">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-cyan-100 rounded-lg flex items-center justify-center mr-3">
                                                        <i data-lucide="clock" class="w-4 h-4 text-cyan-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-gray-600">Waktu</p>
                                                        <p class="font-bold text-gray-800">
                                                            {{ \Carbon\Carbon::parse($latestHasil->waktu)->format('H:i') }} WIB
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Ruangan -->
                                        <div class="bg-purple-50 border border-purple-200 rounded-xl p-3">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i data-lucide="map-pin" class="w-4 h-4 text-purple-600"></i>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-gray-600">Ruangan</p>
                                                    <p class="font-bold text-gray-800">{{ $latestHasil->ruangan }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dosen Penguji -->
                                    <div class="mb-5">
                                        <p class="text-sm font-medium text-gray-600 mb-3">Dosen Penguji:</p>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-3">
                                                <p class="text-xs text-gray-600 mb-1">Penguji 1</p>
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                                        <i data-lucide="user" class="w-4 h-4 text-blue-600"></i>
                                                    </div>
                                                    <p class="font-semibold text-gray-800">
                                                        {{ $latestHasil->dosenPenguji1?->nama ?? 'Belum ditentukan' }}
                                                    </p>
                                                </div>
                                                @if($latestHasil->approval_dosen_1)
                                                    <div class="mt-2">
                                                        <span class="px-2 py-1 text-xs rounded-full {{ $latestHasil->getApprovalBadgeClass($latestHasil->approval_dosen_1) }}">
                                                            {{ ucfirst($latestHasil->approval_dosen_1) }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-200 rounded-xl p-3">
                                                <p class="text-xs text-gray-600 mb-1">Penguji 2</p>
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-2">
                                                        <i data-lucide="user" class="w-4 h-4 text-indigo-600"></i>
                                                    </div>
                                                    <p class="font-semibold text-gray-800">
                                                        {{ $latestHasil->dosenPenguji2?->nama ?? 'Belum ditentukan' }}
                                                    </p>
                                                </div>
                                                @if($latestHasil->approval_dosen_2)
                                                    <div class="mt-2">
                                                        <span class="px-2 py-1 text-xs rounded-full {{ $latestHasil->getApprovalBadgeClass($latestHasil->approval_dosen_2) }}">
                                                            {{ ucfirst($latestHasil->approval_dosen_2) }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Informasi Tambahan -->
                                    <div class="border-t border-gray-200 pt-4">
                                        <div class="flex justify-between items-center text-sm text-gray-600">
                                            <div class="flex items-center">
                                                <i data-lucide="info" class="w-4 h-4 mr-2"></i>
                                                <span>Pengajuan: {{ $latestHasil->created_at->format('d/m/Y') }}</span>
                                            </div>
                                            <a href="{{ route('mahasiswa.pengajuan.show', $latestHasil->id) }}"
                                                class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                                Lihat detail lengkap
                                                <i data-lucide="external-link" class="w-4 h-4 ml-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- ============ SECTION PENGAJUAN YANG BELUM DI-PLOTTING ============ -->
            @if(($latestProposal && !$latestProposal->isPlotted()) || ($latestHasil && !$latestHasil->isPlotted()))
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">⏳ Pengajuan Menunggu Proses</h2>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Card Proposal yang belum di-plotting -->
                        @if($latestProposal && !$latestProposal->isPlotted())
                            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-yellow-200">
                                <div class="bg-gradient-to-r from-yellow-500 to-amber-500 p-5 text-white">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                                            <i data-lucide="clock" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-lg">Sidang Proposal</h3>
                                            <p class="text-yellow-100 text-sm">Menunggu proses admin</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-6">
                                    <div class="mb-4">
                                        <p class="text-sm font-medium text-gray-600 mb-2">Judul:</p>
                                        <p class="text-gray-800 font-medium italic">"{{ $latestProposal->judul_ta }}"</p>
                                    </div>

                                    <div class="space-y-3 mb-4">
                                        <div class="flex items-center text-gray-600">
                                            <i data-lucide="calendar" class="w-4 h-4 mr-2 text-yellow-500"></i>
                                            <span class="text-sm">Diajukan: {{ $latestProposal->created_at->format('d F Y') }}</span>
                                        </div>
                                        
                                        <div class="flex items-center text-gray-600">
                                            <i data-lucide="info" class="w-4 h-4 mr-2 text-yellow-500"></i>
                                            <span class="text-sm">Status: {{ $latestProposal->status_text }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                            <p class="text-sm text-yellow-800">
                                                <i data-lucide="alert-circle" class="w-4 h-4 inline mr-1"></i>
                                                Pengajuan Anda sedang dalam proses verifikasi oleh admin.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Card Hasil yang belum di-plotting -->
                        @if($latestHasil && !$latestHasil->isPlotted())
                            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-yellow-200">
                                <div class="bg-gradient-to-r from-yellow-500 to-amber-500 p-5 text-white">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                                            <i data-lucide="clock" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-lg">Sidang Hasil</h3>
                                            <p class="text-yellow-100 text-sm">Menunggu proses admin</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-6">
                                    <div class="mb-4">
                                        <p class="text-sm font-medium text-gray-600 mb-2">Judul:</p>
                                        <p class="text-gray-800 font-medium italic">"{{ $latestHasil->judul_ta }}"</p>
                                    </div>

                                    <div class="space-y-3 mb-4">
                                        <div class="flex items-center text-gray-600">
                                            <i data-lucide="calendar" class="w-4 h-4 mr-2 text-yellow-500"></i>
                                            <span class="text-sm">Diajukan: {{ $latestHasil->created_at->format('d F Y') }}</span>
                                        </div>
                                        
                                        <div class="flex items-center text-gray-600">
                                            <i data-lucide="info" class="w-4 h-4 mr-2 text-yellow-500"></i>
                                            <span class="text-sm">Status: {{ $latestHasil->status_text }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                            <p class="text-sm text-yellow-800">
                                                <i data-lucide="alert-circle" class="w-4 h-4 inline mr-1"></i>
                                                Pengajuan Anda sedang dalam proses verifikasi oleh admin.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- ============ SECTION PERSYARATAN DOKUMEN ============ -->
            <!-- Kode section persyaratan dokumen tetap sama -->
            <div class="mt-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">📋 Persyaratan Dokumen Sidang</h3>
                
                @if(!$latestProposal && !$latestHasil)
                    <!-- Jika belum ada pengajuan sama sekali -->
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl shadow-sm p-6 mb-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i data-lucide="info" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">Mulai Pengajuan Sidang</h4>
                                <p class="text-sm text-gray-600">Siapkan dokumen berikut sebelum mengajukan sidang</p>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <p class="text-gray-700 mb-4">
                                Sebelum mengajukan sidang proposal, pastikan Anda telah menyiapkan dokumen-dokumen berikut:
                            </p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                @php
                                    $proposalRequirements = [
                                        '1. Draft Proposal Tugas Akhir' => 'File PDF proposal lengkap',
                                        '2. KHS Keseluruhan (Min 100 SKS)' => 'Kartu hasil studi kumulatif',
                                        '3. KHS Semester Saat Ini' => 'Sedang menempuh Metodologi Penelitian',
                                        '4. Logbook Bimbingan (min 3x)' => 'Dosen Pembimbing 1 & 2',
                                        '5. Sertifikat EPRT' => 'English Proficiency Test',
                                        '6. Hasil Sidang Tingkat 1' => 'Igracias → Nilai → KHS → Lihat Nilai',
                                    ];
                                @endphp
                                
                                @foreach ($proposalRequirements as $title => $desc)
                                <div class="bg-white rounded-lg p-4 border border-gray-200 hover:border-blue-300 transition-colors">
                                    <div class="flex items-start">
                                        <div class="w-6 h-6 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-2 mt-0.5 flex-shrink-0">
                                            <span class="text-xs font-bold">{{ $loop->iteration }}</span>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 mb-1">{{ $title }}</p>
                                            <p class="text-sm text-gray-600">{{ $desc }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Jika sudah ada pengajuan -->
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl shadow-sm p-5 mb-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i data-lucide="file-text" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">Sidang Proposal</h4>
                                <p class="text-sm text-gray-600">Dokumen yang harus disiapkan</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @php
                                $proposalRequirements = [
                                    '1. Draft Proposal Tugas Akhir' => 'File PDF proposal lengkap',
                                    '2. KHS Keseluruhan (Min 100 SKS)' => 'Kartu hasil studi kumulatif',
                                    '3. KHS Semester Saat Ini' => 'Sedang menempuh Metodologi Penelitian',
                                    '4. Logbook Bimbingan (min 3x)' => 'Dosen Pembimbing 1 & 2',
                                    '5. Sertifikat EPRT' => 'English Proficiency Test',
                                    '6. Hasil Sidang Tingkat 1' => 'Igracias → Nilai → KHS → Lihat Nilai',
                                ];
                            @endphp
                            
                            @foreach ($proposalRequirements as $title => $desc)
                            <div class="bg-white rounded-lg p-3 border border-gray-200 hover:border-blue-300 transition-colors">
                                <div class="flex items-start">
                                    <div class="w-6 h-6 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-2 mt-0.5 flex-shrink-0">
                                        <span class="text-xs font-bold">{{ $loop->iteration }}</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $title }}</p>
                                        <p class="text-sm text-gray-600">{{ $desc }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Link iGracias -->
                        <div class="mt-4 pt-4 border-t border-blue-200">
                            <a href="https://igracias.telkomuniversity.ac.id" 
                               target="_blank"
                               class="inline-flex items-center text-blue-700 hover:text-blue-800 font-medium">
                                <i data-lucide="external-link" class="w-4 h-4 mr-2"></i>
                                Akses iGracias untuk melihat KHS dan nilai
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- ============ SECTION AJUKAN SIDANG BARU ============ -->
            <!-- Kode section ajukan sidang baru tetap sama -->
            <div class="mt-8 mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Ajukan Sidang Baru</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tombol Ajukan Proposal (selalu aktif) -->
                    <a href="{{ route('mahasiswa.pengajuan.create', ['type' => 'proposal']) }}"
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl shadow-lg p-6 text-white transition-all duration-200 hover:from-blue-700 hover:to-indigo-700">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                                    <i data-lucide="file-text" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Ajukan Sidang Proposal</h4>
                                    <p class="text-white text-opacity-80 text-sm mt-1">Ajukan proposal penelitian baru</p>
                                </div>
                            </div>
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </div>
                    </a>

                    <!-- Tombol Ajukan Hasil (kondisional) -->
                    @if ($latestProposal && in_array($latestProposal->status, ['selesai', 'dijadwalkan', 'diterima']))
                        <a href="{{ route('mahasiswa.pengajuan.create', ['type' => 'hasil']) }}"
                            class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl shadow-lg p-6 text-white transition-all duration-200 hover:from-green-700 hover:to-emerald-700">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                                        <i data-lucide="clipboard-check" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-lg">Ajukan Sidang Akhir</h4>
                                        <p class="text-white text-opacity-80 text-sm mt-1">Ajukan hasil penelitian</p>
                                    </div>
                                </div>
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </div>
                        </a>
                    @else
                        <div class="bg-gradient-to-r from-gray-400 to-gray-500 rounded-xl shadow-lg p-6 text-white opacity-70 cursor-not-allowed">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                                        <i data-lucide="clipboard-check" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-lg">Ajukan Sidang Akhir</h4>
                                        <p class="text-white text-opacity-80 text-sm mt-1">
                                            @if (!$latestProposal)
                                                Belum ada proposal
                                            @elseif(!in_array($latestProposal->status, ['selesai', 'dijadwalkan', 'diterima']))
                                                Proposal belum selesai
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
        </script>
    @endpush
@endsection