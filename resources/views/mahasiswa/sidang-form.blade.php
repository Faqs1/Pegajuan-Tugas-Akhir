@extends('layouts.mahasiswa')

@section('title', 'Pengajuan Sidang')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <a href="{{ route('mahasiswa.dashboard') }}"
                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium mb-4">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Dashboard
                </a>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Form Pengajuan Sidang
                    {{ $jenisSidang == 'proposal' ? 'Proposal' : 'Hasil' }}</h1>
                <p class="text-gray-600">
                    @if ($jenisSidang == 'proposal')
                        Lengkapi formulir dan upload dokumen persyaratan sidang proposal
                    @else
                        Mengajukan sidang hasil berdasarkan data proposal yang telah diselesaikan
                    @endif
                </p>
            </div>

            <!-- Alert Errors -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-red-500 mr-3 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-sm font-semibold text-red-800 mb-2">Terdapat kesalahan:</h3>
                            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <h3 class="text-sm font-semibold text-green-800 mb-1">Berhasil!</h3>
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Form -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="jenis_sidang" value="{{ $jenisSidang }}">

                    <div class="p-6 sm:p-8">
                        <!-- Info Mahasiswa -->
                        <div
                            class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 mb-8 border-l-4 border-blue-500">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">Informasi Mahasiswa</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Nama Lengkap</p>
                                    <p class="text-base font-semibold text-gray-900">{{ $user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">NIM</p>
                                    <p class="text-base font-semibold text-gray-900">{{ $user->nim }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Program Studi</p>
                                    <p class="text-base font-semibold text-gray-900">
                                        {{ $user->prodi ?? 'Sistem Informasi' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Judul TA -->
                        <div class="mb-6">
                            <label for="judul_ta" class="block text-sm font-bold text-gray-700 mb-2">
                                Judul Tugas Akhir <span class="text-red-500">*</span>
                            </label>
                            <textarea name="judul_ta" id="judul_ta" rows="3" required maxlength="500"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Masukkan judul tugas akhir Anda...">{{ $jenisSidang == 'hasil' && isset($proposalData) ? old('judul_ta', $proposalData->judul_ta) : old('judul_ta') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Maksimal 500 karakter. Pastikan judul jelas dan
                                mencerminkan
                                isi penelitian.</p>
                        </div>

         
                        <!-- Latar Belakang -->
                        <div class="mb-6">
                            <label for="latar_belakang" class="block text-sm font-bold text-gray-700 mb-2">
                                Latar Belakang Penelitian <span class="text-red-500">*</span>
                            </label>
                            <textarea name="latar_belakang" id="latar_belakang" rows="5" required minlength="10"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Jelaskan latar belakang penelitian Anda...">{{ $jenisSidang == 'hasil' && isset($proposalData) ? old('latar_belakang', $proposalData->latar_belakang) : old('latar_belakang') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Minimal 10 karakter. Jelaskan mengapa penelitian ini
                                penting
                                dilakukan.</p>
                        </div>

                        <!-- Metode Penelitian -->
                        <div class="mb-6">
                            <label for="metode_penelitian" class="block text-sm font-bold text-gray-700 mb-2">
                                Metode Penelitian <span class="text-red-500">*</span>
                            </label>
                            <textarea name="metode_penelitian" id="metode_penelitian" rows="5" required minlength="10"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Jelaskan metode penelitian yang akan digunakan...">{{ $jenisSidang == 'hasil' && isset($proposalData) ? old('metode_penelitian', $proposalData->metode_penelitian) : old('metode_penelitian') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Minimal 10 karakter. Jelaskan metode, alat, dan teknik
                                yang
                                akan digunakan dalam penelitian.</p>
                        </div>

                        <!-- Lab -->
                        <div class="mb-6">
                            <label for="lab" class="block text-sm font-bold text-gray-700 mb-2">
                                Laboratorium <span class="text-red-500">*</span>
                            </label>
                            <select name="lab" id="lab" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white">
                                <option value="">-- Pilih Laboratorium --</option>
                                @foreach (['Striker', 'Seigo', 'Desepticon'] as $lab)
                                    <option value="{{ $lab }}"
                                        {{ ($jenisSidang == 'hasil' && isset($proposalData) && $proposalData->lab == $lab) || old('lab') == $lab ? 'selected' : '' }}>
                                        Lab {{ $lab }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dosen Pembimbing -->
                        <div
                            class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-6 mb-8 border-l-4 border-purple-500">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">Dosen Pembimbing</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Dosen Pembimbing 1 -->
                                <div>
                                    <label for="dosen_pem1" class="block text-sm font-bold text-gray-700 mb-2">
                                        Dosen Pembimbing 1 <span class="text-red-500">*</span>
                                    </label>
                                    <select name="dosen_pem1" id="dosen_pem1" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all bg-white">
                                        <option value="">-- Pilih Dosen Pembimbing 1 --</option>
                                        @foreach ($dosens ?? [] as $dosen)
                                            <option value="{{ $dosen->nama }}"
                                                {{ ($jenisSidang == 'hasil' && isset($proposalData) && $proposalData->dosen_pem1 == $dosen->nama) || old('dosen_pemb1') == $dosen->nama ? 'selected' : '' }}>
                                                {{ $dosen->nama }} - {{ $dosen->nip }}
                                             
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Dosen Pembimbing 2 -->
                                <div>
                                    <label for="dosen_pem2" class="block text-sm font-bold text-gray-700 mb-2">
                                        Dosen Pembimbing 2 <span class="text-gray-500 text-sm">(Opsional)</span>
                                    </label>
                                    <select name="dosen_pem2" id="dosen_pem2"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all bg-white">
                                        <option value="">-- Pilih Dosen Pembimbing 2 --</option>
                                        <option value="">Tanpa Pembimbing 2</option>
                                        @foreach ($dosens ?? [] as $dosen)
                                            <option value="{{ $dosen->nama }}"
                                                {{ ($jenisSidang == 'hasil' && isset($proposalData) && $proposalData->dosen_pem2 == $dosen->nama) || old('dosen_pem2') == $dosen->nama ? 'selected' : '' }}>
                                                {{ $dosen->nama }} - {{ $dosen->nip }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                                <p class="text-sm text-blue-700">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Pastikan sudah berkonsultasi dengan dosen pembimbing sebelum mengajukan sidang
                                </p>
                            </div>
                        </div>

                        <!-- Dokumen Upload Section (Hanya untuk Proposal) -->

                        <!-- Dokumen Upload Section (Hanya untuk Proposal) -->
                        @if ($jenisSidang == 'proposal')
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-900 mb-4">
                                    Dokumen Persyaratan Sidang Proposal
                                </h3>
                                <p class="text-gray-600 mb-6">
                                    Upload semua dokumen persyaratan dalam format yang ditentukan.
                                    <span class="text-red-500">Maksimal 5MB per file.</span>
                                </p>

                                <!-- Draft Proposal -->
                                <div class="mb-6">
                                    <label for="draft_proposal" class="block text-sm font-bold text-gray-700 mb-2">
                                        Draft Proposal Tugas Akhir <span class="text-red-500">*</span>
                                    </label>
                                    <p class="text-sm text-gray-600 mb-2">Format: PDF | Menggunakan template resmi |
                                        Minimal 30 halaman</p>
                                    <input type="file" name="draft_proposal" id="draft_proposal" accept=".pdf"
                                        required
                                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>

                                <!-- KHS 100 SKS -->
                                <div class="mb-6">
                                    <label for="khs_100_sks" class="block text-sm font-bold text-gray-700 mb-2">
                                        Kartu Hasil Studi (KHS) <span class="text-red-500">*</span>
                                    </label>
                                    <p class="text-sm text-gray-600 mb-2">Format: PDF/JPG/PNG | Minimal 100 SKS</p>
                                    <input type="file" name="khs_100_sks" id="khs_100_sks"
                                        accept=".pdf,.jpg,.jpeg,.png" required
                                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>

                                <!-- KHS Metodologi Penelitian -->
                                <div class="mb-6">
                                    <label for="khs_metodologi" class="block text-sm font-bold text-gray-700 mb-2">
                                        KHS Metodologi Penelitian <span class="text-red-500">*</span>
                                    </label>
                                    <p class="text-sm text-gray-600 mb-2">Format: PDF | Sedang mengambil/menempuh</p>
                                    <input type="file" name="khs_metodologi" id="khs_metodologi" accept=".pdf"
                                        required
                                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>

                                <!-- Lembar Bimbingan -->
                                <div class="mb-6">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">
                                        Lembar Bimbingan Dosen Pembimbing <span class="text-red-500">*</span>
                                    </label>
                                    <p class="text-sm text-gray-600 mb-2">Format: PDF | Minimal 3 kali bimbingan per
                                        pembimbing</p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="bimbingan_pembimbing1"
                                                class="block text-sm font-medium text-gray-700 mb-2">
                                                Dosen Pembimbing 1
                                            </label>
                                            <input type="file" name="bimbingan_pembimbing1" id="bimbingan_pembimbing1"
                                                accept=".pdf" required
                                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                        </div>
                                        <div>
                                            <label for="bimbingan_pembimbing2"
                                                class="block text-sm font-medium text-gray-700 mb-2">
                                                Dosen Pembimbing 2 <span class="text-gray-500 text-xs">(Opsional)</span>
                                            </label>
                                            <input type="file" name="bimbingan_pembimbing2" id="bimbingan_pembimbing2"
                                                accept=".pdf"
                                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                        </div>
                                    </div>
                                </div>

                                <!-- Sertifikat EPrT -->
                                <div class="mb-6">
                                    <label for="sertifikat_ept" class="block text-sm font-bold text-gray-700 mb-2">
                                        Sertifikat English Proficiency Test (EPrT) <span class="text-red-500">*</span>
                                    </label>
                                    <p class="text-sm text-gray-600 mb-2">Format: PDF | Minimal skor 450 | Maksimal 2 tahun
                                        berlaku</p>
                                    <input type="file" name="sertifikat_ept" id="sertifikat_ept" accept=".pdf"
                                        required
                                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>

                                <!-- Capture iGracias Sidang Tingkat 1 -->
                                <div class="mb-6">
                                    <label for="sidang_tingkat1" class="block text-sm font-bold text-gray-700 mb-2">
                                        Hasil Sidang Tingkat 1 (iGracias) <span class="text-red-500">*</span>
                                    </label>
                                    <p class="text-sm text-gray-600 mb-2">Format: JPG/PNG/PDF | Status: Lulus</p>
                                    <input type="file" name="sidang_tingkat1" id="sidang_tingkat1"
                                        accept=".jpg,.jpeg,.png,.pdf" required
                                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>

                                <!-- Dokumen Tambahan -->
                                <div class="mb-6">
                                    <label for="dokumen_tambahan" class="block text-sm font-bold text-gray-700 mb-2">
                                        Dokumen Tambahan (Opsional)
                                    </label>
                                    <p class="text-sm text-gray-600 mb-2">Format: PDF/JPG/PNG | Maks. 3 file | Maks. 5MB
                                        per file</p>
                                    <input type="file" name="dokumen_tambahan[]" id="dokumen_tambahan" multiple
                                        accept=".pdf,.jpg,.jpeg,.png"
                                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>
                            </div>
                        @else
                            <!-- Untuk sidang hasil, tambahkan info -->
                            <div class="mb-8 p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-blue-500 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <h4 class="font-bold text-blue-800">Informasi Dokumen Sidang Hasil</h4>
                                        <p class="text-sm text-blue-700 mt-1">
                                            Untuk sidang hasil, dokumen akan diupload setelah pengajuan diterima dan
                                            menunggu instruksi lebih lanjut.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!-- Tombol Submit -->
                        <div class="flex justify-end pt-6 border-t border-gray-200">
                            <button type="submit"
                                class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all flex items-center shadow-lg">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                Ajukan Sidang {{ $jenisSidang == 'proposal' ? 'Proposal' : 'Hasil' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Info Requirements -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Informasi Penting</h3>
                        <p class="text-sm text-gray-600">Pastikan Anda memahami ketentuan berikut:</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-blue-50 rounded-lg">
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 text-blue-600 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h4 class="font-semibold text-gray-900">Proses Verifikasi</h4>
                        </div>
                        <p class="text-sm text-gray-700">
                            Pengajuan akan diverifikasi oleh admin dalam 3-5 hari kerja. Anda akan menerima notifikasi via
                            email.
                        </p>
                    </div>

                    <div class="p-4 bg-green-50 rounded-lg">
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <h4 class="font-semibold text-gray-900">Jadwal Sidang</h4>
                        </div>
                        <p class="text-sm text-gray-700">
                            @if ($jenisSidang == 'proposal')
                                Jadwal akan ditentukan oleh sistem berdasarkan kesesuaian bidang dan ketersediaan dosen
                                penguji.
                            @else
                                Jadwal akan mengikuti pola sidang proposal dengan penyesuaian waktu.
                            @endif
                        </p>
                    </div>

                    <div class="p-4 bg-yellow-50 rounded-lg">
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 text-yellow-600 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h4 class="font-semibold text-gray-900">Dokumen Persyaratan</h4>
                        </div>
                        <p class="text-sm text-gray-700">
                            Pastikan semua dokumen sudah sesuai format dan terbaca jelas. Dokumen yang tidak memenuhi syarat
                            akan ditolak.
                        </p>
                    </div>

                    <div class="p-4 bg-purple-50 rounded-lg">
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 text-purple-600 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <h4 class="font-semibold text-gray-900">Dosen Penguji</h4>
                        </div>
                        <p class="text-sm text-gray-700">
                            Sistem akan menentukan dosen penguji berdasarkan kesesuaian bidang penelitian dengan keahlian
                            dosen.
                        </p>
                    </div>
                </div>

                @if ($jenisSidang == 'proposal')
                    <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border-l-4 border-blue-500">
                        <p class="text-sm text-blue-800 font-medium">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.282 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            <strong>Perhatian:</strong> Setelah menyelesaikan sidang proposal, Anda dapat mengajukan sidang
                            hasil
                            melalui menu yang sama.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
<!-- JavaScript untuk toggle custom input -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bidangSelect = document.getElementById('bidang_keahlian');
        const customContainer = document.getElementById('custom_bidang_container');
        const customInput = document.getElementById('custom_bidang_keahlian');
        const hiddenInput = document.createElement('input');

        hiddenInput.type = 'hidden';
        hiddenInput.name = 'bidang_keahlian_final';
        hiddenInput.value = '';
        document.querySelector('form').appendChild(hiddenInput);

        function updateBidangKeahlian() {
            const selectedValue = bidangSelect.value;
            const customValue = customInput.value.trim();

            if (selectedValue === 'Lainnya' && customValue) {
                hiddenInput.value = customValue;
                customContainer.classList.remove('hidden');
            } else if (selectedValue === 'Lainnya') {
                customContainer.classList.remove('hidden');
                hiddenInput.value = '';
            } else {
                customContainer.classList.add('hidden');
                hiddenInput.value = selectedValue;
            }
        }

        bidangSelect.addEventListener('change', updateBidangKeahlian);
        customInput.addEventListener('input', updateBidangKeahlian);

        // Inisialisasi awal
        updateBidangKeahlian();
    });
</script>
