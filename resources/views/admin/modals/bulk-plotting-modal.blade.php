<div id="bulkPlottingModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between rounded-t-xl">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Plotting Massal</h3>
                <p class="text-sm text-gray-600 mt-1">Atur jadwal untuk beberapa pengajuan sekaligus</p>
            </div>
            <button onclick="closeBulkPlottingModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <form id="bulkPlottingForm" action="{{ route('admin.pengajuan.quick-plot') }}" method="POST" class="p-6">
            @csrf
            <div id="selectedItemsContainer"></div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <h4 class="text-sm font-semibold text-yellow-900 mb-2 flex items-center">
                    <i data-lucide="alert-triangle" class="w-4 h-4 mr-2"></i>
                    Perhatian
                </h4>
                <p class="text-sm text-yellow-700">
                    Anda akan menjadwalkan <span id="selectedCount" class="font-bold">0</span> pengajuan dengan jadwal yang sama. 
                    Pastikan semua mahasiswa dapat hadir pada waktu tersebut.
                </p>
            </div>

            <!-- Form Fields -->
            <div class="space-y-5">
                <!-- Tanggal Sidang -->
                <div>
                    <label for="bulk_tanggal_ujian" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="calendar" class="w-4 h-4 inline mr-1"></i>
                        Tanggal Sidang <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_ujian" id="bulk_tanggal_ujian" required
                           min="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>

                <!-- Waktu -->
                <div>
                    <label for="bulk_waktu" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="clock" class="w-4 h-4 inline mr-1"></i>
                        Waktu <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="waktu" id="bulk_waktu" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>

                <!-- Ruangan -->
                <div>
                    <label for="bulk_ruangan" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-lucide="map-pin" class="w-4 h-4 inline mr-1"></i>
                        Ruangan <span class="text-red-500">*</span>
                    </label>
                    <select name="ruangan" id="bulk_ruangan" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <option value="">Pilih Ruangan</option>
                        <option value="Ruang A">Ruang A</option>
                        <option value="Ruang B">Ruang B</option>
                        <option value="Ruang C">Ruang C</option>
                        <option value="Ruang Seminar">Ruang Seminar</option>
                        <option value="Online">Online</option>
                    </select>
                </div>

                <!-- Dosen Penguji 1 & 2 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="bulk_dosen_penguji_1" class="block text-sm font-semibold text-gray-700 mb-2">
                            Dosen Penguji 1 <span class="text-red-500">*</span>
                        </label>
                        <select name="dosen_penguji_1" id="bulk_dosen_penguji_1" required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">Pilih Dosen Penguji 1</option>
                            @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama }} - {{ $dosen->nidn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="bulk_dosen_penguji_2" class="block text-sm font-semibold text-gray-700 mb-2">
                            Dosen Penguji 2 <span class="text-red-500">*</span>
                        </label>
                        <select name="dosen_penguji_2" id="bulk_dosen_penguji_2" required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">Pilih Dosen Penguji 2</option>
                            @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama }} - {{ $dosen->nidn }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
                <button type="button" onclick="closeBulkPlottingModal()"
                        class="px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center gap-2">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    Plotting Semua Terpilih
                </button>
            </div>
        </form>
    </div>
</div>