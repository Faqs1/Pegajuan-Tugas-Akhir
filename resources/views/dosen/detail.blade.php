@extends('layouts.dosen')

@section('title', 'Detail Pengajuan Sidang')
@section('header', 'Detail Pengajuan Sidang')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Breadcrumb --}}
    <nav class="mb-6 text-sm">
        <ol class="flex space-x-2 text-gray-600">
            <li><a href="{{ route('dosen.dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
            <li>/</li>
            <li class="text-gray-800 font-medium">Detail Pengajuan</li>
        </ol>
    </nav>

    {{-- Messages --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center" role="alert">
            <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center" role="alert">
            <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Informasi Mahasiswa --}}
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white/20 p-4 rounded-full">
                            <i data-lucide="user" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold">{{ $pengajuan->user->name ?? 'N/A' }}</h2>
                            <p class="text-blue-100">NIM: {{ $pengajuan->nim }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Mahasiswa</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-medium text-gray-800">{{ $pengajuan->user->email ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Laboratorium</p>
                            <p class="font-medium text-gray-800">{{ $pengajuan->lab }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail Tugas Akhir --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Tugas Akhir</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Judul Tugas Akhir</label>
                        <p class="mt-1 text-gray-800">{{ $pengajuan->judul_ta }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-600">Latar Belakang</label>
                        <p class="mt-1 text-gray-700 text-justify whitespace-pre-line">{{ $pengajuan->latar_belakang }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-600">Metode Penelitian</label>
                        <p class="mt-1 text-gray-700 text-justify whitespace-pre-line">{{ $pengajuan->metode_penelitian }}</p>
                    </div>
                </div>
            </div>

            {{-- Dosen Pembimbing --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Dosen Pembimbing</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg">
                        <div class="bg-blue-600 p-2 rounded-full">
                            <i data-lucide="user-check" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Pembimbing 1</p>
                            <p class="font-medium text-gray-800">{{ $pengajuan->dosen_pem1 }}</p>
                        </div>
                    </div>

                    @if($pengajuan->dosen_pem2)
                    <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg">
                        <div class="bg-green-600 p-2 rounded-full">
                            <i data-lucide="user-check" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Pembimbing 2</p>
                            <p class="font-medium text-gray-800">{{ $pengajuan->dosen_pem2 }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Status Persetujuan Dosen --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Status Persetujuan Dosen Penguji</h3>
                
                <div class="space-y-4">
                    {{-- Dosen Penguji 1 --}}
                    <div class="flex items-center justify-between p-4 border rounded-lg {{ $pengajuan->approval_dosen_1 === 'approved' ? 'bg-green-50 border-green-200' : ($pengajuan->approval_dosen_1 === 'rejected' ? 'bg-red-50 border-red-200' : 'bg-yellow-50 border-yellow-200') }}">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white p-2 rounded-full">
                                <i data-lucide="user" class="w-5 h-5 text-gray-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $pengajuan->dosenPenguji1->nama ?? 'Belum ditentukan' }}</p>
                                <p class="text-sm text-gray-600">Dosen Penguji 1</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $pengajuan->getApprovalBadgeClass($pengajuan->approval_dosen_1) }}">
                            {{ ucfirst($pengajuan->approval_dosen_1) }}
                        </span>
                    </div>

                    @if($pengajuan->rejection_reason_dosen_1 && $pengajuan->approval_dosen_1 === 'rejected')
                    <div class="ml-12 p-3 bg-red-50 border-l-4 border-red-400 rounded">
                        <p class="text-sm text-red-800">
                            <span class="font-semibold">Alasan penolakan:</span><br>
                            {{ $pengajuan->rejection_reason_dosen_1 }}
                        </p>
                    </div>
                    @endif

                    {{-- Dosen Penguji 2 --}}
                    @if($pengajuan->dosen_penguji_2)
                    <div class="flex items-center justify-between p-4 border rounded-lg {{ $pengajuan->approval_dosen_2 === 'approved' ? 'bg-green-50 border-green-200' : ($pengajuan->approval_dosen_2 === 'rejected' ? 'bg-red-50 border-red-200' : 'bg-yellow-50 border-yellow-200') }}">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white p-2 rounded-full">
                                <i data-lucide="user" class="w-5 h-5 text-gray-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $pengajuan->dosenPenguji2->nama ?? 'Belum ditentukan' }}</p>
                                <p class="text-sm text-gray-600">Dosen Penguji 2</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $pengajuan->getApprovalBadgeClass($pengajuan->approval_dosen_2) }}">
                            {{ ucfirst($pengajuan->approval_dosen_2) }}
                        </span>
                    </div>

                    @if($pengajuan->rejection_reason_dosen_2 && $pengajuan->approval_dosen_2 === 'rejected')
                    <div class="ml-12 p-3 bg-red-50 border-l-4 border-red-400 rounded">
                        <p class="text-sm text-red-800">
                            <span class="font-semibold">Alasan penolakan:</span><br>
                            {{ $pengajuan->rejection_reason_dosen_2 }}
                        </p>
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Jadwal Sidang --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Jadwal Sidang</h3>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <i data-lucide="calendar" class="w-5 h-5 text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tanggal</p>
                            <p class="font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($pengajuan->tanggal_ujian)->format('d F Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <i data-lucide="clock" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Waktu</p>
                            <p class="font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($pengajuan->waktu)->format('H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 p-2 rounded-lg">
                            <i data-lucide="map-pin" class="w-5 h-5 text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Ruangan</p>
                            <p class="font-semibold text-gray-800">{{ $pengajuan->ruangan }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Keseluruhan --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Status Keseluruhan</h3>
                
                <div class="text-center">
                    <span class="inline-block px-4 py-2 text-sm font-semibold rounded-full {{ $pengajuan->getStatusBadgeClass() }}">
                        {{ ucfirst(str_replace('_', ' ', $pengajuan->status)) }}
                    </span>
                </div>
            </div>

            {{-- Action Buttons --}}
            @php
                $myApprovalStatus = $isPenguji1 ? $pengajuan->approval_dosen_1 : $pengajuan->approval_dosen_2;
            @endphp

            @if($myApprovalStatus === 'pending')
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi</h3>
                
                <div class="space-y-3">
                    <form action="{{ route('dosen.pengajuan.approve', $pengajuan->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                onclick="return confirm('Apakah Anda yakin menyetujui jadwal sidang ini?')"
                                class="w-full px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                            <i data-lucide="check" class="w-5 h-5 mr-2"></i>
                            Setujui Jadwal
                        </button>
                    </form>

                    <button onclick="openRejectModal({{ $pengajuan->id }})" 
                            class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i data-lucide="x" class="w-5 h-5 mr-2"></i>
                        Tolak Jadwal
                    </button>
                </div>
            </div>
            @elseif($myApprovalStatus === 'approved')
            <div class="bg-green-50 border border-green-200 rounded-lg shadow-md p-6 text-center">
                <i data-lucide="check-circle" class="w-12 h-12 text-green-600 mx-auto mb-2"></i>
                <p class="text-green-800 font-semibold">Anda telah menyetujui jadwal sidang ini</p>
            </div>
            @else
            <div class="bg-red-50 border border-red-200 rounded-lg shadow-md p-6 text-center">
                <i data-lucide="x-circle" class="w-12 h-12 text-red-600 mx-auto mb-2"></i>
                <p class="text-red-800 font-semibold">Anda telah menolak jadwal sidang ini</p>
            </div>
            @endif

            {{-- Back Button --}}
            <a href="{{ route('dosen.dashboard') }}" 
               class="block w-full px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors duration-200 text-center">
                <i data-lucide="arrow-left" class="w-5 h-5 inline mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-800">Tolak Jadwal Sidang</h3>
                <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <form id="rejectForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="rejection_reason" 
                              id="rejection_reason" 
                              rows="4" 
                              required
                              minlength="10"
                              maxlength="500"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan alasan penolakan (minimal 10 karakter)"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Minimal 10 karakter, maksimal 500 karakter</p>
                </div>

                <div class="flex space-x-3">
                    <button type="button" 
                            onclick="closeRejectModal()"
                            class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200">
                        Tolak Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRejectModal(pengajuanId) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        form.action = `/dosen/pengajuan/${pengajuanId}/reject`;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        document.getElementById('rejection_reason').value = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRejectModal();
        }
    });

    document.getElementById('rejectModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });
</script>
@endpush