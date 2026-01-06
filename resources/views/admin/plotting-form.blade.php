{{-- plotting-form.blade.php --}}

<!-- Modal Plotting Jadwal -->
<div id="plottingModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-gradient-to-r from-pink-500 to-pink-600 px-6 py-4 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i data-lucide="calendar-plus" class="w-5 h-5 text-pink-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Plotting Jadwal Sidang</h3>
                        <p class="text-pink-100 text-sm">Atur jadwal dan penguji</p>
                    </div>
                </div>
                <button onclick="closePlottingModal()"
                    class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded-lg transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <form id="plottingForm" action="{{ route('admin.pengajuan.plotting') }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" id="pengajuan_id" name="pengajuan_id" value="">

            <!-- Informasi Mahasiswa -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-4 mb-6">
                <h4 class="text-sm font-bold text-blue-900 mb-3 flex items-center">
                    <i data-lucide="user" class="w-4 h-4 mr-2"></i>
                    Informasi Mahasiswa
                </h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-blue-700 font-medium">Nama:</span>
                        <span id="modal_nama" class="text-gray-900 font-semibold">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-blue-700 font-medium">NIM:</span>
                        <span id="modal_nim" class="text-gray-900 font-semibold">-</span>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-blue-200">
                    <p class="text-blue-700 font-medium text-xs mb-1">Judul TA:</p>
                    <p id="modal_judul" class="text-gray-900 text-sm italic leading-relaxed">-</p>
                </div>
            </div>

            <!-- Form Fields -->
            <div class="space-y-4">
                <!-- Tanggal -->
                <div>
                    <label for="tanggal_ujian" class="block text-sm font-bold text-gray-700 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_ujian" id="tanggal_ujian" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all">
                </div>

                <!-- Waktu -->
                <div>
                    <label for="waktu" class="block text-sm font-bold text-gray-700 mb-2">
                        Waktu <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="waktu" id="waktu" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all">
                </div>

                <!-- Ruangan Sidang -->
                <div>
                    <label for="ruangan" class="block text-sm font-bold text-gray-700 mb-2">
                        Ruangan Sidang <span class="text-red-500">*</span>
                    </label>
                    <select name="ruangan" id="ruangan" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all appearance-none bg-white">
                        <option value="">Pilih Ruangan...</option>
                        <option value="Lantai 1 - Ruang 1.21">Lantai 1 - Ruang 1.21</option>
                        <option value="Lantai 1 - Ruang 1.20">Lantai 1 - Ruang 1.20</option>
                        <option value="Lantai 1 - Ruang 1.19">Lantai 1 - Ruang 1.19</option>
                        <option value="Lantai 1 - Ruang 1.18">Lantai 1 - Ruang 1.18</option>
                        <option value="Lantai 1 - Ruang 1.17 B">Lantai 1 - Ruang 1.07 B</option>
                        <option value="Lantai 1 - Ruang 1.02">Lantai 1 - Ruang 1.02</option>
                        <option value="Lantai 1 - Ruang 1.03">Lantai 1 - Ruang 1.03</option>
                        <option value="Lantai 1 - Ruang 1.04">Lantai 1 - Ruang 1.04</option>
                        <option value="Lantai 1 - Ruang 1.05">Lantai 1 - Ruang 1.05</option>
                        <option value="Lantai 1 - Ruang 1.06">Lantai 1 - Ruang 1.06</option>
                        <option value="Lantai 1 - Ruang 1.21">Lantai 1 - Ruang 1.21</option>

                        <option value="Lantai 2 - Ruang 2.02">Lantai 2 - Ruang 2.02 </option>
                        <option value="Lantai 2- Ruang 2.03">Lantai 2 - Ruang 2.03</option>
                        <option value="Lantai 2 - Ruang 2.04">Lantai 2 - Ruang 2.04</option>
                        <option value="Lantai 2 - Ruang 2.05">Lantai 2 - Ruang 2.05</option>
                        <option value="Lantai 2 - Ruang 2.06">Lantai 2 - Ruang 2.06</option>
                        <option value="Lantai 2 - Ruang 2.21">Lantai 2 - Ruang 2.21</option>
                        <option value="Lantai 2 - Ruang 2.20">Lantai 2 - Ruang 2.20</option>
                        <option value="Lantai 2 - Ruang 2.19">Lantai 2 - Ruang 2.19</option>
                        <option value="Lantai 2 - Ruang 2.18">Lantai 2 - Ruang 2.18</option>
                        <option value="Lantai 2 - Ruang 2.17">Lantai 2 - Ruang 2.17</option>

                        <option value="Lantai 3 - Ruang Harmony">Lantai 3 - Ruang harmony </option>
                        <option value="Lantai 3 - Ruang Integrity ">Lantai 3 - Ruang Integrity</option>
                        <option value="Lantai 3 - Ruang Excellent">Lantai 3 - Ruang Excellent</option>


                        <option value="Gedung B - Ruang 201">Gedung B - Ruang 201</option>
                        <option value="Gedung B - Ruang 202">Gedung B - Ruang 202</option>

                    </select>
                </div>

                <!-- Dosen Penguji 1 -->
                <div>
                    <label for="dosen_penguji_1" class="block text-sm font-bold text-gray-700 mb-2">
                        Dosen Penguji 1 <span class="text-red-500">*</span>
                    </label>
                    <select name="dosen_penguji_1" id="dosen_penguji_1" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all appearance-none bg-white">
                        <option value="">Pilih Dosen...</option>
                        @foreach ($dosens ?? [] as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama }} -
                                {{ $dosen->nidn ?? ($dosen->nip ?? 'N/A') }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dosen Penguji 2 -->
                <div>
                    <label for="dosen_penguji_2" class="block text-sm font-bold text-gray-700 mb-2">
                        Dosen Penguji 2 <span class="text-red-500">*</span>
                    </label>
                    <select name="dosen_penguji_2" id="dosen_penguji_2" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all appearance-none bg-white">
                        <option value="">Pilih Dosen...</option>
                        @foreach ($dosens ?? [] as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama }} -
                                {{ $dosen->nidn ?? ($dosen->nip ?? 'N/A') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
                <button type="button" onclick="closePlottingModal()"
                    class="px-6 py-2.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </button>
                <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-semibold rounded-lg hover:from-pink-600 hover:to-pink-700 transition-all duration-200 flex items-center gap-2 shadow-lg">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    Plotting & Kirim Undangan Dosen
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        // Open Plotting Modal
        function openPlottingModal(id, nama, nim, judul) {
            console.log('Opening plotting modal for:', {
                id,
                nama,
                nim,
                judul
            });

            // Set data mahasiswa
            document.getElementById('pengajuan_id').value = id;
            document.getElementById('modal_nama').textContent = nama;
            document.getElementById('modal_nim').textContent = nim;
            document.getElementById('modal_judul').textContent = judul;

            // Reset form
            document.getElementById('plottingForm').reset();

            // Set tanggal minimal ke hari ini
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_ujian').min = today;

            // Tampilkan modal
            document.getElementById('plottingModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            // Initialize Lucide icons dalam modal
            if (window.lucide) {
                lucide.createIcons();
            }
        }

        // Close Plotting Modal
        function closePlottingModal() {
            document.getElementById('plottingModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Validasi form sebelum submit
        document.getElementById('plottingForm')?.addEventListener('submit', function(e) {
            const dosen1 = document.getElementById('dosen_penguji_1').value;
            const dosen2 = document.getElementById('dosen_penguji_2').value;
            const tanggal = document.getElementById('tanggal_ujian').value;
            const waktu = document.getElementById('waktu').value;

            // Validasi tanggal tidak boleh kurang dari hari ini
            const today = new Date().toISOString().split('T')[0];
            if (tanggal < today) {
                e.preventDefault();
                alert('Tanggal sidang tidak boleh kurang dari hari ini!');
                return false;
            }

            // Validasi dosen penguji tidak boleh sama
            if (dosen1 === dosen2) {
                e.preventDefault();
                alert('Dosen Penguji 1 dan Dosen Penguji 2 tidak boleh sama!');
                return false;
            }

            // Validasi semua field harus diisi
            if (!tanggal || !waktu || !dosen1 || !dosen2) {
                e.preventDefault();
                alert('Semua field harus diisi!');
                return false;
            }

            // Konfirmasi sebelum submit
            if (!confirm('Apakah Anda yakin ingin menyimpan jadwal sidang ini?')) {
                e.preventDefault();
                return false;
            }
        });

        // Tutup modal ketika klik di luar konten modal
        document.getElementById('plottingModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePlottingModal();
            }
        });

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePlottingModal();
            }
        });

        // Prevent same dosen selection
        document.getElementById('dosen_penguji_1')?.addEventListener('change', function() {
            const dosen1 = this.value;
            const dosen2Select = document.getElementById('dosen_penguji_2');

            if (dosen2Select.value === dosen1) {
                dosen2Select.value = '';
                alert('Dosen Penguji 2 tidak boleh sama dengan Dosen Penguji 1');
            }
        });

        document.getElementById('dosen_penguji_2')?.addEventListener('change', function() {
            const dosen2 = this.value;
            const dosen1Select = document.getElementById('dosen_penguji_1');

            if (dosen2 === dosen1Select.value) {
                this.value = '';
                alert('Dosen Penguji 2 tidak boleh sama dengan Dosen Penguji 1');
            }
        });
    </script>
@endpush
<!-- Modal Plotting Jadwal -->
<div id="plottingModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <!-- ... modal content ... -->
</div>


<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Custom scrollbar for modal */
    #plottingModal>div {
        scrollbar-width: thin;
        scrollbar-color: #ec4899 #f3f4f6;
    }

    #plottingModal>div::-webkit-scrollbar {
        width: 8px;
    }

    #plottingModal>div::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 10px;
    }

    #plottingModal>div::-webkit-scrollbar-thumb {
        background: #ec4899;
        border-radius: 10px;
    }

    #plottingModal>div::-webkit-scrollbar-thumb:hover {
        background: #db2777;
    }
</style>
