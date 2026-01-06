<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengajuan Sidang TA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">SISTEM PENGAJUAN SIDANG TA</h1>
                <p class="text-gray-600 mt-2">Masuk ke akun Anda</p>
            </div>

            @if(session('error'))
                <div class="p-4 mb-6 rounded-lg bg-red-100 text-red-800 font-medium border-l-4 border-red-500">
                    ❌ {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="p-4 mb-6 rounded-lg bg-green-100 text-green-800 font-medium border-l-4 border-green-500">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-6">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email atau Username *
                    </label>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-150"
                           placeholder="Masukkan email, NIM, atau NIP">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password *</label>
    
    <div class="relative">
        <input type="password" 
               id="password" 
               name="password" 
               required
               value="{{ old('password') }}"
               class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-150
                      @error('password') border-red-500 @else border-gray-300 @enderror"
               placeholder="Masukkan password minimal 6 karakter">
        
        <!-- Show/Hide Password Toggle -->
        <button type="button" 
                onclick="togglePasswordVisibility()"
                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                tabindex="-1">
            <i data-lucide="eye" id="passwordToggleIcon" class="w-5 h-5"></i>
        </button>
    </div>
    
    @error('password')
        <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-lg flex items-start">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mr-2 flex-shrink-0 mt-0.5"></i>
            <div>
                <p class="text-red-800 font-medium">Password Salah</p>
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
                @if(str_contains($message, 'salah'))
                <p class="text-red-600 text-xs mt-2">
                    <i data-lucide="help-circle" class="w-3 h-3 inline mr-1"></i>
                    Periksa kembali CAPS LOCK dan pastikan password benar.
                </p>
                @endif
            </div>
        </div>
    @enderror
    
    <!-- Password Strength Indicator (Optional) -->
    <div class="mt-2 hidden" id="passwordStrength">
        <div class="h-1 bg-gray-200 rounded-full overflow-hidden">
            <div class="h-full bg-gray-400 w-0" id="passwordStrengthBar"></div>
        </div>
        <p class="text-xs text-gray-500 mt-1" id="passwordStrengthText"></p>
    </div>
</div>


                <button type="submit"
                        class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50 transition duration-150 transform hover:scale-[1.02]">
                    LOGIN
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Mahasiswa belum punya akun?
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-bold">
                        Daftar disini
                    </a>
                </p>
            </div>

            <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                <p class="text-xs text-blue-800 text-center">
                    <strong>Info Login:</strong><br>
                    <strong>Mahasiswa:</strong> Gunakan <strong>NIM</strong> atau <strong>Email</strong><br>
                    <strong>Dosen:</strong> Gunakan <strong>NIP</strong> atau <strong>Email</strong><br>
                    <strong>Admin:</strong> Gunakan <strong>Email</strong>
                </p>
            </div>
        </div>
    </div>
    @push('scripts')
<script>
    // Toggle password visibility
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('passwordToggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            passwordInput.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        
        // Update Lucide icon
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }
    
    // Real-time password validation (optional)
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthDiv = document.getElementById('passwordStrength');
        const strengthBar = document.getElementById('passwordStrengthBar');
        const strengthText = document.getElementById('passwordStrengthText');
        
        if (password.length === 0) {
            strengthDiv.classList.add('hidden');
            return;
        }
        
        strengthDiv.classList.remove('hidden');
        
        let strength = 0;
        let color = 'gray';
        let text = '';
        
        // Check password strength
        if (password.length < 6) {
            strength = 25;
            color = 'red';
            text = 'Sangat lemah';
        } else if (password.length < 8) {
            strength = 50;
            color = 'orange';
            text = 'Lemah';
        } else if (/[A-Z]/.test(password) && /[0-9]/.test(password)) {
            strength = 75;
            color = 'yellow';
            text = 'Cukup';
        } else if (/[A-Z]/.test(password) && /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) {
            strength = 100;
            color = 'green';
            text = 'Kuat';
        } else {
            strength = 50;
            color = 'orange';
            text = 'Lemah';
        }
        
        strengthBar.style.width = strength + '%';
        strengthBar.className = `h-full bg-${color}-500`;
        strengthText.textContent = `Kekuatan password: ${text}`;
        strengthText.className = `text-xs text-${color}-600 mt-1`;
    });
</script>
@endpush
</body>
</html>
