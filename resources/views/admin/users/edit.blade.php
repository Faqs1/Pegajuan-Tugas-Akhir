@extends('layouts.app')

@section('title', 'Edit User')
@section('header', 'Edit User')

@section('content')
<div class="container mx-auto p-4 sm:p-8">
    <div class="max-w-2xl mx-auto">
        <!-- Card Form -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Edit User</h2>
                        <p class="text-gray-600 text-sm">Perbarui data user</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            @if($user->role == 'admin') bg-green-100 text-green-800
                            @elseif($user->role == 'dosen') bg-purple-100 text-purple-800
                            @else bg-orange-100 text-orange-800 @endif">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Form -->
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Nama -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            Role <span class="text-red-500">*</span>
                        </label>
                        <select id="role" 
                                name="role" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none bg-white"
                                onchange="toggleIdentifierField()">
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="dosen" {{ old('role', $user->role) == 'dosen' ? 'selected' : '' }}>Dosen</option>
                            <option value="mahasiswa" {{ old('role', $user->role) == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- NIP (Hanya untuk Dosen) -->
                    <div id="nip-field" class="{{ $user->role == 'dosen' ? '' : 'hidden' }}">
                        <label for="nip" class="block text-sm font-medium text-gray-700 mb-2">
                            NIP @if($user->role == 'dosen')<span class="text-red-500">*</span>@endif
                        </label>
                        <input type="text" 
                               id="nip" 
                               name="nip" 
                               value="{{ old('nip', $user->nip) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Masukkan NIP"
                               {{ $user->role == 'dosen' ? 'required' : '' }}>
                        @error('nip')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- NIM (Hanya untuk Mahasiswa) -->
                    <div id="nim-field" class="{{ $user->role == 'mahasiswa' ? '' : 'hidden' }}">
                        <label for="nim" class="block text-sm font-medium text-gray-700 mb-2">
                            NIM @if($user->role == 'mahasiswa')<span class="text-red-500">*</span>@endif
                        </label>
                        <input type="text" 
                               id="nim" 
                               name="nim" 
                               value="{{ old('nim', $user->nim) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Masukkan NIM"
                               {{ $user->role == 'mahasiswa' ? 'required' : '' }}>
                        @error('nim')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Warning untuk perubahan role -->
                    <div id="role-change-warning" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 hidden">
                        <div class="flex items-start">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 mr-3 mt-0.5"></i>
                            <div>
                                <p class="text-sm font-medium text-yellow-800 mb-1">Perubahan Role</p>
                                <p class="text-sm text-yellow-700">
                                    Mengubah role user akan menghapus data lama dan membuat data baru sesuai role yang dipilih.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Form -->
                <div class="mt-8 pt-6 border-t border-gray-200 flex justify-between">
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.users.show', $user->id) }}"
                           class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                            Batal
                        </a>
                        <a href="{{ route('admin.users.change-password', $user->id) }}"
                           class="px-6 py-3 border border-yellow-300 text-yellow-700 rounded-lg hover:bg-yellow-50 transition-colors font-medium flex items-center">
                            <i data-lucide="key" class="w-5 h-5 mr-2"></i>
                            Ganti Password
                        </a>
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit"
                                class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium flex items-center">
                            <i data-lucide="save" class="w-5 h-5 mr-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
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
        
        const originalRole = "{{ $user->role }}";
        const roleSelect = document.getElementById('role');
        const warningDiv = document.getElementById('role-change-warning');
        
        // Cek jika role berubah
        function checkRoleChange() {
            if (roleSelect.value !== originalRole && roleSelect.value !== '') {
                warningDiv.classList.remove('hidden');
            } else {
                warningDiv.classList.add('hidden');
            }
        }
        
        // Tampilkan field yang sesuai dengan role awal
        toggleIdentifierField();
        
        // Event listener untuk perubahan role
        roleSelect.addEventListener('change', function() {
            toggleIdentifierField();
            checkRoleChange();
        });
        
        // Cek perubahan role saat halaman dimuat
        checkRoleChange();
    });
    
    function toggleIdentifierField() {
        const roleSelect = document.getElementById('role');
        const nipField = document.getElementById('nip-field');
        const nimField = document.getElementById('nim-field');
        const nipInput = document.getElementById('nip');
        const nimInput = document.getElementById('nim');
        
        // Reset required attributes
        nipInput.removeAttribute('required');
        nimInput.removeAttribute('required');
        
        // Tampilkan field sesuai role
        if (roleSelect.value === 'dosen') {
            nipField.classList.remove('hidden');
            nimField.classList.add('hidden');
            nipInput.setAttribute('required', 'required');
        } else if (roleSelect.value === 'mahasiswa') {
            nimField.classList.remove('hidden');
            nipField.classList.add('hidden');
            nimInput.setAttribute('required', 'required');
        } else {
            nipField.classList.add('hidden');
            nimField.classList.add('hidden');
        }
    }
</script>
@endpush