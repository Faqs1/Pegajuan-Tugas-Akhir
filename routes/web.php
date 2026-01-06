<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Admin\PlottingAdmin;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DosenAuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\auth\RegisterController;
use App\Http\Controllers\PengajuanSidangController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\MicrosoftAuthController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\MahasiswaMiddleware;
use App\Http\Middleware\DosenMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\PdfViewController;

// Microsoft Auth Routes
Route::get('/auth/microsoft', [MicrosoftAuthController::class, 'redirectToMicrosoft'])
    ->name('microsoft.login');

Route::get('/auth/microsoft/callback', [MicrosoftAuthController::class, 'handleMicrosoftCallback'])
    ->name('microsoft.callback');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Register Routes
Route::get('/register/mahasiswa', [RegisterController::class, 'showRegistrationMahasiswaForm'])->name('register');
Route::post('/register/mahasiswa', [RegisterController::class, 'registerMahasiswa'])->name('register.mahasiswa');

Route::get('/register/dosen', [RegisterController::class, 'showDosenRegistrationForm'])->name('register.dosen.form');
Route::post('/register/dosen', [RegisterController::class, 'registerDosen'])->name('register.dosen');

Route::get('/register/admin', [RegisterController::class, 'showAdminRegistrationForm'])->name('register.admin.form');
Route::post('/register/admin', [RegisterController::class, 'registerAdmin'])->name('register.admin');

// ============ DASHBOARD REDIRECT ============
Route::get('/dashboard', function () {
    $user = Auth::user();

    if(!$user){
        return redirect()->route('login');
    }
    Log::info('User role: ' . $user->role . ', ID: ' . $user->id);

switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'dosen':
            return redirect()->route('dosen.dashboard');
        case 'mahasiswa':
            return redirect()->route('mahasiswa.dashboard');
        default:
            Auth::logout();
            return redirect()->route('login')->with('error', 'Role tidak dikenali.');
    }
})->middleware('auth')->name('dashboard');

// ============ MAHASISWA ROUTES ============

Route::middleware(['auth',MahasiswaMiddleware::class])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [PengajuanSidangController::class, 'dashboard'])->name('dashboard');

    Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
        Route::get('/create', [PengajuanSidangController::class, 'create'])->name('create');
        Route::post('/', [PengajuanSidangController::class, 'store'])->name('store');
        Route::get('/{id}', [PengajuanSidangController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PengajuanSidangController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PengajuanSidangController::class, 'update'])->name('update');
        Route::delete('/{id}', [PengajuanSidangController::class, 'destroy'])->name('destroy');
           Route::patch('/{id}/verifikasi-dokumen', [AdminController::class, 'verifikasiDokumen'])
            ->name('verifikasi-dokumen');
            
        Route::patch('/{id}/tolak-dokumen', [AdminController::class, 'tolakDokumen'])
            ->name('tolak-dokumen');

          // TAMBAHKAN ROUTE UNTUK STEP-BY-STEP
        Route::post('/step1', [PengajuanSidangController::class, 'storeStep1'])->name('store.step1');
        Route::get('/upload-dokumen', [PengajuanSidangController::class, 'uploadDokumenForm'])->name('upload-dokumen');
        Route::post('/step2', [PengajuanSidangController::class, 'storeStep2'])->name('store.step2');
    });

});


// ============ ADMIN ROUTES ============
// Admin Routes
Route::middleware(['auth',AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');  
     Route::prefix('pengajuan')->name('pengajuan.')->group(function () {   
        Route::get('/', [AdminController::class, 'index'])->name('index'); // Menerima parameter tipe
        Route::post('/plotting', [AdminController::class, 'plotSchedule'])->name('plotting');
        Route::get('/{id}', [AdminController::class, 'show'])->name('show');
        Route::patch('/{id}/status', [AdminController::class, 'updateStatus'])->name('update-status');
        Route::patch('/{id}/reset-to-new', [AdminController::class, 'resetToNew'])->name('reset-to-new');
        Route::post('/{id}/handle-dosen-approval', [AdminController::class, 'handleDosenApproval'])
            ->name('handle-dosen-approval');
        Route::get('/{id}/reschedule', [AdminController::class, 'showRescheduleForm'])->name('reschedule-form');
        Route::post('/{id}/reschedule', [AdminController::class, 'reschedule'])->name('reschedule');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('destroy');
    });
      Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}', [UserController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');

        // Password Management
        Route::get('/{id}/change-password', [UserController::class, 'showChangePasswordForm'])->name('change-password');
        Route::post('/{id}/change-password', [UserController::class, 'changePassword'])->name('change-password.update');
        Route::post('/{id}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
    });
});


Route::get('/pdf-viewer', [PdfViewController::class, 'show'])->name('pdf.viewer');

// ============ DOSEN ROUTES ============
Route::middleware(['auth', DosenMiddleware::class])->prefix('dosen')->name('dosen.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\DosenController::class, 'dashboard'])->name('dashboard');

    // Pengajuan Management
    Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
        Route::get('/', [DosenController::class, 'index'])->name('index');
        Route::get('/{id}', [DosenController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [DosenController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [DosenController::class, 'reject'])->name('reject');
    });
      Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [DosenController::class, 'notificationsIndex'])->name('index'); // dosen.notifications.index
        Route::post('/{id}/read', [DosenController::class, 'markAsRead'])->name('read'); // dosen.notifications.read
        Route::post('/read-all', [DosenController::class, 'markAllAsRead'])->name('read-all'); // dosen.notifications.read-all
    });






    // Additional Routes
    Route::get('/jadwal', function () {
        return view('dosen.jadwal');
    })->name('jadwal');

    Route::get('/riwayat', function () {
        return view('dosen.riwayat');
    })->name('riwayat');

    Route::get('/profile', function () {
        return view('dosen.profile');
    })->name('profile');
});

//=======================NOTIFIKASI======================

// ============ WELCOME PAGE ============
Route::get('/', function () {
    return view('welcome');
});
