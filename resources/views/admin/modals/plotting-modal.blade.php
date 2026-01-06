<div id="plottingModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between rounded-t-xl">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Plotting Jadwal Sidang</h3>
                <p class="text-sm text-gray-600 mt-1">Atur jadwal dan penguji untuk sidang</p>
            </div>
            <button onclick="closePlottingModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="plottingForm" action="{{ route('admin.pengajuan.plotting') }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="pengajuan_id" id="modalPengajuanId">

            <!-- Informasi Mahasiswa -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h4 class="text-sm font-semibold text-blue-900 mb-3 flex items-center">
                    <i data-lucide="user" class="w-4 h-4 mr-2"></i>
                    Informasi Mahasiswa
                </h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-blue-700 font-medium">Nama:</p>
                        <p id="modalNama" class="text-gray-900 font-semibold">-</p>
                    </div>
                    <div>
                        <p class="text-blue-700 font-medium">NIM:</p>
                        <p id="modalNim" class="text-gray-900 font-semibold">-</p>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-blue-700 font-medium">Judul TA:</p>
                    <p id="modalJudul" class="text-gray-900 italic">-</p>
                </div>
            </div>

            <!-- Form Fields -->
            <div class="space-y-5">
                <!-- Tanggal Sidang -->
                <div>
                    <label for="tanggal_ujian" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="calendar" class="w-4 h-4 inline mr-1"></i>
                        Tanggal Sidang <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_ujian" id="tanggal_ujian" required
                           min="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>

                <!-- Waktu -->
                <div>
                    <label for="waktu" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="clock" class="w-4 h-4 inline mr-1"></i>
                        Waktu <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="waktu" id="waktu" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>

                <!-- Ruangan -->
                <div>
                    <label for="ruangan" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="map-pin" class="w-4 h-4 inline mr-1"></i>
                        Ruangan <span class="text-red-500">*</span>
                    </label>
                    <select name="ruangan" id="ruangan" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <option value="">Pilih Ruangan</option>
                        <option value="Ruang A">Ruang A</option>
                        <option value="Ruang B">Ruang B</option>
                        <option value="Ruang C">Ruang C</option>
                        <option value="Ruang Seminar">Ruang Seminar</option>
                        <option value="Online">Online</option>
                    </select>
                </div>

                <!-- Dosen Penguji 1 -->
                <div>
                    <label for="dosen_penguji_1" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="user-check" class="w-4 h-4 inline mr-1"></i>
                        Dosen Penguji 1 <span class="text-red-500">*</span>
                    </label>
                    <select name="dosen_penguji_1" id="dosen_penguji_1" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <option value="">Pilih Dosen Penguji 1</option>
                        @foreach($dosens as $dosen)
                        <option value="{{ $dosen->id }}">{{ $dosen->nama }} - {{ $dosen->nidn }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dosen Penguji 2 -->
                <div>
                    <label for="dosen_penguji_2" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="user-check" class="w-4 h-4 inline mr-1"></i>
                        Dosen Penguji 2 <span class="text-red-500">*</span>
                    </label>
                    <select name="dosen_penguji_2" id="dosen_penguji_2" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <option value="">Pilih Dosen Penguji 2</option>
                        @foreach($dosens as $dosen)
                        <option value="{{ $dosen->id }}">{{ $dosen->nama }} - {{ $dosen->nidn }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
                <button type="button" onclick="closePlottingModal()"
                        class="px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan Plotting
                </button>
            </div>
        </form>
    </div>
</div>  