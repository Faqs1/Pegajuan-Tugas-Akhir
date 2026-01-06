
@section('title', 'Riwayat Pengajuan Sidang')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6 border-b pb-2">Riwayat Pengajuan Sidang Tugas Akhir</h1>

    @if($pengajuan->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada pengajuan yang diajukan.</p>
    @else
        <div class="space-y-6">
            @foreach($pengajuan as $item)
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $item->judul_ta }}</h3>
                    <p class="text-gray-600 mt-2">Status: <span class="font-medium {{ $item->status === 'diterima' ? 'text-green-600' : ($item->status === 'ditolak' ? 'text-red-600' : 'text-yellow-600') }}">
                        {{ ucfirst($item->status) }}
                    </span></p>
                    @if($item->status === 'ditolak')
                        <p class="text-red-600 text-sm mt-1">Alasan ditolak: {{ $item->rejection_reason }}</p>
                    @endif
                    @if($item->status === 'diterima')
                        <p class="text-green-600 text-sm mt-1">Tanggal: {{ $item->tanggal_ujian->format('d M Y') }} | Waktu: {{ $item->waktu }} | Ruang: {{ $item->ruangan }}</p>
                    @endif
                    <p class="text-gray-500 text-sm mt-2">Dibuat: {{ $item->created_at->format('d M Y H:i') }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
