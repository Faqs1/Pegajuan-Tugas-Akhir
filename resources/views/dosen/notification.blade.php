@extends('layouts.dosen')

@section('title', 'Notifikasi')
@section('header', 'Notifikasi')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Notifikasi</h1>
                <p class="text-gray-600 mt-1">Kelola semua notifikasi sistem Anda</p>
            </div>
            @if($unreadCount > 0)
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 bg-red-100 text-red-800 text-sm font-medium rounded-full">
                    {{ $unreadCount }} belum dibaca
                </span>
                <form action="{{ route('dosen.notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Tandai semua notifikasi sebagai dibaca?')"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i data-lucide="check-circle" class="w-4 h-4 mr-2"></i>
                        Tandai Semua Dibaca
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    <!-- Notifications List -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        @if($notifications->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $isUnread = is_null($notification->read_at);
                        $bgColor = $isUnread ? 'bg-blue-50' : 'bg-white';
                        $typeColor = [
                            'pengajuan_baru' => 'text-blue-600',
                            'jadwal_baru' => 'text-green-600',
                            'pengingat_sidang' => 'text-orange-600',
                            'sidang_hari_ini' => 'text-red-600'
                        ][$data['type'] ?? 'pengajuan_baru'] ?? 'text-gray-600';
                    @endphp
                    
                    <div class="{{ $bgColor }} hover:bg-gray-50 transition-colors duration-200">
                        <div class="p-4">
                            <div class="flex items-start gap-4">
                                <!-- Icon -->
                                <div class="flex-shrink-0">
                                    @if($data['type'] == 'pengajuan_baru')
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i data-lucide="file-text" class="w-5 h-5 {{ $typeColor }}"></i>
                                        </div>
                                    @elseif(in_array($data['type'], ['jadwal_baru', 'pengingat_sidang', 'sidang_hari_ini']))
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i data-lucide="calendar" class="w-5 h-5 {{ $typeColor }}"></i>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                            <i data-lucide="bell" class="w-5 h-5 {{ $typeColor }}"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <h3 class="text-sm font-semibold text-gray-900">
                                            {{ $data['title'] }}
                                        </h3>
                                        <span class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                        </span>
                                    </div>
                                    
                                    <p class="text-sm text-gray-600 mb-2">
                                        {{ $data['message'] }}
                                    </p>
                                    
                                    @if(isset($data['mahasiswa_name']))
                                    <p class="text-xs text-gray-500 mb-1">
                                        <i data-lucide="user" class="w-3 h-3 inline mr-1"></i>
                                        {{ $data['mahasiswa_name'] }}
                                        @if(isset($data['jenis_sidang']))
                                        • {{ ucfirst($data['jenis_sidang']) }}
                                        @endif
                                    </p>
                                    @endif
                                    
                                    @if(isset($data['tanggal_sidang']))
                                    <p class="text-xs text-gray-500">
                                        <i data-lucide="calendar" class="w-3 h-3 inline mr-1"></i>
                                        {{ \Carbon\Carbon::parse($data['tanggal_sidang'])->format('d M Y') }} 
                                        @if(isset($data['waktu_sidang']))
                                        • {{ $data['waktu_sidang'] }}
                                        @endif
                                        @if(isset($data['ruangan']))
                                        • {{ $data['ruangan'] }}
                                        @endif
                                    </p>
                                    @endif
                                    
                                    @if($isUnread)
                                    <div class="mt-2">
                                        <form action="{{ route('dosen.notifications.read', $notification->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                                Tandai sebagai dibaca
                                            </button>
                                        </form>
                                    </div>
                                    @endif
                                </div>
                                
                                @if($isUnread)
                                <div class="flex-shrink-0">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if($notifications->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $notifications->links() }}
            </div>
            @endif
        @else
            <div class="p-12 text-center">
                <div class="w-24 h-24 mx-auto mb-6 text-gray-400">
                    <i data-lucide="bell-off" class="w-full h-full"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada notifikasi</h3>
                <p class="text-gray-600">Semua notifikasi sudah Anda baca.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Mark notification as read when clicked
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-mark as read when clicking notification links
        const notificationLinks = document.querySelectorAll('a[href*="pengajuan.show"]');
        notificationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const notificationId = this.dataset.notificationId;
                if (notificationId) {
                    fetch(`/dosen/notifications/${notificationId}/read`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                }
            });
        });
    });
</script>
@endpush