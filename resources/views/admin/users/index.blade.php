@extends('layouts.app')

@section('title', 'Manajemen User')
@section('header', 'Manajemen User')

@section('content')
<div class="container mx-auto p-4 sm:p-8">
    <!-- Header dengan Statistik -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="px-6 py-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Manajemen User</h2>
            <p class="text-gray-600 text-sm">Kelola semua user sistem Sidang TA</p>
        </div>
        
        <!-- Statistik -->
        <div class="px-6 py-4 bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-1">{{ $totalUsers }}</div>
                    <div class="text-sm text-gray-600">Total User</div>
                </div>
                <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
                    <div class="text-3xl font-bold text-green-600 mb-1">{{ $adminCount }}</div>
                    <div class="text-sm text-gray-600">Admin</div>
                </div>
                <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-1">{{ $dosenCount }}</div>
                    <div class="text-sm text-gray-600">Dosen</div>
                </div>
                <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
                    <div class="text-3xl font-bold text-orange-600 mb-1">{{ $mahasiswaCount }}</div>
                    <div class="text-sm text-gray-600">Mahasiswa</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <!-- Filter Role -->
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700">Filter Role:</span>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.users.index', ['role' => 'all']) }}"
                           class="px-3 py-1.5 text-sm rounded-lg {{ !request('role') || request('role') == 'all' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Semua
                        </a>
                        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
                           class="px-3 py-1.5 text-sm rounded-lg {{ request('role') == 'admin' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Admin
                        </a>
                        <a href="{{ route('admin.users.index', ['role' => 'dosen']) }}"
                           class="px-3 py-1.5 text-sm rounded-lg {{ request('role') == 'dosen' ? 'bg-purple-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Dosen
                        </a>
                        <a href="{{ route('admin.users.index', ['role' => 'mahasiswa']) }}"
                           class="px-3 py-1.5 text-sm rounded-lg {{ request('role') == 'mahasiswa' ? 'bg-orange-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Mahasiswa
                        </a>
                    </div>
                </div>
                
                <!-- Pencarian dan Tombol Tambah -->
                <div class="flex items-center space-x-4">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari user..." 
                               class="px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full md:w-64">
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 transition-colors">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </button>
                        @if(request('search'))
                        <a href="{{ route('admin.users.index') }}" 
                           class="ml-2 px-3 py-2 text-gray-600 hover:text-gray-900">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </a>
                        @endif
                    </form>
                    
                    <!-- Tambah User -->
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                            User
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                            Role
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                            Identifikasi
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                            Terdaftar
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-800 font-bold">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $user->name }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                @if($user->role == 'admin') bg-green-100 text-green-800
                                @elseif($user->role == 'dosen') bg-purple-100 text-purple-800
                                @else bg-orange-100 text-orange-800 @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                @if($user->role == 'dosen' && $user->nip)
                                    <i data-lucide="id-card" class="w-4 h-4 inline mr-1 text-purple-600"></i>
                                    {{ $user->nip }}
                                @elseif($user->role == 'mahasiswa' && $user->nim)
                                    <i data-lucide="graduation-cap" class="w-4 h-4 inline mr-1 text-orange-600"></i>
                                    {{ $user->nim }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <!-- Detail -->
                                <a href="{{ route('admin.users.show', $user->id) }}"
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4 mr-1"></i>
                                    Detail
                                </a>
                                
                                <!-- Edit -->
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="inline-flex items-center px-3 py-1.5 bg-yellow-600 text-white text-xs font-medium rounded-md hover:bg-yellow-700 transition-colors">
                                    <i data-lucide="edit" class="w-4 h-4 mr-1"></i>
                                    Edit
                                </a>
                                
                                <!-- Ganti Password -->
                                <a href="{{ route('admin.users.change-password', $user->id) }}"
                                   class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded-md hover:bg-green-700 transition-colors">
                                    <i data-lucide="key" class="w-4 h-4 mr-1"></i>
                                    Password
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i data-lucide="users" class="w-16 h-16 text-gray-400 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada user ditemukan</h3>
                                <p class="text-gray-600">Belum ada user yang terdaftar di sistem.</p>
                                <a href="{{ route('admin.users.create') }}"
                                   class="mt-4 inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                    <i data-lucide="user-plus" class="w-5 h-5 mr-2"></i>
                                    Tambah User Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->appends(request()->query())->links() }}
        </div>
        @endif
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