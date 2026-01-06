<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanSidang;
use App\Models\Dosen;
use App\Models\BidangPenelitian;
use App\Models\DokumenPengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PengajuanSidangController extends Controller
{
public function dashboard()
    {
        $user = Auth::user();

        $pengajuan = PengajuanSidang::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $latestProposal = $pengajuan->where('jenis_sidang', 'proposal')->first();
        $latestHasil = $pengajuan->where('jenis_sidang', 'hasil')->first();

        return view('mahasiswa.dashboard', compact(
            'user',
            'pengajuan',
            'latestProposal',
            'latestHasil'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $jenisSidang = request('type') ?: 'proposal';

        $dosens = Dosen::orderBy('nama', 'asc')->get(['id', 'nama']);

        $formData = [
            'user' => $user,
            'dosens' => $dosens,
            'jenisSidang' => $jenisSidang
        ];

        if ($jenisSidang == 'hasil') {
            $proposalSelesai = PengajuanSidang::where('user_id', $user->id)
                ->where('jenis_sidang', 'proposal')
                ->whereIn('status', ['selesai', 'dijadwalkan', 'diterima'])
                ->orderBy('created_at', 'desc')
                ->first();

            if (!$proposalSelesai) {
                return redirect()
                    ->route('mahasiswa.dashboard')
                    ->with('error', 'Anda harus menyelesaikan sidang proposal terlebih dahulu sebelum mengajukan sidang hasil.');
            }
            
            $formData['proposalData'] = $proposalSelesai;
        }

        return view('mahasiswa.sidang-form', $formData);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_sidang' => 'required|in:proposal,hasil',
            'judul_ta' => 'required|string|max:255',
            'latar_belakang' => 'required|string|min:10',
            'metode_penelitian' => 'required|string|min:10',
            'lab' => 'required|string|in:Striker,Seigo,Desepticon',
            'dosen_pem1' => 'required|string|max:100',
            'dosen_pem2' => 'nullable|string|max:100|different:dosen_pem1',
            
            // Dokumen hanya untuk proposal
            'draft_proposal' => $request->jenis_sidang == 'proposal' ? 'required|file|mimes:pdf|max:5120' : 'nullable',
            'khs_100_sks' => $request->jenis_sidang == 'proposal' ? 'required|file|mimes:pdf,jpg,jpeg,png|max:5120' : 'nullable',
            'khs_metodologi' => $request->jenis_sidang == 'proposal' ? 'required|file|mimes:pdf|max:5120' : 'nullable',
            'bimbingan_pembimbing1' => $request->jenis_sidang == 'proposal' ? 'required|file|mimes:pdf|max:5120' : 'nullable',
            'bimbingan_pembimbing2' => 'nullable|file|mimes:pdf|max:5120',
            'sertifikat_ept' => $request->jenis_sidang == 'proposal' ? 'required|file|mimes:pdf|max:5120' : 'nullable',
            'sidang_tingkat1' => $request->jenis_sidang == 'proposal' ? 'required|file|mimes:jpg,jpeg,png,pdf|max:5120' : 'nullable',
            'dokumen_tambahan.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'jenis_sidang.required' => 'Jenis sidang wajib dipilih.',
            'judul_ta.required' => 'Judul Tugas Akhir wajib diisi.',
            'judul_ta.max' => 'Judul Tugas Akhir maksimal 255 karakter.',
            'latar_belakang.required' => 'Latar belakang wajib diisi.',
            'latar_belakang.min' => 'Latar belakang minimal 10 karakter.',
            'metode_penelitian.required' => 'Metode penelitian wajib diisi.',
            'metode_penelitian.min' => 'Metode penelitian minimal 10 karakter.',
            'lab.required' => 'Laboratorium wajib dipilih.',
            'dosen_pem1.required' => 'Dosen pembimbing 1 wajib diisi.',
            'dosen_pem2.different' => 'Dosen pembimbing 2 harus berbeda dengan dosen pembimbing 1.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();

        if ($request->jenis_sidang == 'hasil') {
            $proposalSelesai = PengajuanSidang::where('user_id', $user->id)
                ->where('jenis_sidang', 'proposal')
                ->whereIn('status', ['selesai', 'dijadwalkan', 'diterima'])
                ->exists();

            if (!$proposalSelesai) {
                return back()
                    ->with('error', 'Anda harus menyelesaikan sidang proposal terlebih dahulu.')
                    ->withInput();
            }
        }

        try {
            // Simpan pengajuan dengan NAMA DOSEN
            $pengajuan = PengajuanSidang::create([
                'user_id' => $user->id,
                'nim' => $user->nim,
                'jenis_sidang' => $request->jenis_sidang,
                'judul_ta' => $request->judul_ta,
                'latar_belakang' => $request->latar_belakang,
                'metode_penelitian' => $request->metode_penelitian,
                'lab' => $request->lab,
                'dosen_pem1' => $request->dosen_pem1, // Simpan NAMA
                'dosen_pem2' => $request->dosen_pem2, // Simpan NAMA
                'status' => 'diajukan',
            ]);
            
            

            // Upload dokumen (hanya untuk proposal)
            if ($request->jenis_sidang == 'proposal') {
                $this->uploadDokumen($pengajuan, $request);
            }

            $jenisLabel = $request->jenis_sidang == 'proposal' ? 'proposal' : 'hasil';
            return redirect()
                ->route('mahasiswa.dashboard')
                ->with('success', "Pengajuan sidang {$jenisLabel} berhasil disubmit!");
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menyimpan pengajuan: ' . $e->getMessage())
                ->withInput();
        }
    }
     public function edit(string $id)
    {
        $user = Auth::user();
        $pengajuan = PengajuanSidang::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'diajukan')
            ->with('dokumen')
            ->firstOrFail();

        $dosens = Dosen::orderBy('nama', 'asc')->get();

        return view('mahasiswa.sidang-edit', compact('pengajuan', 'user', 'dosens'));
    }

    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $pengajuan = PengajuanSidang::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'diajukan')
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'judul_ta' => 'required|string|max:255',
            'latar_belakang' => 'required|string|min:10',
            'metode_penelitian' => 'required|string|min:10',
            'lab' => 'required|string|in:Striker,Seigo,Desepticon',
            'dosen_pem1' => 'required|string|max:100',
            'dosen_pem2' => 'nullable|string|max:100|different:dosen_pem1',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $pengajuan->update([
                'judul_ta' => $request->judul_ta,
                'latar_belakang' => $request->latar_belakang,
                'metode_penelitian' => $request->metode_penelitian,
                'lab' => $request->lab,
                'dosen_pem1' => $request->dosen_pem1,
                'dosen_pem2' => $request->dosen_pem2,
            ]);

            return redirect()
                ->route('mahasiswa.dashboard')
                ->with('success', 'Pengajuan berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal memperbarui pengajuan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(string $id)
    {
        $user = Auth::user();

        try {
            $pengajuan = PengajuanSidang::where('id', $id)
                ->where('user_id', $user->id)
                ->where('status', 'diajukan')
                ->firstOrFail();

            // Hapus dokumen terkait
            foreach ($pengajuan->dokumen as $dokumen) {
                Storage::delete('public/' . $dokumen->path_file);
                $dokumen->delete();
            }

            $pengajuan->delete();

            return redirect()
                ->route('mahasiswa.dashboard')
                ->with('success', 'Pengajuan berhasil dihapus!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus pengajuan: ' . $e->getMessage());
        }
    }
//============ METHOD PENGAJUAN DOKUMEN======================================
    private function uploadDokumen(PengajuanSidang $pengajuan, Request $request)
    {
        $dokumenPath = 'dokumen/' . date('Y') . '/' . date('m') . '/' . $pengajuan->id;
        // Storage::makeDirectory('public/' . $dokumenPath);


        // Pastikan folder dibuat di storage public
    if (!Storage::exists('public/' . $dokumenPath)) {
        Storage::makeDirectory('public/' . $dokumenPath);
    }
        $dokumenTypes = [
            'draft_proposal' => 'Draft Proposal',
            'khs_100_sks' => 'KHS 100 SKS',
            'khs_metodologi' => 'KHS Metodologi Penelitian',
            'bimbingan_pembimbing1' => 'Bimbingan Pembimbing 1',
            'bimbingan_pembimbing2' => 'Bimbingan Pembimbing 2',
            'sertifikat_ept' => 'Sertifikat EPrT',
            'sidang_tingkat1' => 'Sidang Tingkat 1',
        ];

        foreach ($dokumenTypes as $field => $keterangan) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $file = $request->file($field);
                $this->saveDokumen($pengajuan, $file, $field, $keterangan, $dokumenPath);
            }
        }

        // Upload dokumen tambahan
        if ($request->hasFile('dokumen_tambahan')) {
            foreach ($request->file('dokumen_tambahan') as $index => $file) {
                if ($file->isValid()) {
                    $this->saveDokumen($pengajuan, $file, 'dokumen_tambahan_' . $index, 'Dokumen Tambahan', $dokumenPath);
                }
            }
        }
    }

    private function saveDokumen(PengajuanSidang $pengajuan, $file, $jenis, $keterangan, $path)
    {
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $fileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '_' . time() . '.' . $extension;

        $filePath = $path . '/' . $fileName;
        $storagePath = 'public/' . $filePath;

        // Store file
        Storage::putFileAs('public/' . $path, $file, $fileName);

        // Save to database
        DokumenPengajuan::create([
            'pengajuan_sidang_id' => $pengajuan->id,
            'jenis_dokumen' => $jenis,
            'nama_asli' => $originalName,
            'nama_file' => $fileName,
            'path_file' => $filePath,
             'url' => Storage::url($filePath),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'keterangan' => $keterangan,
        ]);
    }

   

    public function downloadDokumen($id, $dokumenId)
    {
        $user = Auth::user();
        $pengajuan = PengajuanSidang::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $dokumen = DokumenPengajuan::where('id', $dokumenId)
            ->where('pengajuan_sidang_id', $pengajuan->id)
            ->firstOrFail();

        $path = storage_path('app/public/' . $dokumen->path_file);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->download($path, $dokumen->nama_asli);
    }
}