@extends('layouts.app')

@section('title', 'Detail User')
@section('header', 'Detail User')

@section('content')
<div class="container mx-auto p-4 sm:p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800">
                            Manajemen User
                        </a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 mx-2"></i>
                            <span class="text-gray-500">Detail User</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
        
        <!-- Main Card -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-blue-800">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                            <div class="flex items-center space-x-3 mt-1">
                                <span class="px-3 py-1 text-sm font-semibold rounded-full 
                                    @if($user->role == 'admin') bg-green-100 text-green-800
                                    @elseif($user->role == 'dosen') bg-purple-100 text-purple-800
                                    @else bg-orange-100 text-orange-800 @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                                <span class="text-gray-500">•</span>
                                <span class="text-gray-600">{{ $user->email }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                           class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                            <i data-lucide="edit" class="w-5 h-5 mr-2"></i>
                            Edit
                        </a>
                        <a href="{{ route('admin.users.change-password', $user->id) }}"
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i data-lucide="key" class="w-5 h-5 mr-2"></i>
                            Ganti Password
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Informasi Akun -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i data-lucide="user" class="w-5 h-5 mr-2"></i>
                            Informasi Akun
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Nama Lengkap</p>
                                <p class="text-gray-900">{{ $user->name }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm font-medium text-gray-500">Email</p>
                                <p class="text-gray-900">{{ $user->email }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm font-medium text-gray-500">Role</p>
                                <p class="text-gray-900">{{ ucfirst($user->role) }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm font-medium text-gray-500">Status Akun</p>
                                <p class="text-gray-900">
                                    @if($user->is_admin)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Admin
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            Aktif
                                        </span>
                                    @endif
                                </p>
                            </div>
                            
                            <div>
                                <p class="text-sm font-medium text-gray-500">Terdaftar Pada</p>
                                <p class="text-gray-900">{{ $user->created_at->format('d F Y H:i') }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm font-medium text-gray-500">Terakhir Diupdate</p>
                                <p class="text-gray-900">{{ $user->updated_at->format('d F Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Role Spesifik -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i data-lucide="info" class="w-5 h-5 mr-2"></i>
                            Informasi {{ ucfirst($user->role) }}
                        </h3>
                        
                        @if($user->role == 'dosen')
                            @if($user->dosen)
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">NIP</p>
                                    <p class="text-gray-900">{{ $user->dosen->nip ?? $user->nip }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Laboratorium</p>
                                    <p class="text-gray-900">{{ $user->dosen->lab_dosen ?? 'Belum diatur' }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Total Pengajuan Diuji</p>
                                    <p class="text-gray-900">
                                        {{ $user->dosen->allPengajuan()->count() ?? 0 }} sidang
                                    </p>
                                </div>
                            </div>
                            @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 mr-3"></i>
                                    <p class="text-sm text-yellow-800">
                                        Data dosen belum lengkap. Silakan edit user untuk melengkapi data.
                                    </p>
                                </div>
                            </div>
                            @endif
                            
                        @elseif($user->role == 'mahasiswa')
                            @if($user->mahasiswa)
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">NIM</p>
                                    <p class="text-gray-900">{{ $user->mahasiswa->nim ?? $user->nim }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Total Pengajuan</p>
                                    <p class="text-gray-900">
                                        {{ $user->pengajuanSidang()->count() ?? 0 }} pengajuan
                                    </p>
                                </div>
                                
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Status Terakhir</p>
                                    <p class="text-gray-900">
                                        @if($user->pengajuanSidang()->latest()->first())
                                            {{ $user->pengajuanSidang()->latest()->first()->status_text }}
                                        @else
                                            Belum ada pengajuan
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 mr-3"></i>
                                    <p class="text-sm text-yellow-800">
                                        Data mahasiswa belum lengkap. Silakan edit user untuk melengkapi data.
                                    </p>
                                </div>
                            </div>
                            @endif
                            
                        @else
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i data-lucide="shield" class="w-5 h-5 text-blue-600 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-blue-800 mb-1">Akses Administrator</p>
                                        <p class="text-sm text-blue-700">
                                            User ini memiliki akses penuh sebagai administrator sistem.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Quick Actions -->
                        <div class="mt-8">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">Quick Actions</h4>
                            <div class="flex flex-wrap gap-2">
                                @if($user->role == 'dosen')
                                    <a href="#"
                                       class="inline-flex items-center px-3 py-2 bg-purple-100 text-purple-800 text-sm font-medium rounded-lg hover:bg-purple-200 transition-colors">
                                        <i data-lucide="calendar" class="w-4 h-4 mr-2"></i>
                                        Jadwal Sidang
                                    </a>
                                @elseif($user->role == 'mahasiswa')
                                    <a href="#"
                                       class="inline-flex items-center px-3 py-2 bg-orange-100 text-orange-800 text-sm font-medium rounded-lg hover:bg-orange-200 transition-colors">
                                        <i data-lucide="file-text" class="w-4 h-4 mr-2"></i>
                                        Pengajuan
                                    </a>
                                @endif
                                
                                <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            onclick="return confirm('Reset password ke default?')"
                                            class="inline-flex items-center px-3 py-2 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-lg hover:bg-yellow-200 transition-colors">
                                        <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
                                        Reset Password
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Hapus user ini? Tindakan ini tidak dapat dibatalkan.')"
                                            class="inline-flex items-center px-3 py-2 bg-red-100 text-red-800 text-sm font-medium rounded-lg hover:bg-red-200 transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i>
                                        Hapus User
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Activity Log (Optional) -->
        <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terakhir</h3>
            </div>
            <div class="p-6">
                <div class="text-center py-8 text-gray-500">
                    <i data-lucide="activity" class="w-12 h-12 mx-auto mb-3"></i>
                    <p>Log aktivitas user akan ditampilkan di sini</p>
                </div>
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