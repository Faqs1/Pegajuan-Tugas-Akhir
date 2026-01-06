<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Dosen;
use App\Models\Mahasiswa;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        // Ambil parameter filter
        $role = $request->get('role', 'all');
        $search = $request->get('search');
        
        // Query dengan filter
        $users = User::byRole($role)
                    ->search($search)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10)
                    ->withQueryString();
        
        // Statistik
        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $dosenCount = User::where('role', 'dosen')->count();
        $mahasiswaCount = User::where('role', 'mahasiswa')->count();
        
        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'adminCount',
            'dosenCount',
            'mahasiswaCount',
            'role',
            'search'
        ));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:admin,dosen,mahasiswa',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'nim' => 'required_if:role,mahasiswa|nullable|string|max:20|unique:users',
            'nip' => 'required_if:role,dosen|nullable|string|max:20|unique:users',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'prodi' => 'nullable|string|max:100',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'nim' => $validated['nim'] ?? null,
            'nip' => $validated['nip'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'prodi' => $validated['prodi'] ?? null,
        ]);

        // Jika perlu, buat record di tabel mahasiswa/dosen terpisah
        if ($validated['role'] === 'mahasiswa' && $validated['nim']) {
            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $validated['nim'],
                'nama' => $validated['name'],
                'email' => $validated['email'],
                'prodi' => $validated['prodi'] ?? 'Teknik Informatika',
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        } elseif ($validated['role'] === 'dosen' && $validated['nip']) {
            Dosen::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'nama' => $validated['name'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Display user details.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        
        // Load data berdasarkan role
        if ($user->role === 'mahasiswa') {
            $user->load('pengajuanSidangs');
        } elseif ($user->role === 'dosen') {
            // Tambahkan relasi untuk dosen jika ada
        }
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:admin,dosen,mahasiswa',
            'nim' => 'required_if:role,mahasiswa|nullable|string|max:20|unique:users,nim,' . $id,
            'nip' => 'required_if:role,dosen|nullable|string|max:20|unique:users,nip,' . $id,
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'prodi' => 'nullable|string|max:100',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'nim' => $validated['nim'] ?? null,
            'nip' => $validated['nip'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'prodi' => $validated['prodi'] ?? null,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Show form for changing password.
     */
    public function changePassword($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.change-password', compact('user'));
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request, $id)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Password berhasil diubah!');
    }

    /**
     * Delete user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Cek jika user memiliki pengajuan
        if ($user->pengajuanSidangs()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Tidak dapat menghapus user yang memiliki pengajuan sidang!');
        }
        
        // Hapus data terkait di tabel lain
        if ($user->role === 'mahasiswa') {
            \App\Models\Mahasiswa::where('user_id', $user->id)->delete();
        } elseif ($user->role === 'dosen') {
            \App\Models\Dosen::where('user_id', $user->id)->delete();
        }
        
        $user->delete();
        
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}