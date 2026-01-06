@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">Daftar sebagai Dosen</h2>
        <form method="POST" action="{{ route('dosen.register') }}">
            @csrf
            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" required class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label for="nip" class="block text-sm font-medium">NIP (Opsional)</label>
                <input type="text" name="nip" id="nip" class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium">Email</label>
                <input type="email" name="email" id="email" required class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium">Password</label>
                <input type="password" name="password" id="password" required minlength="6" class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full p-2 border rounded">
            </div>
             <div class="mb-6">
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-2">Role *</label>
                    <select id="role" name="role" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="" disabled selected>-- Pilih Role --</option>
                        <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            <div class="mb-4">
                <label for="lab_dosen" class="block text-sm font-medium">Lab Dosen</label>
                <select name="lab_dosen" id="lab_dosen" required class="w-full p-2 border rounded">
                    <option value="">Pilih Lab</option>
                    <option value="Striker">Striker</option>
                    <option value="Desepticon">Desepticon</option>
                    <option value="Seigo">Seigo</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-green-500 text-white py-2 rounded">Daftar</button>
        </form>
        <p class="mt-4 text-center">
            Sudah punya akun? <a href="{{ route('dosen.login') }}" class="text-blue-500">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
