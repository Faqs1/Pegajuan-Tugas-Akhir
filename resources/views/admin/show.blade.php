@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 sm:p-8">
        <!-- START HEADER -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Detail Pengajuan Sidang</h1>
                    <p class="text-gray-600 mt-1">Informasi lengkap pengajuan sidang tugas akhir</p>
                </div>
                <a href="{{ route('admin.pengajuan.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    {{-- END HEADER --}}

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center"
                role="alert">
                <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center" role="alert">
                <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif


{{-- START INFORMASI MAHASISWA --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri - Informasi Mahasiswa & Jadwal -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Informasi Mahasiswa -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-blue-600 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white flex items-center">
                            <i data-lucide="user" class="w-5 h-5 mr-2"></i>
                            Informasi Mahasiswa
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Nama Mahasiswa</label>
                                <p class="mt-1 text-sm text-gray-900 font-semibold">{{ $pengajuan->user->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">NIM</label>
                                <p class="mt-1 text-sm text-gray-900 font-semibold">{{ $pengajuan->nim }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Laboratorium</label>
                                <p class="mt-1 text-sm text-gray-900 font-semibold">{{ $pengajuan->lab }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Status Pengajuan</label>
                                <span class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($pengajuan->status == 'diajukan') bg-yellow-100 text-yellow-800
                                    @elseif($pengajuan->status == 'menunggu_persetujuan') bg-blue-100 text-blue-800
                                    @elseif($pengajuan->status == 'diterima') bg-green-100 text-green-800
                                    @elseif(in_array($pengajuan->status, ['ditolak', 'ditolak_penguji_1', 'ditolak_penguji_2'])) bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $pengajuan->status_text }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
{{-- END INFORMASI MAHASISWA --}}

                <!-- ============ BAGIAN DOKUMEN ============ -->
                {{-- <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-green-600 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white flex items-center">
                                <i data-lucide="file-text" class="w-5 h-5 mr-2"></i>
                                Dokumen Pengajuan
                            </h2>
                            <div class="flex items-center space-x-2">
                                @if($pengajuan->dokumen_diverifikasi)
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">
                                    <i data-lucide="check-circle" class="w-3 h-3 mr-1"></i>
                                    Terverifikasi
                                </span>
                                @endif
                                <span class="text-white text-sm">
                                    {{ $pengajuan->jumlah_dokumen }} Dokumen
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <!-- Status Kelengkapan -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">Kelengkapan Dokumen</span>
                                <span class="text-sm font-semibold 
                                    @if($pengajuan->dokumen_lengkap) text-green-600
                                    @else text-yellow-600 @endif">
                                    @if($pengajuan->dokumen_lengkap) ✅ Lengkap
                                    @else ⚠ Belum Lengkap @endif
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" 
                                     style="width: {{ ($pengajuan->jumlah_dokumen/8)*100 }}%"></div>
                            </div>
                        </div>

                        <!-- List Dokumen -->
                     
                        <!-- Catatan Admin -->
                        @if($pengajuan->catatan_dokumen)
                        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i data-lucide="message-square" class="w-5 h-5 text-yellow-600 mr-2"></i>
                                <h4 class="font-medium text-yellow-800">Catatan Dokumen</h4>
                            </div>
                            <p class="text-sm text-yellow-700">{{ $pengajuan->catatan_dokumen }}</p>
                        </div>
                        @endif

                        <!-- Form Verifikasi Dokumen -->
                        @if(!$pengajuan->dokumen_diverifikasi && $pengajuan->dokumen_lengkap)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <form action="#" method="POST">
                                @csrf
                                @method('PATCH')
                                
                                <div class="mb-4">
                                    <label for="catatan_dokumen" class="block text-sm font-medium text-gray-700 mb-2">
                                        Catatan Verifikasi (Opsional)
                                    </label>
                                    <textarea name="catatan_dokumen" id="catatan_dokumen" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                              placeholder="Berikan catatan jika ada..."></textarea>
                                </div>
                                
                                <div class="flex space-x-3">
                                    <button type="button" onclick="showRejectDokumenModal()"
                                            class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                        <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                                        Tolak Dokumen
                                    </button>
                                    <button type="submit"
                                            class="flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                        <i data-lucide="check" class="w-4 h-4 mr-2"></i>
                                        Verifikasi Dokumen
                                    </button>
                                </div>
                            </form>
                        </div>
                        @endif
                    </div>
                </div> --}}
                
                <!-- ============ END BAGIAN DOKUMEN ============ -->

                <!-- START INFO SIDANG PROPOSAL -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-green-600 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white flex items-center">
                            <i data-lucide="file-text" class="w-5 h-5 mr-2"></i>
                            Informasi Tugas Akhir
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-500">Judul Tugas Akhir</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $pengajuan->judul_ta }}</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Dosen Pembimbing 1</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $pengajuan->dosen_pem1 }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Dosen Pembimbing 2</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $pengajuan->dosen_pem2 ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jadwal Sidang -->
                @if ($pengajuan->tanggal_ujian)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-purple-600 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center">
                                <i data-lucide="calendar" class="w-5 h-5 mr-2"></i>
                                Jadwal Sidang
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="bg-purple-100 p-3 rounded-lg">
                                        <i data-lucide="calendar" class="w-8 h-8 text-purple-600 mx-auto mb-2"></i>
                                        <p class="text-sm text-gray-500">Tanggal</p>
                                        <p class="text-lg font-semibold text-gray-900">
                                            {{ \Carbon\Carbon::parse($pengajuan->tanggal_ujian)->format('d F Y') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="bg-blue-100 p-3 rounded-lg">
                                        <i data-lucide="clock" class="w-8 h-8 text-blue-600 mx-auto mb-2"></i>
                                        <p class="text-sm text-gray-500">Waktu</p>
                                        <p class="text-lg font-semibold text-gray-900">
                                            {{ \Carbon\Carbon::parse($pengajuan->waktu)->format('H:i') }} WIB
                                        </p>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="bg-green-100 p-3 rounded-lg">
                                        <i data-lucide="map-pin" class="w-8 h-8 text-green-600 mx-auto mb-2"></i>
                                        <p class="text-sm text-gray-500">Ruangan</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $pengajuan->ruangan }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan - Dosen Penguji & Aksi -->
            <div class="space-y-6">
                <!-- Dosen Penguji 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-orange-600 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white flex items-center">
                            <i data-lucide="user-check" class="w-5 h-5 mr-2"></i>
                            Dosen Penguji 1
                        </h2>
                    </div>
                    <div class="p-6">
                        @if($pengajuan->dosenPenguji1)
                            <div class="text-center">
                                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="user" class="w-8 h-8 text-orange-600"></i>
                                </div>
                                <h3 class="font-semibold text-gray-900">{{ $pengajuan->dosenPenguji1->nama }}</h3>
                                <p class="text-sm text-gray-500 mb-3">{{ $pengajuan->dosenPenguji1->nip }}</p>

                                <!-- Status Approval -->
                                <div class="mb-3">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        @if($pengajuan->approval_dosen_1 == 'approved') bg-green-100 text-green-800
                                        @elseif($pengajuan->approval_dosen_1 == 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($pengajuan->approval_dosen_1 ?? 'pending') }}
                                    </span>
                                </div>

                                <!-- Alasan Penolakan -->
                                @if($pengajuan->approval_dosen_1 == 'rejected' && $pengajuan->rejection_reason_dosen_1)
                                    <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                        <p class="text-sm font-medium text-red-800">Alasan Penolakan:</p>
                                        <p class="text-sm text-red-600 mt-1">{{ $pengajuan->rejection_reason_dosen_1 }}</p>
                                    </div>
                                @endif

                                <!-- Info jika ditolak oleh penguji 1 -->
                                @if($pengajuan->status == 'ditolak_penguji_1')
                                    <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                        <p class="text-sm font-medium text-red-800">Status: Ditolak oleh Penguji 1</p>
                                        <p class="text-xs text-red-500 mt-2">Pengajuan ini ditolak oleh Dosen Penguji 1</p>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-gray-500 text-center">Belum ditentukan</p>
                        @endif
                    </div>
                </div>

                <!-- Dosen Penguji 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-indigo-600 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white flex items-center">
                            <i data-lucide="user-check" class="w-5 h-5 mr-2"></i>
                            Dosen Penguji 2
                        </h2>
                    </div>
                    <div class="p-6">
                        @if($pengajuan->dosenPenguji2)
                            <div class="text-center">
                                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="user" class="w-8 h-8 text-indigo-600"></i>
                                </div>
                                <h3 class="font-semibold text-gray-900">{{ $pengajuan->dosenPenguji2->nama }}</h3>
                                <p class="text-sm text-gray-500 mb-3">{{ $pengajuan->dosenPenguji2->nip }}</p>

                                <!-- Status Approval -->
                                <div class="mb-3">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        @if($pengajuan->approval_dosen_2 == 'approved') bg-green-100 text-green-800
                                        @elseif($pengajuan->approval_dosen_2 == 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($pengajuan->approval_dosen_2 ?? 'pending') }}
                                    </span>
                                </div>

                                <!-- Alasan Penolakan -->
                                @if($pengajuan->approval_dosen_2 == 'rejected' && $pengajuan->rejection_reason_dosen_2)
                                    <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                        <p class="text-sm font-medium text-red-800">Alasan Penolakan:</p>
                                        <p class="text-sm text-red-600 mt-1">{{ $pengajuan->rejection_reason_dosen_2 }}</p>
                                    </div>
                                @endif

                                <!-- Info jika ditolak oleh penguji 2 -->
                                @if($pengajuan->status == 'ditolak_penguji_2')
                                    <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                        <p class="text-sm font-medium text-red-800">Status: Ditolak oleh Penguji 2</p>
                                        <p class="text-xs text-red-500 mt-2">Pengajuan ini ditolak oleh Dosen Penguji 2</p>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-gray-500 text-center">Belum ditentukan</p>
                        @endif
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-blue-600 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white flex items-center">
                            <i data-lucide="settings" class="w-5 h-5 mr-2"></i>
                            Aksi
                        </h2>
                    </div>
                    <div class="p-6 space-y-3">
                        <!-- Tombol Plotting -->
                        @if ($pengajuan->status == 'diajukan' && $pengajuan->dokumen_diverifikasi)
                            <a href="{{ route('admin.pengajuan.plotting.form', $pengajuan->id) }}"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                <i data-lucide="calendar-plus" class="w-4 h-4 mr-2"></i>
                                Plotting Jadwal
                            </a>
                        @endif

                        <!-- Tombol Reset ke Baru (jika ditolak dosen) -->
                        @if (in_array($pengajuan->status, ['ditolak_penguji_1', 'ditolak_penguji_2']))
                            <form action="{{ route('admin.pengajuan.reset-to-new', $pengajuan->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        onclick="return confirm('Kembalikan status pengajuan ke "Baru" untuk plotting ulang?')"
                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                                    <i data-lucide="refresh-ccw" class="w-4 h-4 mr-2"></i>
                                    Reset ke Baru
                                </button>
                            </form>
                        @endif

                        <!-- Tombol Reschedule (jika status ditolak admin) -->
                        @if ($pengajuan->status == 'ditolak')
                            <a href="{{ route('admin.pengajuan.reschedule-form', $pengajuan->id) }}"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors duration-200">
                                <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
                                Reschedule Jadwal
                            </a>
                        @endif

                        <!-- Update Status Form -->
                        <form action="{{ route('admin.pengajuan.update-status', $pengajuan->id) }}" method="POST" class="space-y-2">
                            @csrf
                            @method('PATCH')
                            @if ($pengajuan->status == 'diajukan')
                                <button type="button" onclick="openRejectModal()"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors duration-200">
                                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                                    Tolak Pengajuan
                                </button>
                            @endif
                        </form>

                        <!-- Delete Button -->
                        @if ($pengajuan->status == 'diajukan')
                            <form action="{{ route('admin.pengajuan.destroy', $pengajuan->id) }}" method="POST"
                                onsubmit="return confirm('Apakah Anda yakin menghapus pengajuan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors duration-200">
                                    <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i>
                                    Hapus Pengajuan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
{{-- END INFORMASI JADWAL SIDANG SKRIPSI --}}
  
  <!-- ============ MODAL METADATA DOKUMEN ============ -->
{{-- <div id="metadataModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 id="metadataTitle" class="text-xl font-bold text-gray-800"></h3>
                <button onclick="closeMetadataModal()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            
            <!-- Metadata Content -->
            <div id="metadataContent" class="space-y-4 mb-6">
                <!-- Data akan diisi via JavaScript -->
            </div>
            
            <!-- Checklist Persyaratan -->
            <div id="requirementsSection" class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg hidden">
                <h4 class="font-medium text-blue-800 mb-3 flex items-center">
                    <i data-lucide="check-square" class="w-4 h-4 mr-2"></i>
                    Checklist Persyaratan Dokumen Ini:
                </h4>
                <div id="requirementsList" class="space-y-2 text-sm text-blue-700">
                    <!-- Checklist akan diisi -->
                </div>
            </div>
            
            <!-- Form Catatan Verifikasi -->
            <div id="verificationForm" class="hidden">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan Verifikasi (Opsional)
                    </label>
                    <textarea id="verificationNote" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Berikan catatan jika ada..."></textarea>
                </div>
                
                <div class="flex space-x-3">
                    <button type="button" onclick="showRejectVerificationModal()"
                        class="flex-1 px-4 py-2 bg-red-100 text-red-700 font-medium rounded-lg hover:bg-red-200 transition-colors">
                        <i data-lucide="x" class="w-4 h-4 mr-2 inline"></i>
                        Tolak
                    </button>
                    <button type="button" onclick="submitVerification()"
                        class="flex-1 px-4 py-2 bg-green-100 text-green-700 font-medium rounded-lg hover:bg-green-200 transition-colors">
                        <i data-lucide="check" class="w-4 h-4 mr-2 inline"></i>
                        Setujui
                    </button>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div id="actionButtons" class="flex space-x-3 pt-4 border-t border-gray-200">
                <button onclick="closeMetadataModal()"
                        class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Tutup
                </button>
                <a id="downloadBtn" href="#" target="_blank"
                   class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center">
                    <i data-lucide="download" class="w-4 h-4 mr-2"></i>
                    Download
                </a>
            </div>
        </div>
    </div>
</div> --}}

<!-- Modal Tolak Verifikasi -->
{{-- <div id="rejectVerificationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">Tolak Verifikasi Dokumen</h3>
                <button onclick="closeRejectVerificationModal()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea id="rejectionReason" rows="4" required minlength="10" maxlength="500"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Jelaskan alasan penolakan..."></textarea>
                <p class="text-xs text-gray-500 mt-1">Minimal 10 karakter</p>
            </div>

            <div class="flex space-x-3">
                <button type="button" onclick="closeRejectVerificationModal()"
                    class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg">
                    Batal
                </button>
                <button type="button" onclick="submitRejection()"
                    class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg">
                    Tolak Verifikasi
                </button>
            </div>
        </div>
    </div>
</div> --}}

@endsection

@push('styles')
<style>
    #previewModal iframe {
        min-height: 500px;
    }
    .pdf-preview {
        width: 100%;
        height: 600px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
<script>
  
async function showMetadata(dokumenId, title) {
    try {
        currentDokumenId = dokumenId;
        
        // Show loading
        document.getElementById('metadataContent').innerHTML = `
            <div class="text-center py-8">
                <i data-lucide="loader-2" class="w-8 h-8 text-blue-600 animate-spin mx-auto mb-4"></i>
                <p class="text-gray-600">Memuat informasi dokumen...</p>
            </div>
        `;
        
        // Show modal
        document.getElementById('metadataModal').classList.remove('hidden');
        document.getElementById('metadataTitle').textContent = title;
        
        // Ambil data metadata
        const response = await fetch(`/admin/dokumen/${dokumenId}/metadata`);
        if (!response.ok) throw new Error('Gagal mengambil data');
        
        const dokumen = await response.json();
        
        // Tampilkan metadata
        renderMetadata(dokumen);
        
        // Set download button
        document.getElementById('downloadBtn').href = dokumen.url;
        document.getElementById('downloadBtn').download = dokumen.nama_asli;
        
        // Tampilkan checklist jika dokumen belum diverifikasi
        if (!dokumen.terverifikasi) {
            showRequirements(dokumen.jenis_dokumen);
            document.getElementById('verificationForm').classList.remove('hidden');
        }
        
        // Re-initialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('metadataContent').innerHTML = `
            <div class="text-center py-8 text-red-600">
                <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-4"></i>
                <p>Gagal memuat informasi dokumen</p>
                <p class="text-sm text-gray-600 mt-2">${error.message}</p>
            </div>
        `;
    }
}

// Render metadata
function renderMetadata(dokumen) {
    const statusColor = dokumen.terverifikasi ? 'green' : 'yellow';
    const statusIcon = dokumen.terverifikasi ? 'check-circle' : 'clock';
    const statusText = dokumen.terverifikasi ? 'Terverifikasi' : 'Belum Diverifikasi';
    const verifiedDate = dokumen.verified_at ? 
        new Date(dokumen.verified_at).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }) : '-';
    
    document.getElementById('metadataContent').innerHTML = `
        <div class="grid grid-cols-2 gap-4">
            <!-- Nama File -->
            <div class="bg-gray-50 p-3 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Nama File</p>
                <p class="font-medium text-gray-800 truncate" title="${dokumen.nama_asli}">${dokumen.nama_asli}</p>
            </div>
            
            <!-- Jenis File -->
            <div class="bg-gray-50 p-3 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Jenis File</p>
                <p class="font-medium text-gray-800">${dokumen.extension.toUpperCase()}</p>
            </div>
            
            <!-- Ukuran -->
            <div class="bg-gray-50 p-3 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Ukuran File</p>
                <p class="font-medium text-gray-800">${dokumen.formatted_size}</p>
            </div>
            
            <!-- Tipe MIME -->
            <div class="bg-gray-50 p-3 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Tipe File</p>
                <p class="font-medium text-gray-800">${dokumen.mime_type}</p>
            </div>
            
            <!-- Tanggal Upload -->
            <div class="bg-gray-50 p-3 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Tanggal Upload</p>
                <p class="font-medium text-gray-800">${dokumen.created_at_formatted}</p>
            </div>
            
            <!-- Jenis Dokumen -->
            <div class="bg-gray-50 p-3 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Jenis Dokumen</p>
                <p class="font-medium text-gray-800">${dokumen.jenis_label}</p>
            </div>
        </div>
        
        <!-- Status Verifikasi -->
        <div class="mt-4 p-4 bg-${statusColor}-50 border border-${statusColor}-200 rounded-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i data-lucide="${statusIcon}" class="w-5 h-5 text-${statusColor}-600 mr-2"></i>
                    <span class="font-medium text-${statusColor}-800">Status Verifikasi</span>
                </div>
                <span class="px-3 py-1 text-sm font-semibold bg-${statusColor}-100 text-${statusColor}-800 rounded-full">
                    ${statusText}
                </span>
            </div>
            
            ${dokumen.terverifikasi ? `
                <div class="mt-2 text-sm text-${statusColor}-700">
                    <p><strong>Tanggal Verifikasi:</strong> ${verifiedDate}</p>
                    ${dokumen.catatan_verifikasi ? `<p class="mt-1"><strong>Catatan:</strong> ${dokumen.catatan_verifikasi}</p>` : ''}
                </div>
            ` : ''}
        </div>
        
        <!-- Informasi Pengajuan -->
        <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h4 class="font-medium text-blue-800 mb-2">Informasi Pengajuan</h4>
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div>
                    <span class="text-blue-600">Mahasiswa:</span>
                    <p class="font-medium">${dokumen.pengajuan.mahasiswa}</p>
                </div>
                <div>
                    <span class="text-blue-600">NIM:</span>
                    <p class="font-medium">${dokumen.pengajuan.nim}</p>
                </div>
                <div class="col-span-2">
                    <span class="text-blue-600">Judul TA:</span>
                    <p class="font-medium truncate" title="${dokumen.pengajuan.judul_ta}">${dokumen.pengajuan.judul_ta}</p>
                </div>
            </div>
        </div>
    `;
}

// Tampilkan checklist persyaratan
function showRequirements(jenisDokumen) {
    const requirements = getRequirements(jenisDokumen);
    if (!requirements) return;
    
    currentDokumenType = jenisDokumen;
    
    document.getElementById('requirementsSection').classList.remove('hidden');
    
    const list = document.getElementById('requirementsList');
    list.innerHTML = requirements.map(req => `
        <div class="flex items-start">
            <i data-lucide="square" class="w-4 h-4 text-blue-500 mr-2 mt-0.5 flex-shrink-0"></i>
            <span>${req}</span>
        </div>
    `).join('');
}

// Persyaratan berdasarkan jenis dokumen
function getRequirements(jenisDokumen) {
    const requirements = {
        'draft_proposal': [
            'Format file harus PDF',
            'Ukuran maksimal 5MB',
            'Berisi minimal 30 halaman',
            'Memuat bab 1-3 lengkap',
            'Ada daftar pustaka',
            'Sudah disetujui pembimbing'
        ],
        'khs_100_sks': [
            'Format PDF/JPG/PNG',
            'Memuat nilai minimal 100 SKS',
            'IPK minimal 2.75',
            'Tidak ada nilai E',
            'Dilegalisir oleh akademik'
        ],
        'khs_metodologi': [
            'Format file PDF',
            'Menunjukkan nilai Metodologi Penelitian',
            'Nilai minimal C',
            'Semester berjalan sesuai'
        ],
        'bimbingan_pembimbing1': [
            'Format file PDF',
            'Minimal 3 kali bimbingan',
            'Ada tanda tangan pembimbing',
            'Tanggal bimbingan jelas'
        ],
        'bimbingan_pembimbing2': [
            'Format file PDF',
            'Minimal 3 kali bimbingan (jika ada pembimbing 2)',
            'Ada tanda tangan pembimbing',
            'Tanggal bimbingan jelas'
        ],
        'sertifikat_ept': [
            'Format PDF/JPG/PNG',
            'Skor minimal sesuai ketentuan',
            'Sertifikat masih berlaku',
            'Nama mahasiswa jelas terbaca'
        ],
        'sidang_tingkat1': [
            'Format PDF/JPG/PNG',
            'Menunjukkan hasil sidang sebelumnya',
            'Ada rekomendasi dari penguji',
            'Telah direvisi sesuai saran'
        ],
        'dokumen_tambahan': [
            'Format sesuai kebutuhan',
            'Relevan dengan pengajuan',
            'Ukuran wajar'
        ]
    };
    
    return requirements[jenisDokumen] || ['Dokumen harus lengkap dan sesuai'];
}

// Fungsi verifikasi
async function submitVerification() {
    if (!currentDokumenId) return;
    
    const note = document.getElementById('verificationNote').value;
    
    try {
        const response = await fetch(`/admin/dokumen/${currentDokumenId}/verify`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                catatan: note || 'Diverifikasi oleh admin'
            })
        });
        
        if (!response.ok) throw new Error('Gagal memverifikasi');
        
        const result = await response.json();
        
        if (result.success) {
            alert('✅ Dokumen berhasil diverifikasi!');
            closeMetadataModal();
            location.reload(); // Reload untuk update status
        } else {
            throw new Error(result.message);
        }
        
    } catch (error) {
        console.error('Error:', error);
        alert('❌ Gagal memverifikasi: ' + error.message);
    }
}

// Fungsi tolak verifikasi
function showRejectVerificationModal() {
    document.getElementById('rejectVerificationModal').classList.remove('hidden');
}

function closeRejectVerificationModal() {
    document.getElementById('rejectVerificationModal').classList.add('hidden');
    document.getElementById('rejectionReason').value = '';
}

async function submitRejection() {
    const reason = document.getElementById('rejectionReason').value;
    
    if (!reason || reason.length < 10) {
        alert('Alasan penolakan minimal 10 karakter');
        return;
    }
    
    try {
        const response = await fetch(`/admin/dokumen/${currentDokumenId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                catatan: reason
            })
        });
        
        if (!response.ok) throw new Error('Gagal menolak verifikasi');
        
        const result = await response.json();
        
        if (result.success) {
            alert('Verifikasi ditolak dengan catatan.');
            closeRejectVerificationModal();
            closeMetadataModal();
            location.reload();
        }
        
    } catch (error) {
        console.error('Error:', error);
        alert('❌ Gagal menolak verifikasi: ' + error.message);
    }
}

// Fungsi close modal
function closeMetadataModal() {
    document.getElementById('metadataModal').classList.add('hidden');
    document.getElementById('verificationForm').classList.add('hidden');
    document.getElementById('requirementsSection').classList.add('hidden');
    document.getElementById('verificationNote').value = '';
    currentDokumenId = null;
    currentDokumenType = null;
}

// Event listeners untuk modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMetadataModal();
        closeRejectVerificationModal();
    }
});

