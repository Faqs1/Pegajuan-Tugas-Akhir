<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;


class MicrosoftAuthController extends Controller
{
    public function redirectToMicrosoft()
    {
        return Socialite::driver('microsoft')->redirect();
    }
    public function handleMicrosoftCallback()
    {
        try{
            $microsoftUser =  Socialite::driver('microsoft')->user();
        //Untuk mengecek Domain
            $email = $microsoftUser->getEmail();
            $domain = substr(strrchr($email, "@"),1);

        //Validasi Domain TElU
        $allowedDomains =[
            'telkomuniversity.ac.id', //Untuk Dosen dan Pegawai
            'student.telkomuniversity.ac.id' //Untuk Mahasiswa
        ];

        if(!in_array($domain, $allowedDomains)){
            return redirect()->route('login')
            ->with('error', "Login Gagal");
        }
        //Cek user atau buat  user
        $user =$this->findOrCreateUser($microsoftUser, $domain);

        //Login User
        Auth::login($user, true);
        return $this->redirectToDashboard($user);

        }catch(\Exception $e){
            Log::error('Microsoft Auth Error: ' .$e->getMessage());
            return redirect()->route('login')
            ->with('Error','Terjadi kesalahan saat login, Silahkan coba kembali');
        }
    }
    private function findOrCreateUser($microsoftUser, $domain){
        $user =User::where('email',$microsoftUser->getEmail())->first();

        if($user){
            return $user;
        }
        //Exctract username dari email (email @)
        $username =strstr($microsoftUser->geyEmail(),'@', true);

        //Tentukan role berdasarkan Domain
        $role=$domain ==='student.telkomuniversity.ac.id' ? 'mahasiswa' : 'dosen';

        //Untuk mahasiswa, extract Nim dari username
        $nim = null;
        $nip =null;

        if($role ==='mahasiswa'){
            $nim = $username;
        }else{
            $nip=$username;
        }
        return User::create([
             'name' => $microsoftUser->getName() ?? $username,
            'email' => $microsoftUser->getEmail(),
            'nim' => $nim,
            'nip' => $nip,
            'password' => Hash::make(Str::random(24)), // Random password untuk SSO
            'role' => $role,
            'email_verified_at' => now(), // Email sudah terverifikasi oleh Microsoft
            'microsoft_id' => $microsoftUser->getId(),
        ]);
    }
     private function redirectToDashboard($user)
    {
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'dosen':
                return redirect()->route('dosen.dashboard');
            case 'mahasiswa':
                return redirect()->route('mahasiswa.dashboard');
            default:
                return redirect('/home');
        }
    }
}
