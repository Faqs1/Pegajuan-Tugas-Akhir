@extends('layouts.app')

@section('title', 'Pengajuan Sidang - Admin')
@section('header', 'Pengajuan Sidang')

@section('content')
<div class="p-4 sm:p-6 lg:p-8">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Pengajuan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalPengajuan ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="file-text" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $menunggu ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6 text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Diterima</p>
                    <p class="text-2xl font-bold text-green-600">{{ $diterima ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Ditolak</p>
                    <p class="text-2xl font-bold text-red-600">{{ $ditolak ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="x-circle" class="w-6 h-6 text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

   

@push('scripts')
<script>
    // Initialize Lucide Icons
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    // Open Plotting Modal
    function openPlottingModal(pengajuan) {
        document.getElementById('pengajuan_id').value = pengajuan.id;
        document.getElementById('modal_nama').textContent = pengajuan.user?.name || 'N/A';
        document.getElementById('modal_nim').textContent = pengajuan.nim || 'N/A';
        document.getElementById('modal_judul').textContent = pengajuan.judul_ta;
        
        document.getElementById('plottingModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Reinitialize icons
        setTimeout(() => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }, 100);
    }

    // Close Plotting Modal
    function closePlottingModal() {
        document.getElementById('plottingModal').classList.add('hidden');
        document.body.style.overflow = '';
        document.getElementById('plottingForm').reset();
    }

    // View Detail
    function viewDetail(id) {
        window.location.href = `/admin/pengajuan/${id}`;
    }

    // Search Functionality
    document.getElementById('searchInput')?.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Filter by Status
    document.getElementById('statusFilter')?.addEventListener('change', function(e) {
        const status = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (!status) {
                row.style.display = '';
            } else {
                const statusText = row.querySelector('td:nth-child(5)')?.textContent.toLowerCase();
                row.style.display = statusText.includes(status) ? '' : 'none';
            }
        });
    });

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePlottingModal();
        }
    });
</script>
@endpush

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection