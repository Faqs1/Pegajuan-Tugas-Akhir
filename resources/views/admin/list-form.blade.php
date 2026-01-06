@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 sm:p-8">
        <!-- Judul dan filter berada dalam satu card -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <!-- Header dengan judul -->
            <div class="px-6 py-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">
                    Daftar Pengajuan Sidang {{ $tipe == 'proposal' ? 'Proposal' : 'Hasil' }}
                </h2>
                <p class="text-gray-600 text-sm">
                    Menampilkan pengajuan sidang {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }} TA
                </p>
            </div>

            <!--  START Filter Buttons Section -->
            <div class="px-6 py-4 bg-gray-50">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.pengajuan.index', ['tipe' => $tipe]) }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-medium transition-colors duration-200 {{ !request('filter') ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                        <i data-lucide="list" class="w-4 h-4 mr-2"></i>
                        Semua
                        <span class="ml-2 bg-blue-100 text-blue-800 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $totalPengajuan }}
                        </span>
                    </a>

                    <a href="{{ route('admin.pengajuan.index', ['tipe' => $tipe, 'filter' => 'unplotted']) }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-medium transition-colors duration-200 {{ request('filter') == 'unplotted' ? 'bg-yellow-600 text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                        <i data-lucide="clock" class="w-4 h-4 mr-2"></i>
                        Baru
                        <span class="ml-2 bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $menunggu }}
                        </span>
                    </a>

                    <a href="{{ route('admin.pengajuan.index', ['tipe' => $tipe, 'filter' => 'plotted']) }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-medium transition-colors duration-200 {{ request('filter') == 'plotted' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                        <i data-lucide="calendar-check" class="w-4 h-4 mr-2"></i>
                        Sudah Diplotting
                        <span class="ml-2 bg-green-100 text-green-800 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $diterima }}
                        </span>
                    </a>
                    <!-- Filter Buttons Section -->

                    <a href="{{ route('admin.pengajuan.index', ['tipe' => $tipe, 'filter' => 'rejected']) }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-medium transition-colors duration-200 {{ request('filter') == 'rejected' ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                        <i data-lucide="x-circle" class="w-4 h-4 mr-2"></i>
                        Ditolak
                        <span class="ml-2 bg-red-100 text-red-800 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $ditolak }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
        {{-- ====== END FILTER ========= --}}

        <!-- Quick Actions untuk pengajuan belum diplotting -->
        @if (request('filter') == 'unplotted' && $menunggu > 0)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg shadow-sm mb-6">
                <div class="px-6 py-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div class="flex items-center">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-yellow-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-yellow-800">
                                    {{ $menunggu }} pengajuan sidang {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }}
                                    dengan status "Baru"
                                </p>
                                <p class="text-xs text-yellow-600 mt-1">
                                    Klik tombol "Plotting" pada setiap baris untuk menjadwalkan sidang
                                    {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="openBulkPlottingModal()"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors duration-200 shadow-sm">
                                <i data-lucide="calendar-plus" class="w-4 h-4 mr-2"></i>
                                Plotting Massal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions untuk pengajuan ditolak -->
        @if (request('filter') == 'rejected' && $ditolak > 0)
            <div class="bg-red-50 border border-red-200 rounded-lg shadow-sm mb-6">
                <div class="px-6 py-4">
                    <div class="flex items-center">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-red-800">
                                {{ $ditolak }} pengajuan sidang {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }}
                                ditolak
                            </p>
                            <p class="text-xs text-red-600 mt-1">
                                Untuk pengajuan yang ditolak dosen, Anda dapat mengembalikan status ke "Baru" untuk plotting
                                ulang
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tabel Data -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-50">
                        <tr>
                            @if (request('filter') == 'unplotted')
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider w-12">
                                    <input type="checkbox" id="selectAll"
                                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </th>
                            @endif
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                                Mahasiswa</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                                Judul TA</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Lab
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                                Tanggal Pengajuan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($pengajuan as $item)
                            <tr class="hover:bg-gray-50">
                                @if (request('filter') == 'unplotted')
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <input type="checkbox" name="selected_items[]" value="{{ $item->id }}"
                                            class="item-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    </td>
                                @endif
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->user->name ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">({{ $item->nim }})</div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $item->judul_ta }}">
                                        {{ $item->judul_ta }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <span
                                        class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                        {{ $item->lab }}
                                    </span>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full {{ $item->getStatusBadgeClass() }} border">
                                        <i data-lucide="{{ $item->status_icon }}" class="w-3 h-3 mr-1"></i>
                                        {{ $item->status_text }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <!-- Tombol Detail -->
                                        <a href="{{ route('admin.pengajuan.show', $item->id) }}"
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors duration-200 shadow-sm">
                                            <i data-lucide="eye" class="w-4 h-4 mr-1"></i>
                                            Detail
                                        </a>

                                        <!-- Tombol Plotting Modal (hanya untuk status "Baru") -->
                                        @if ($item->status == 'diajukan')
                                            <button type="button"
                                                class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded-md hover:bg-green-700 transition-colors duration-200 shadow-sm"
                                                onclick="openPlottingModal({{ $item->id }}, '{{ $item->user->name ?? 'N/A' }}', '{{ $item->nim }}', '{{ addslashes($item->judul_ta) }}', '{{ $tipe }}')">
                                                <i data-lucide="calendar" class="w-4 h-4 mr-1"></i>
                                                Plotting
                                            </button>

                                            <!-- Quick Reject Button -->
                                            <form action="{{ route('admin.pengajuan.update-status', $item->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="ditolak">
                                                <input type="hidden" name="rejection_reason" value="Ditolak oleh admin">
                                                <button type="submit" onclick="return confirm('Tolak pengajuan ini?')"
                                                    class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-md hover:bg-red-700 transition-colors duration-200 shadow-sm">
                                                    <i data-lucide="x" class="w-4 h-4 mr-1"></i>
                                                    Tolak
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Tombol Reset ke Baru (untuk yang ditolak dosen) -->
                                        @if (in_array($item->status, ['ditolak_penguji_1', 'ditolak_penguji_2']))
                                            <form action="{{ route('admin.pengajuan.reset-to-new', $item->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    onclick="return confirm('Kembalikan status pengajuan ke \"Baru\" untuk plotting ulang?')"
                                                    class="inline-flex items-center px-3 py-1.5 bg-yellow-600 text-white text-xs font-medium rounded-md hover:bg-yellow-700 transition-colors duration-200 shadow-sm">
                                                    <i data-lucide="refresh-ccw" class="w-4 h-4 mr-1"></i>
                                                    Reset ke Baru
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Tombol Kembalikan (untuk yang ditolak admin) -->
                                        @if ($item->status == 'ditolak')
                                            <form action="{{ route('admin.pengajuan.update-status', $item->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="diajukan">
                                                <button type="submit"
                                                    onclick="return confirm('Kembalikan status ke \"Baru\"?')"
                                                    class="inline-flex items-center px-3 py-1.5 bg-yellow-600 text-white text-xs font-medium rounded-md hover:bg-yellow-700 transition-colors duration-200 shadow-sm">
                                                    <i data-lucide="refresh-ccw" class="w-4 h-4 mr-1"></i>
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ request('filter') == 'unplotted' ? 7 : 6 }}"
                                    class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        @if (request('filter') == 'unplotted')
                                            <i data-lucide="check-circle" class="w-16 h-16 text-green-400 mb-4"></i>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada pengajuan baru!
                                            </h3>
                                            <p class="text-gray-600">Semua pengajuan sidang
                                                {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }} sudah diproses.</p>
                                        @elseif(request('filter') == 'plotted')
                                            <i data-lucide="calendar-check" class="w-16 h-16 text-green-400 mb-4"></i>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada pengajuan yang
                                                sudah diplotting</h3>
                                            <p class="text-gray-600">Semua pengajuan sidang
                                                {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }} belum dijadwalkan.</p>
                                        @elseif(request('filter') == 'rejected')
                                            <i data-lucide="check-circle" class="w-16 h-16 text-green-400 mb-4"></i>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada pengajuan yang
                                                ditolak</h3>
                                            <p class="text-gray-600">Semua pengajuan sidang
                                                {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }} telah diproses dengan
                                                baik.</p>
                                        @else
                                            <i data-lucide="file-text" class="w-16 h-16 text-gray-400 mb-4"></i>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada data pengajuan
                                            </h3>
                                            <p class="text-gray-600">Belum ada pengajuan sidang
                                                {{ $tipe == 'proposal' ? 'proposal' : 'hasil' }} yang masuk.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($pengajuan->hasPages())
                <div class="px-6 py-5 border-t border-gray-200 bg-gray-50">
                    {{ $pengajuan->appends(['tipe' => $tipe, 'filter' => request('filter')])->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Plotting Jadwal -->
    <div id="plottingModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="sticky top-0 bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                            <i data-lucide="calendar-plus" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white" id="modalTitle">Plotting Jadwal Sidang</h3>
                            <p class="text-green-100 text-sm">Atur jadwal dan penguji</p>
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
                <input type="hidden" id="modalPengajuanId" name="pengajuan_id" value="">
                <input type="hidden" id="modalTipeSidang" name="tipe_sidang" value="">

                <!-- Informasi Mahasiswa -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-4 mb-6">
                    <h4 class="text-sm font-bold text-blue-900 mb-3 flex items-center">
                        <i data-lucide="user" class="w-4 h-4 mr-2"></i>
                        Informasi Mahasiswa
                    </h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-blue-700 font-medium">Nama:</span>
                            <span id="modalNama" class="text-gray-900 font-semibold">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-blue-700 font-medium">NIM:</span>
                            <span id="modalNim" class="text-gray-900 font-semibold">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-blue-700 font-medium">Jenis Sidang:</span>
                            <span id="modalJenisSidang" class="text-gray-900 font-semibold">-</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-blue-200">
                        <p class="text-blue-700 font-medium text-xs mb-1">Judul TA:</p>
                        <p id="modalJudul" class="text-gray-900 text-sm italic leading-relaxed">-</p>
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
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                    </div>

                    <!-- Waktu -->
                    <div>
                        <label for="waktu" class="block text-sm font-bold text-gray-700 mb-2">
                            Waktu <span class="text-red-500">*</span>
                        </label>
                        <input type="time" name="waktu" id="waktu" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                    </div>

                    <!-- Ruangan Sidang -->
                    <div>
                        <label for="ruangan" class="block text-sm font-bold text-gray-700 mb-2">
                            Ruangan Sidang <span class="text-red-500">*</span>
                        </label>
                        <select name="ruangan" id="ruangan" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all appearance-none bg-white">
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
                            <option value="Gedung C - Lab Komputer 1">Gedung C - Lab Komputer 1</option>
                            <option value="Gedung C - Lab Komputer 2">Gedung C - Lab Komputer 2</option>
                        </select>
                    </div>

                    <!-- Dosen Penguji 1 -->
                    <div>
                        <label for="dosen_penguji_1" class="block text-sm font-bold text-gray-700 mb-2">
                            Dosen Penguji 1 <span class="text-red-500">*</span>
                        </label>
                        <select name="dosen_penguji_1" id="dosen_penguji_1" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all appearance-none bg-white">
                            <option value="">Pilih Dosen...</option>
                            @foreach ($dosens ?? [] as $dosen)
                                <option value="{{ $dosen->id }}">{{ $dosen->nama }} -
                                    {{ $dosen->nip ?? $dosen->nidn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Dosen Penguji 2 -->
                    <div>
                        <label for="dosen_penguji_2" class="block text-sm font-bold text-gray-700 mb-2">
                            Dosen Penguji 2 <span class="text-red-500">*</span>
                        </label>
                        <select name="dosen_penguji_2" id="dosen_penguji_2" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all appearance-none bg-white">
                            <option value="">Pilih Dosen...</option>
                            @foreach ($dosens ?? [] as $dosen)
                                <option value="{{ $dosen->id }}">{{ $dosen->nama }} -
                                    {{ $dosen->nip ?? $dosen->nidn }}</option>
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
                        class="px-6 py-2.5 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200 flex items-center gap-2 shadow-lg">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Initialize Lucide Icons
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        // Fungsi untuk membuka modal plotting individual
        function openPlottingModal(id, nama, nim, judul, tipe) {
            console.log('Opening plotting modal for:', {
                id,
                nama,
                nim,
                judul,
                tipe
            });

            // Set data mahasiswa
            document.getElementById('modalPengajuanId').value = id;
            document.getElementById('modalNama').textContent = nama;
            document.getElementById('modalNim').textContent = nim;
            document.getElementById('modalJudul').textContent = judul;
            document.getElementById('modalTipeSidang').value = tipe;

            // Set jenis sidang text
            const jenisSidangText = tipe === 'proposal' ? 'Sidang Proposal' : 'Sidang Hasil';
            document.getElementById('modalJenisSidang').textContent = jenisSidangText;
            document.getElementById('modalTitle').textContent = `Plotting Jadwal ${jenisSidangText}`;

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

        // Fungsi untuk menutup modal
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
            const tipeSidang = document.getElementById('modalTipeSidang').value;
            const jenisSidangText = tipeSidang === 'proposal' ? 'Sidang Proposal' : 'Sidang Hasil';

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
            if (!confirm(`Apakah Anda yakin ingin menyimpan jadwal ${jenisSidangText} ini?`)) {
                e.preventDefault();
                return false;
            }
        });

        // Tutup modal ketika klik di luar konten modal
        document.getElementById('plottingModal').addEventListener('click', function(e) {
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
