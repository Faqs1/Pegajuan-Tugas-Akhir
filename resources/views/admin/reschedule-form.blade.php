@extends('layouts.app')

@section('title', 'Reschedule Jadwal Sidang')
@section('header', 'Reschedule Jadwal Sidang')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6 max-w-4xl mx-auto">
    <!-- Navigation Back -->
    <div class="mb-6">
        <a href="{{ route('admin.pengajuan.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-900">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Kembali ke Daftar Pengajuan
        </a>
    </div>

    <!-- Info Pengajuan -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex items-center">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 mr-2"></i>
            <div>
                <h4 class="font-semibold text-yellow-800">Reschedule Required</h4>
                <p class="text-yellow-700 text-sm mt-1">
                    Jadwal sebelumnya ditolak. Silakan buat jadwal baru.
                </p>
                @if($pengajuan->rejection_reason)
                <div class="mt-2 p-2 bg-yellow-100 rounded">
                    <strong>Catatan Penolakan:</strong>
                    <p class="text-yellow-800">{{ $pengajuan->rejection_reason }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Form Reschedule -->
    <form action="{{ route('admin.pengajuan.reschedule', $pengajuan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tanggal & Waktu -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Ujian *</label>
                <input type="date" name="tanggal_ujian"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       min="{{ date('Y-m-d') }}" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Waktu *</label>
                <input type="time" name="waktu"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <!-- Ruangan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ruangan *</label>
                <input type="text" name="ruangan"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Contoh: A101" required>
            </div>

            <!-- Dosen Penguji 1 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dosen Penguji 1 *</label>
                <select name="dosen_penguji_1"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Pilih Dosen Penguji 1</option>
                    @foreach($dosens as $dosen)
                    <option value="{{ $dosen->id }}">{{ $dosen->nama }} - {{ $dosen->lab_dosen }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Dosen Penguji 2 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dosen Penguji 2 *</label>
                <select name="dosen_penguji_2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Pilih Dosen Penguji 2</option>
                    @foreach($dosens as $dosen)
                    <option value="{{ $dosen->id }}">{{ $dosen->nama }} - {{ $dosen->lab_dosen }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Catatan Reschedule -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Reschedule (Opsional)</label>
                <textarea name="rejection_reason" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Berikan catatan mengenai perubahan jadwal ini..."></textarea>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.pengajuan.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i data-lucide="calendar" class="w-4 h-4 mr-2 inline"></i>
                Reschedule Jadwal
            </button>
        </div>
    </form>
</div>

<script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Validasi dosen penguji harus berbeda
    document.addEventListener('DOMContentLoaded', function() {
        const dosen1 = document.querySelector('select[name="dosen_penguji_1"]');
        const dosen2 = document.querySelector('select[name="dosen_penguji_2"]');

        function validateDosen() {
            if (dosen1.value && dosen2.value && dosen1.value === dosen2.value) {
                dosen2.setCustomValidity('Dosen Penguji 2 harus berbeda dengan Dosen Penguji 1');
            } else {
                dosen2.setCustomValidity('');
            }
        }

        dosen1.addEventListener('change', validateDosen);
        dosen2.addEventListener('change', validateDosen);
    });
</script>
@endsection