document.getElementById('metadataModal').addEventListener('click', function(e) {
    if (e.target === this) closeMetadataModal();
});

document.getElementById('rejectVerificationModal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectVerificationModal();
});

    // Fungsi untuk preview dokumen
  // Ganti function previewDokumen dengan ini:
function previewDokumen(url, title) {
    console.log('========== PREVIEW DOKUMEN ==========');
    console.log('Title:', title);
    console.log('URL:', url);
    console.log('URL Type:', typeof url);
    console.log('URL Length:', url ? url.length : 0);
    
    // Validasi URL lebih ketat
    if (!url || url === 'null' || url === 'undefined' || url.trim() === '') {
        alert('URL dokumen tidak valid atau dokumen tidak tersedia');
        console.error('❌ Invalid URL:', url);
        return;
    }
    
    // Coba perbaiki URL jika relatif
    if (url.startsWith('/') && !url.startsWith('//')) {
        const baseUrl = window.location.origin;
        url = baseUrl + url;
        console.log('🔧 URL diperbaiki:', url);
    }
    
    const modal = document.getElementById('previewModal');
    const previewFrame = document.getElementById('previewFrame');
    const previewTitle = document.getElementById('previewTitle');
    const previewError = document.getElementById('previewError');
    const downloadLink = document.getElementById('downloadLink');
    
    if (!modal || !previewFrame) {
        console.error('❌ Modal elements not found');
        alert('Error: Modal preview tidak ditemukan');
        return;
    }
    
    // Set title
    previewTitle.textContent = title;
    
    // Show modal
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Hide error initially
    previewError.classList.add('hidden');
    previewFrame.classList.remove('hidden');
    
    // Set download link
    downloadLink.href = url;
    downloadLink.download = title;
    
    // Coba load preview
    try {
        console.log('🌐 Attempting to load URL...');
        
        // Validasi URL format
        new URL(url); // Ini akan throw error jika URL invalid
        
        // Get file extension
        const urlObj = new URL(url);
        const pathname = urlObj.pathname.toLowerCase();
        const extension = pathname.split('.').pop().split('?')[0];
        
        console.log('📄 File extension:', extension);
        
        // Tentukan tipe file
        const isPdf = extension === 'pdf';
        const isImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(extension);
        const isWord = ['doc', 'docx'].includes(extension);
        const isExcel = ['xls', 'xlsx', 'csv'].includes(extension);
        
        // Clear previous content
        previewFrame.src = 'about:blank';
        
        if (isPdf) {
            console.log('📖 Loading PDF...');
            // Option 1: Direct PDF (browser built-in)
            previewFrame.src = url;
            
            // Option 2: PDF.js (uncomment jika ingin)
            // previewFrame.src = `/pdfjs/web/viewer.html?file=${encodeURIComponent(url)}`;
            
        } else if (isImage) {
            console.log('🖼️ Loading image...');
            previewFrame.src = url;
            
        } else if (isWord || isExcel) {
            console.log('📝 Loading Office document...');
            // Google Docs viewer
            previewFrame.src = `https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true`;
            
        } else {
            console.log('❓ Unsupported file type:', extension);
            showErrorFallback(`Format file .${extension} tidak didukung untuk preview`);
        }
        
        // Tambahkan event listener untuk error di iframe
        previewFrame.onload = function() {
            console.log('✅ Frame loaded successfully');
        };
        
        previewFrame.onerror = function(err) {
            console.error('❌ Frame loading error:', err);
            showErrorFallback('Gagal memuat dokumen. Coba download terlebih dahulu.');
        };
        
    } catch (error) {
        console.error('❌ URL validation error:', error);
        console.error('Problematic URL:', url);
        showErrorFallback('Format URL tidak valid: ' + error.message);
    }
    
    function showErrorFallback(message) {
        console.log('🔄 Showing error fallback:', message);
        
        previewFrame.classList.add('hidden');
        previewError.classList.remove('hidden');
        
        // Update error message
        const errorMsg = previewError.querySelector('p:nth-child(2)');
        if (errorMsg && message) {
            errorMsg.textContent = message;
        }
    }
    
    // Re-initialize Lucide icons
    setTimeout(() => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }, 100);
}
    function closePreviewModal() {
        const modal = document.getElementById('previewModal');
        const previewFrame = document.getElementById('previewFrame');
        
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        
        // Clear iframe source
        previewFrame.src = 'about:blank';
    }
    
    // Modal functions
    function openRejectModal() {
        const modal = document.getElementById('rejectModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }
    
    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        document.getElementById('rejection_reason').value = '';
    }
    
    function showRejectDokumenModal() {
        const modal = document.getElementById('rejectDokumenModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }
    
    function closeRejectDokumenModal() {
        const modal = document.getElementById('rejectDokumenModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        document.getElementById('catatan_penolakan').value = '';
    }
    
    // Close modals on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePreviewModal();
            closeRejectModal();
            closeRejectDokumenModal();
        }
    });
    
    // Close modals when clicking outside
    function setupModalCloseOnClickOutside(modalId, closeFunction) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeFunction();
                }
            });
        }
    }
    
    setupModalCloseOnClickOutside('previewModal', closePreviewModal);
    setupModalCloseOnClickOutside('rejectModal', closeRejectModal);
    setupModalCloseOnClickOutside('rejectDokumenModal', closeRejectDokumenModal);
    
    // Initialize Lucide icons
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
    function previewDokumen(url, title) {
    // Validasi URL
    if (!url || url === 'null' || url === 'undefined') {
        alert('URL dokumen tidak valid atau dokumen tidak tersedia');
        console.error('Invalid URL:', url);
        return;
    }
    
    const modal = document.getElementById('previewModal');
    const previewFrame = document.getElementById('previewFrame');
    const previewTitle = document.getElementById('previewTitle');
    const previewError = document.getElementById('previewError');
    const downloadLink = document.getElementById('downloadLink');
    
    // Set title
    previewTitle.textContent = title;
    
    // Show modal
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Hide error initially
    previewError.classList.add('hidden');
    previewFrame.classList.remove('hidden');
    
    // Set download link
    downloadLink.href = url;
    
    // Cek jika URL valid
    try {
        const urlObj = new URL(url);
        
        // Check file type
        const extension = url.split('.').pop().toLowerCase();
        const isPdf = extension === 'pdf';
        const isImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(extension);
        const isWord = ['doc', 'docx'].includes(extension);
        const isExcel = ['xls', 'xlsx', 'csv'].includes(extension);
        const isText = ['txt', 'text'].includes(extension);
        
        if (isPdf) {
            // Use PDF.js for PDF preview
            previewFrame.src = `/pdf-viewer?file=${encodeURIComponent(url)}&title=${encodeURIComponent(title)}`;
        } else if (isImage) {
            // Direct display for images
            previewFrame.src = url;
        } else if (isWord || isExcel) {
            // Use Google Docs viewer for Office files
            previewFrame.src = `https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true&delay=1000`;
        } else if (isText) {
            // For text files, load via AJAX
            fetch(url)
                .then(response => response.text())
                .then(text => {
                    const blob = new Blob([text], { type: 'text/plain' });
                    const textUrl = URL.createObjectURL(blob);
                    previewFrame.src = textUrl;
                })
                .catch(error => {
                    console.error('Error loading text file:', error);
                    showErrorFallback();
                });
        } else {
            // Show download option for unsupported formats
            showErrorFallback();
        }
    } catch (error) {
        console.error('Invalid URL format:', error);
        showErrorFallback();
    }
    
    function showErrorFallback() {
        previewFrame.classList.add('hidden');
        previewError.classList.remove('hidden');
    }
    
    // Re-initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}
</script>
@endpush