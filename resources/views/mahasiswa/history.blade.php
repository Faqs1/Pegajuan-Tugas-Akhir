@extends('layouts.app')

@section('title', 'History Pengajuan')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">History Pengajuan TA</h1>

    @if($registrasi->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <p class="text-gray-500 text-lg">Belum ada pengajuan TA.</p>
            <a href="{{ route('pengajuan.create') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                Buat Pengajuan Baru
            </a>
        </div>
    @else
        <div class="bg-white shadow-2xl rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul TA</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lab</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembimbing 1</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pengajuan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($registrasi as $pengajuan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $pengajuan->judul_ta }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $pengajuan->lab }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $pengajuan->dosen_pem1 }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($pengajuan->status == 'pending')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Menunggu
                                    </span>
                                @elseif($pengajuan->status == 'approved')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Disetujui
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $pengajuan->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

{{-- @extends('layouts.app')

@section('title', 'Riwayat Registrasi TA')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6 border-b pb-2">Riwayat Registrasi Tugas Akhir</h1>

    @if(session('status'))
        <div class="p-4 mb-6 rounded-lg bg-emerald-100 text-emerald-800 font-medium border-l-4 border-emerald-500">
            {{ session('status') }}
        </div>
    @endif

    @if($registrasi->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">Belum ada pengajuan registrasi.</p>
            <a href="{{ route('registrasi.create') }}" class="mt-4 inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Buat Pengajuan Baru
            </a>
        </div>
    @else
        <div class="bg-white p-6 sm:p-8 rounded-xl shadow-lg border border-gray-100">
            <ul class="space-y-4">
                @foreach($registrasi as $r)
                <li class="border-b pb-4 last:border-b-0">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg text-gray-900">{{ $r->judul_ta }}</h3>
                            <p class="text-sm text-gray-600">Status: <span class="font-semibold text-indigo-600">{{ $r->status }}</span></p>
                            <p class="text-sm text-gray-500">Tanggal: {{ $r->created_at->format('d M Y') }}</p>
                        </div>
                        <span class="text-sm text-gray-400">{{ $r->lab }}</span>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection --}}
