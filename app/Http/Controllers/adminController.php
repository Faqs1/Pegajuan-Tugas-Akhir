<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use App\Models\dosen;
use App\Models\DokumenPengajuan;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\DB;
use App\Models\PengajuanSidang;

class adminController extends Controller
{
    //MENAMPILKAN DS
    // MENAMPILKAN DASHBOARD
    public function dashboard()
    {
        // Statistics for dashboard
        $totalPengajuan = PengajuanSidang::whereNotIn('status', ['selesai', 'arsip'])->count();
        $menunggu = PengajuanSidang::where('status', 'diajukan')->count();
        $diterima = PengajuanSidang::where('status', 'diterima')->count();
        $ditolak = PengajuanSidang::whereIn('status', ['ditolak', 'ditolak_penguji_1', 'ditolak_penguji_1'])->count();

        // Recent pengajuan
        $recentPengajuan = PengajuanSidang::with('user')
            ->whereNotIn('status', ['selesai', 'arsip'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengajuan',
            'menunggu',
            'diterima',
            'ditolak',
            'recentPengajuan'
        ));
    }

    // MENAMPILKAN DAFTAR PENGAJUAN DENGAN FILTER
    public function index(Request $request)
    {
        $tipe = $request->get('tipe', 'proposal');
        $tipe = in_array($tipe, ['proposal', 'hasil']) ? $tipe : 'proposal';

        // Mulai dengan query dasar
        $query = PengajuanSidang::with('user')
            ->where('jenis_sidang', $tipe)
            ->whereNotIn('status', ['selesai', 'arsip']);

        // FILTER: Hanya tampilkan yang belum diplotting jika parameter filter=unplotted
        if ($request->has('filter')) {
            if ($request->filter == 'unplotted') {
                $query->where('status', 'diajukan');
            }
            // FILTER: Hanya tampilkan yang sudah diplotting
            elseif ($request->filter == 'plotted') {
                $query->whereIn('status', ['menunggu_persetujuan', 'diterima']);
            }
            // FILTER: Hanya tampilkan yang ditolak
            elseif ($request->filter == 'rejected') {
                $query->where('status', ['ditolak', 'rejected_penguji_1', 'rejected_penguji_2']);
            }
            // Di method index()
            elseif ($request->filter == 'rejected') {
                $query->whereIn('status', ['ditolak', 'rejected_penguji_1', 'rejected_penguji_2']);
            }

            // Dan untuk statistik
            $ditolak = PengajuanSidang::where('jenis_sidang', $tipe)
                ->whereIn('status', ['ditolak', 'rejected_penguji_1', 'rejected_penguji_2'])
                ->count();
        }

        // Urutkan berdasarkan yang terbaru
        $pengajuan = $query->orderBy('created_at', 'desc')->paginate(10);


        // Get statistics HANYA untuk jenis sidang ini
        $totalPengajuan = PengajuanSidang::where('jenis_sidang', $tipe)
            ->whereNotIn('status', ['selesai', 'arsip'])
            ->count();

        $menunggu = PengajuanSidang::where('jenis_sidang', $tipe)
            ->where('status', 'diajukan')
            ->count();

        $diterima = PengajuanSidang::where('jenis_sidang', $tipe)
            ->whereIn('status', ['menunggu_persetujuan', 'diterima'])
            ->count();

        $ditolak = PengajuanSidang::where('jenis_sidang', $tipe)
            ->whereIn('status', ['ditolak', 'rejected_penguji_1', 'rejected_penguji_2'])
            ->count();

        // Get all dosens for dropdown
        $dosens = Dosen::orderBy('nama', 'asc')->get();

        // Tambahkan parameter tipe ke pagination links
        $pengajuan->appends(['tipe' => $tipe]);


        return view('admin.list-form', compact(
            'pengajuan',      // <- Ini data YANG SUDAH DIFILTER
            'totalPengajuan',
            'menunggu',
            'diterima',
            'ditolak',
            'dosens',
            'tipe'
        ));
    }

