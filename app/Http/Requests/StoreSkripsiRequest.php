<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class StoreSkripsiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     // $user = Auth::user();
    //     //    // Pastikan bukan null dan method ada
    //     // return $user && method_exists($user, 'isMahasiswa') && $user->isMahasiswa();
    //     //  // Hanya mahasiswa yang boleh submit — sesuaikan jika pakai middleware
    //     //eturn Auth::check() && Auth::user()->isMahasiswa();
    //     // return auth()->check() && auth()->user()->isMahasiswa();
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'judul_ta' => 'required|string|max:1000',
            'latar_belakang' => 'required|string',
            'metode_penelitian' => 'required|string',
            'lab_skripsi' => 'nullable|string|max:255',
            'dosen_pem1' => 'nullable|string|max:255',
            'dosen_pem2' => 'nullable|string|max:255',
        ];
    }
}
