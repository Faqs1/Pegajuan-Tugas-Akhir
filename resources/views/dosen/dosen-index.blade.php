@extends('layouts.dosen')

@section('title', 'Daftar Pengajuan Sidang')
@section('header', 'Daftar Pengajuan Sidang')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Success/Error Messages --}}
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

    {{-- Filter Section --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Filter Pengajuan</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dosen.pengajuan.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Semua
                </a>
                <a href="{{ route('dosen.pengajuan.index', ['status' => 'pending']) }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'pending' ? 'bg-yellow-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Menunggu
                </a>
                <a href="{{ route('dosen.pengajuan.index', ['status' => 'approved']) }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'approved' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Disetujui
                </a>
                <a href="{{ route('dosen.pengajuan.index', ['status' => 'rejected']) }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'rejected' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Ditolak
                </a>
            </div>
        </div>
    </div>

    {{-- Pengajuan Cards --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            @if(request('status') == 'pending')
                Pengajuan Menunggu Persetujuan
            @elseif(request('status') == 'approved')
                Pengajuan Disetujui
            @elseif(request('status') == 'rejected')
                Pengajuan Ditolak
            @else
                Semua Pengajuan Sidang
            @endif
            <span class="text-lg font-normal text-gray-600">({{ $pengajuanList->total() }})</span>
        </h2>
    </div>

    @if($pengajuanList->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pengajuanList as $pengajuan)
                @php
                    $isPenguji1 = $pengajuan->dosen_penguji_1 == $dosen->id;
                    $isPenguji2 = $pengajuan->dosen_penguji_2 == $dosen->id;
                    $myApprovalStatus = $isPenguji1 ? $pengajuan->approval_dosen_1 : $pengajuan->approval_dosen_2;
                @endphp

                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                    <!-- Card Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-4 text-white">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="bg-white/20 p-2 rounded-full">
                                    <i data-lucide="user" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg">{{ $pengajuan->user->name ?? 'N/A' }}</h3>
                                    <p class="text-blue-100 text-sm">{{ $pengajuan->nim }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 text-xs font-semibold rounded {{ $pengajuan->getApprovalBadgeClass($myApprovalStatus) }}">
                                {{ ucfirst($myApprovalStatus) }}
                            </span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6">
                        <!-- Judul TA -->
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 text-sm mb-2">Judul Tugas Akhir:</h4>
                            <p class="text-gray-600 text-sm line-clamp-2">{{ $pengajuan->judul_ta }}</p>
                        </div>

                        <!-- Jadwal Info -->
                        <div class="space-y-3 mb-4">
                            <!-- Tanggal -->
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                    <i data-lucide="calendar" class="w-4 h-4 text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Tanggal Sidang</p>
                                    <p class="font-medium text-gray-800">
                                        {{ \Carbon\Carbon::parse($pengajuan->tanggal_ujian)->format('d F Y') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Waktu -->
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="bg-green-100 p-2 rounded-lg mr-3">
                                    <i data-lucide="clock" class="w-4 h-4 text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Waktu</p>
                                    <p class="font-medium text-gray-800">
                                        {{ \Carbon\Carbon::parse($pengajuan->waktu)->format('H:i') }} WIB
                                    </p>
                                </div>
                            </div>

                            <!-- Ruangan -->
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="bg-purple-100 p-2 rounded-lg mr-3">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Ruangan</p>
                                    <p class="font-medium text-gray-800">{{ $pengajuan->ruangan }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Role Badge -->
                        <div class="mb-4">
                            <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">
                                {{ $isPenguji1 ? 'Penguji 1' : 'Penguji 2' }}
                            </span>
                        </div>

                        <!-- Divider -->
                        <div class="border-t border-gray-200 my-4"></div>

                        <!-- Actions -->
                        <div class="flex flex-col space-y-2">
                            <!-- Detail Link -->
                            <a href="{{ route('dosen.pengajuan.show', $pengajuan->id) }}"
                               class="w-full text-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                <i data-lucide="eye" class="w-4 h-4 mr-2"></i>
                                Lihat Detail
                            </a>

                            @if($myApprovalStatus === 'pending')
                                <!-- Approve Button -->
                                <form action="{{ route('dosen.pengajuan.approve', $pengajuan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            onclick="return confirm('Apakah Anda yakin menyetujui jadwal sidang ini?')"
                                            class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                        <i data-lucide="check" class="w-4 h-4 mr-2"></i>
                                        Setuju
                                    </button>
                                </form>

                                <!-- Reject Button -->
                                <button onclick="openRejectModal({{ $pengajuan->id }})"
                                        class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                                    Tolak
                                </button>
                            @elseif($myApprovalStatus === 'approved')
                                <div class="w-full px-4 py-2 bg-green-100 text-green-700 font-medium rounded-lg text-center">
                                    <i data-lucide="check-circle" class="w-4 h-4 inline mr-2"></i>
                                    Sudah Disetujui
                                </div>
                            @else
                                <div class="w-full px-4 py-2 bg-red-100 text-red-700 font-medium rounded-lg text-center">
                                    <i data-lucide="x-circle" class="w-4 h-4 inline mr-2"></i>
                                    Ditolak
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $pengajuanList->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="mb-4">
                <i data-lucide="inbox" class="w-16 h-16 text-gray-400 mx-auto"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">Tidak Ada Pengajuan</h3>
            <p class="text-gray-600">
                @if(request('status'))
                    Tidak ada pengajuan dengan status "{{ request('status') }}".
                @else
                    Belum ada pengajuan sidang yang memerlukan persetujuan Anda.
                @endif
            </p>
            <a href="{{ route('dosen.pengajuan.index') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 mt-4">
                <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
                Lihat Semua Pengajuan
            </a>
        </div>
    @endif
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

        // Re-initialize Lucide icons for modal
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

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRejectModal();
        }
    });

    // Close modal when clicking outside
    document.getElementById('rejectModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });

    // Initialize Lucide icons
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endpush
