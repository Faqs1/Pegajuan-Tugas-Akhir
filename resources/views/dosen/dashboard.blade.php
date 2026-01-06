@extends('layouts.dosen')

@section('title', 'Dashboard Dosen')
@section('header', 'Dashboard Dosen')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Welcome Section --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Selamat Datang, {{ Auth::user()->name }}!
        </h1>
        <p class="text-gray-600">Kelola jadwal sidang dan berikan persetujuan untuk mahasiswa Anda</p>
    </div>




    {{-- Quick Actions --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('dosen.pengajuan.index') }}"
               class="flex items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200">
                <div class="text-center">
                    <i data-lucide="list" class="w-8 h-8 text-blue-600 mx-auto mb-2"></i>
                    <p class="font-semibold text-blue-700">Lihat Semua Pengajuan</p>
                    <p class="text-sm text-blue-600 mt-1">Kelola semua pengajuan sidang</p>
                </div>
            </a>

            <a href="{{ route('dosen.pengajuan.index', ['status' => 'pending']) }}"
               class="flex items-center justify-center p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-colors duration-200">
                <div class="text-center">
                    <i data-lucide="clock" class="w-8 h-8 text-yellow-600 mx-auto mb-2"></i>
                    <p class="font-semibold text-yellow-700">Menunggu Persetujuan</p>
                    <p class="text-sm text-yellow-600 mt-1">{{ $menungguPersetujuan }} pengajuan</p>
                </div>
            </a>

            <a href="{{ route('dosen.pengajuan.index', ['status' => 'approved']) }}"
               class="flex items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200">
                <div class="text-center">
                    <i data-lucide="check-circle" class="w-8 h-8 text-green-600 mx-auto mb-2"></i>
                    <p class="font-semibold text-green-700">Sudah Disetujui</p>
                    <p class="text-sm text-green-600 mt-1">{{ $disetujui }} pengajuan</p>
                </div>
            </a>
        </div>
    </div>
       {{-- Kalender Agenda --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">Kalender Sidang</h2>
                <button onclick="refreshCalendar()" class="text-blue-600 hover:text-blue-800 font-medium flex items-center text-sm">
                    <i data-lucide="refresh-cw" class="w-4 h-4 mr-1"></i>
                    Refresh
                </button>
            </div>

            <div id="calendar" class="mb-4"></div>

            {{-- Daftar Agenda Hari Ini --}}
            {{-- Di bagian Agenda Hari Ini --}}
<div class="mt-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-3">Agenda Hari Ini</h3>
    @if($agendaHariIni && $agendaHariIni->count() > 0)
        <div class="space-y-3 max-h-60 overflow-y-auto">
            @foreach($agendaHariIni as $agenda)
                <div class="flex items-center p-3 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                        <i data-lucide="calendar" class="w-4 h-4 text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-800 text-sm">{{ $agenda->user->name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-600">{{ $agenda->judul_ta }}</p>
                        <p class="text-xs text-blue-600 font-medium">
                            {{ \Carbon\Carbon::parse($agenda->waktu)->format('H:i') }} • {{ $agenda->ruangan }}
                        </p>
                    </div>
                    @php
                        // Tentukan approval status untuk dosen ini
                        $isPenguji1 = $agenda->dosen_penguji_1 == $dosen->id;
                        $approvalStatus = $isPenguji1 ? $agenda->approval_dosen_1 : $agenda->approval_dosen_2;
                    @endphp
                    <span class="px-2 py-1 text-xs font-semibold rounded 
                        @if($approvalStatus == 'approved') bg-green-100 text-green-800
                        @elseif($approvalStatus == 'rejected') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ $approvalStatus == 'approved' ? 'Disetujui' : 
                           ($approvalStatus == 'rejected' ? 'Ditolak' : 'Pending') }}
                    </span>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-4 bg-gray-50 rounded-lg">
            <i data-lucide="calendar" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
            <p class="text-gray-600 text-sm">Tidak ada agenda sidang hari ini</p>
        </div>
    @endif
</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endpush
