@extends('layouts.app')

@section('title', 'Ganti Password User')
@section('header', 'Ganti Password User')

@section('content')
<div class="container mx-auto p-4 sm:p-8">
    <div class="max-w-lg mx-auto">
        <!-- Card Form -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-6 border-b border-gray-200">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-lg font-bold text-blue-800">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-1">Ganti Password</h2>
                        <p class="text-gray-600 text-sm">
                            Untuk: {{ $user->name }} ({{ $user->email }})
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Form -->
            <form action="{{ route('admin.users.change-password', $user->id) }}" method="POST" class="p-6">
                @csrf
                
                <div class="space-y-6">
                    <!-- Informasi -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i data-lucide="shield" class="w-5 h-5 text-blue-600 mr-3 mt-0.5"></i>
                            <div>
                                <p class="text-sm font-medium text-blue-800 mb-1">Administrator Action</p>
                                <p class="text-sm text-blue-700">
                                    Anda sebagai admin dapat mengganti password user. 
                                    Password baru akan langsung aktif dan user dapat login dengan password baru.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Password Baru -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required
                               minlength="8"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <div class="mt-2 space-y-1">
                            <p class="text-xs text-gray-500 flex items-center">
                                <i data-lucide="check" class="w-3 h-3 mr-1"></i>
                                Minimal 8 karakter
                            </p>
                            <p class="text-xs text-gray-500 flex items-center">
                                <i data-lucide="check" class="w-3 h-3 mr-1"></i>
                                Kombinasi huruf dan angka lebih aman
                            </p>
                        </div>
                    </div>
                    
                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required
                               minlength="8"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Ulangi password baru">
                    </div>
                    
                    <!-- Password Generator (Optional) -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-800 mb-1">Generate Password Otomatis</p>
                                <p class="text-xs text-gray-600">Klik untuk generate password acak yang aman</p>
                            </div>
                            <button type="button" 
                                    onclick="generatePassword()"
                                    class="px-3 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors flex items-center">
                                <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
                                Generate
                            </button>
                        </div>
                        <div id="generated-password" class="mt-3 hidden">
                            <p class="text-sm font-medium text-gray-700 mb-1">Password Ter-generate:</p>
                            <div class="flex items-center">
                                <input type="text" 
                                       id="generated-password-input" 
                                       readonly
                                       class="flex-1 px-3 py-2 bg-white border border-gray-300 rounded-l-lg text-sm font-mono">
                                <button type="button" 
                                        onclick="copyGeneratedPassword()"
                                        class="px-3 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 transition-colors">
                                    <i data-lucide="copy" class="w-4 h-4"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Klik tombol copy, lalu paste ke field password di atas.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Form -->
                <div class="mt-8 pt-6 border-t border-gray-200 flex justify-between">
                    <a href="{{ route('admin.users.show', $user->id) }}"
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium flex items-center">
                        <i data-lucide="key" class="w-5 h-5 mr-2"></i>
                        Ganti Password
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Reset Password ke Default -->
        <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Reset Password ke Default</h3>
                <p class="text-gray-600 text-sm mb-4">
                    Reset password user ke password default sistem. 
                    Cocok untuk user yang lupa password dan meminta reset.
                </p>
                <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Reset password {{ $user->name }} ke password default?')"
                            class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                        <i data-lucide="refresh-cw" class="w-5 h-5 mr-2"></i>
                        Reset ke Password Default
                    </button>
                </form>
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
    
    function generatePassword() {
        const length = 12;
        const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
        let password = "";
        
        for (let i = 0; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }
        
        const generatedDiv = document.getElementById('generated-password');
        const passwordInput = document.getElementById('generated-password-input');
        const mainPasswordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        
        passwordInput.value = password;
        generatedDiv.classList.remove('hidden');
        
        // Auto-fill main password fields
        mainPasswordInput.value = password;
        confirmPasswordInput.value = password;
    }
    
    function copyGeneratedPassword() {
        const passwordInput = document.getElementById('generated-password-input');
        passwordInput.select();
        passwordInput.setSelectionRange(0, 99999);
        
        navigator.clipboard.writeText(passwordInput.value).then(() => {
            // Show success message
            const copyButton = passwordInput.nextElementSibling;
            const originalHTML = copyButton.innerHTML;
            copyButton.innerHTML = '<i data-lucide="check" class="w-4 h-4"></i>';
            copyButton.classList.remove('bg-blue-600');
            copyButton.classList.add('bg-green-600');
            
            setTimeout(() => {
                copyButton.innerHTML = originalHTML;
                copyButton.classList.remove('bg-green-600');
                copyButton.classList.add('bg-blue-600');
            }, 2000);
        });
    }
</script>
@endpush