    // Method untuk menangani approval/rejection dari dosen
    public function handleDosenApproval(Request $request, $id)
    {
        $request->validate([
            'dosen_type' => 'required|in:dosen_penguji_1,dosen_penguji_2',
            'action' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:action,rejected|nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $pengajuan = PengajuanSidang::findOrFail($id);
            $dosenType = $request->dosen_type;
            $dosenField = $dosenType === 'dosen_penguji_1' ? 'approval_dosen_1' : 'approval_dosen_2';
            $reasonField = $dosenType === 'dosen_penguji_1' ? 'rejection_reason_dosen_1' : 'rejection_reason_dosen_2';

            // Update status approval dosen
            $pengajuan->$dosenField = $request->action;

            if ($request->action === 'rejected') {
                $pengajuan->$reasonField = $request->rejection_reason;
                // Update status pengajuan berdasarkan siapa yang menolak
                $rejectedStatus = $dosenType === 'rejected_penguji_1' ? 'rejected_penguji_1' : 'ditolak_penguji_2';
                $pengajuan->status = $rejectedStatus;
            } else {
                $pengajuan->$reasonField = null;

                // Cek jika kedua dosen sudah approve, update status ke 'diterima'
                if (
                    $pengajuan->approval_dosen_1 === 'approved' &&
                    $pengajuan->approval_dosen_2 === 'approved'
                ) {
                    $pengajuan->status = 'diterima';
                }
            }

            $pengajuan->save();

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Status approval berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    // Method untuk mengembalikan status ke diajukan (setelah ditolak dosen)
    public function resetToNew($id)
    {
        try {
            $pengajuan = PengajuanSidang::findOrFail($id);

            // Hanya bisa reset jika statusnya ditolak oleh dosen
            if (!in_array($pengajuan->status, ['ditolak_penguji_1', 'ditolak_penguji_2'])) {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya pengajuan yang ditolak dosen yang bisa dikembalikan ke status baru.');
            }

            $pengajuan->update([
                'status' => 'diajukan',
                'approval_dosen_1' => 'pending',
                'approval_dosen_2' => 'pending',
                'rejection_reason_dosen_1' => null,
                'rejection_reason_dosen_2' => null,
            ]);

            return redirect()
                ->route('admin.pengajuan.index', [
                    'tipe' => $pengajuan->jenis_sidang,
                    'filter' => 'unplotted'
                ])
                ->with('success', 'Status berhasil dikembalikan ke "Baru". Silakan plotting ulang.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal mengembalikan status: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $pengajuan = PengajuanSidang::with([
            'user',
            'dosenPenguji1',
            'dosenPenguji2',
            'dokumen'
        ])
            ->findOrFail($id);

        return view('admin.show', compact('pengajuan'));
    }
    public function showPlottingForm($id)
    {
        $pengajuan = PengajuanSidang::with(['user'])
            ->findOrFail($id);

        // Get all dosens for dropdown
        $dosens = Dosen::orderBy('nama', 'asc')->get();

        return view('admin.plotting-form', compact('pengajuan', 'dosens'));
    }
    public function plotSchedule(Request $request)
    {
        $request->validate([
            'pengajuan_id' => 'required|exists:pengajuan_sidangs,id',
            'tanggal_ujian' => 'required|date|after_or_equal:today',
            'waktu' => 'required|date_format:H:i',
            'ruangan' => 'required|string|max:50',
            'dosen_penguji_1' => 'required|exists:dosens,id',
            'dosen_penguji_2' => 'required|exists:dosens,id|different:dosen_penguji_1',
        ], [
            'pengajuan_id.required' => 'ID pengajuan tidak ditemukan.',
            'tanggal_ujian.required' => 'Tanggal sidang wajib diisi.',
            'tanggal_ujian.after_or_equal' => 'Tanggal sidang tidak boleh kurang dari hari ini.',
            'waktu.required' => 'Waktu sidang wajib diisi.',
            'ruangan.required' => 'Ruangan sidang wajib diisi.',
            'dosen_penguji_1.required' => 'Dosen Penguji 1 wajib dipilih.',
            'dosen_penguji_2.required' => 'Dosen Penguji 2 wajib dipilih.',
            'dosen_penguji_2.different' => 'Dosen Penguji 2 harus berbeda dengan Dosen Penguji 1.',
        ]);

        try {
            DB::beginTransaction();

            $pengajuan = PengajuanSidang::findOrFail($request->pengajuan_id);

            // Cek apakah pengajuan masih dalam status diajukan
            if ($pengajuan->status !== 'diajukan') {
                return redirect()
                    ->back()
                    ->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
            }

            // Validasi konflik jadwal
            $konflikRuangan = PengajuanSidang::where('ruangan', $request->ruangan)
                ->where('jenis_sidang', $pengajuan->jenis_sidang)
                ->where('tanggal_ujian', $request->tanggal_ujian)
                ->where('waktu', $request->waktu)
                ->where('status', 'diterima')
                ->exists();

            if ($konflikRuangan) {
                return redirect()
                    ->back()
                    ->with('error', 'Ruangan sudah terpakai pada waktu tersebut!')
                    ->withInput();
            }

            // Update pengajuan dengan data plotting
            $pengajuan->update([
                'tanggal_ujian' => $request->tanggal_ujian,
                'waktu' => $request->waktu,
                'ruangan' => $request->ruangan,
                'dosen_penguji_1' => $request->dosen_penguji_1,
                'dosen_penguji_2' => $request->dosen_penguji_2,
                'status' => 'menunggu_persetujuan', // Status menunggu persetujuan dosen
                'approval_dosen_1' => 'pending',
                'approval_dosen_2' => 'pending',
                'rejection_reason' => null,
                'rejection_reason_dosen_1' => null,
                'rejection_reason_dosen_2' => null,
                // 'rejection_reason' => null,
            ]);

            DB::commit();
            //KEMBALI KE HALAMAN DASHBOARD
            return redirect()
                ->route('admin.dashboard', ['tipe' => $pengajuan->jenis_sidang])
                ->with('success', 'Jadwal sidang berhasil di-plotting!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal melakukan plotting jadwal: ' . $e->getMessage());
        }
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diajukan,diterima,ditolak',
            'rejection_reason' => 'required_if:status,ditolak|nullable|string|max:500',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi jika status ditolak.',
        ]);

        try {
            $pengajuan = PengajuanSidang::findOrFail($id);

            $pengajuan->status = $request->status;

            // Jika ditolak, simpan rejection reason
            if ($request->status === 'ditolak') {
                $pengajuan->rejection_reason = $request->rejection_reason;
                // Reset jadwal jika ada
                $pengajuan->tanggal_ujian = null;
                $pengajuan->waktu = null;
                $pengajuan->ruangan = null;
                $pengajuan->dosen_penguji_1 = null;
                $pengajuan->dosen_penguji_2 = null;
            } else {
                // Reset rejection reason jika status bukan ditolak
                $pengajuan->rejection_reason = null;
            }

            $pengajuan->save();

            $statusText = $request->status === 'diterima' ? 'diterima' : ($request->status === 'ditolak' ? 'ditolak' : 'diajukan kembali');

            return redirect()
                ->back()
                ->with('success', "Status pengajuan berhasil diubah menjadi {$statusText}!");
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Form untuk reschedule jadwal (karena ditolak dosen)
     */
    public function showRescheduleForm($id)
    {
        $pengajuan = PengajuanSidang::findOrFail($id);
        $dosens = Dosen::orderBy('nama', 'asc')->get();

        return view('admin.reschedule-form', compact('pengajuan', 'dosens'));
    }

    /**
     * Proses reschedule jadwal
     */
    public function reschedule(Request $request, $id)
    {
        $request->validate([
            'tanggal_ujian' => 'required|date|after_or_equal:today',
            'waktu' => 'required|date_format:H:i',
            'ruangan' => 'required|string|max:50',
            'dosen_penguji_1' => 'required|exists:dosens,id',
            'dosen_penguji_2' => 'required|exists:dosens,id|different:dosen_penguji_1',
            'rejection_reason' => 'nullable|string|max:500', // Catatan admin untuk perubahan
        ]);

        try {
            DB::beginTransaction();

            $pengajuan = PengajuanSidang::findOrFail($id);

            // Validasi konflik jadwal
            $konflikRuangan = PengajuanSidang::where('ruangan', $request->ruangan)
                ->where('jenis_sidang', $pengajuan->jenis_sidang)
                ->where('tanggal_ujian', $request->tanggal_ujian)
                ->where('waktu', $request->waktu)
                ->where('status', 'diterima')
                ->where('id', '!=', $id)
                ->exists();

            if ($konflikRuangan) {
                return redirect()
                    ->back()
                    ->with('error', 'Ruangan sudah terpakai pada waktu tersebut!')
                    ->withInput();
            }

            // Update pengajuan dengan jadwal baru
            $pengajuan->update([
                'tanggal_ujian' => $request->tanggal_ujian,
                'waktu' => $request->waktu,
                'ruangan' => $request->ruangan,
                'dosen_penguji_1' => $request->dosen_penguji_1,
                'dosen_penguji_2' => $request->dosen_penguji_2,
                'status' => 'diterima',
                'rejection_reason' => $request->rejection_reason, // Catatan perubahan jadwal
            ]);

            DB::commit();

            return redirect()
                ->route('admin.pengajuan.index')
                ->with('success', 'Jadwal sidang berhasil di-reschedule!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal melakukan reschedule jadwal: ' . $e->getMessage());
        }
    }

    /**
     * Delete pengajuan
     */
    public function destroy($id)
    {
        try {
            $pengajuan = PengajuanSidang::findOrFail($id);

            // Cek apakah ada jadwal yang sudah terbuat
            if ($pengajuan->status === 'diterima' && $pengajuan->tanggal_ujian) {
                return redirect()
                    ->back()
                    ->with('error', 'Tidak dapat menghapus pengajuan yang sudah dijadwalkan!');
            }

            $pengajuan->delete();

            return redirect()
                ->route('admin.pengajuan.index')
                ->with('success', 'Pengajuan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus pengajuan: ' . $e->getMessage());
        }
    }

    // Method untuk verifikasi dokumen
    public function verifikasiDokumen(Request $request, $id)
    {
        $request->validate([
            'catatan_dokumen' => 'nullable|string|max:500',
        ]);

        try {
            $pengajuan = PengajuanSidang::findOrFail($id);

            // Pastikan dokumen lengkap sebelum diverifikasi
            if (!$pengajuan->dokumen_lengkap) {
                return redirect()
                    ->back()
                    ->with('error', 'Dokumen belum lengkap, tidak dapat diverifikasi.');
            }

            $pengajuan->update([
                'dokumen_diverifikasi' => true,
                'catatan_dokumen' => $request->catatan_dokumen,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Dokumen berhasil diverifikasi!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal memverifikasi dokumen: ' . $e->getMessage());
        }
    }

    // Method untuk menolak verifikasi dokumen
    public function tolakDokumen(Request $request, $id)
    {
        $request->validate([
            'catatan_dokumen' => 'required|string|min:10|max:500',
        ]);

        try {
            $pengajuan = PengajuanSidang::findOrFail($id);

            $pengajuan->update([
                'dokumen_diverifikasi' => false,
                'catatan_dokumen' => $request->catatan_dokumen,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Verifikasi dokumen ditolak dengan catatan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak verifikasi dokumen: ' . $e->getMessage());
        }
    }
    // Di method upload/store dokumen
    public function storeDokumen(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'jenis_dokumen' => 'required|in:draft_proposal,khs_100_sks,khs_metodologi,bimbingan_pembimbing1,bimbingan_pembimbing2,sertifikat_ept,sidang_tingkat1,dokumen_tambahan',
            'pengajuan_sidang_id' => 'required|exists:pengajuan_sidangs,id'
        ]);

        try {
            $file = $request->file('file');

            // Generate nama file unik
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Simpan file ke storage
            $path = $file->storeAs('dokumen/' . $request->jenis_dokumen, $fileName, 'public');

            // Simpan ke database
            $dokumen = DokumenPengajuan::create([
                'pengajuan_sidang_id' => $request->pengajuan_sidang_id,
                'jenis_dokumen' => $request->jenis_dokumen,
                'nama_asli' => $file->getClientOriginalName(),
                'nama_file' => $fileName,
                'path_file' => $path,
                'url' => Storage::url($path), // SIMPAN URL DISINI
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension(),
                'terverifikasi' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diupload',
                'data' => $dokumen
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload dokumen: ' . $e->getMessage()
            ], 500);
        }
    }
}
