<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\TingkatanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login']);

// group auth
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    //user
    Route::post('/admin/user', [UserController::class, 'userStore']);
    Route::put('/admin/user/{user}', [UserController::class, 'userUpdate']);
    Route::delete('/admin/user/{user}', [UserController::class, 'userDelete']);

    Route::middleware('role:admin')->group(function () {

        Route::post('/register', [AuthController::class, 'register']);
        // jenis
        Route::post('/admin/jenis', [JenisController::class, 'jenisStore']);
        Route::put('/admin/jenis/{jenis}', [JenisController::class, 'jenisUpdate']);
        Route::delete('/admin/jenis/{jenis}', [JenisController::class, 'jenisDelete']);

        // tingkatan

        Route::post('/admin/tingkatan', [TingkatanController::class, 'tingkatanStore']);
        Route::put('/admin/tingkatan/{tingkatan}', [TingkatanController::class, 'tingkatanUpdate']);
        Route::delete('/admin/tingkatan/{tingkatan}', [TingkatanController::class, 'tingkatanDelete']);

        // kelas
        Route::post('/admin/kelas', [KelasController::class, 'kelasStore']);
        Route::put('/admin/kelas/{kelas}', [KelasController::class, 'kelasUpdate']);
        Route::delete('/admin/kelas/{kelas}', [KelasController::class, 'kelasDelete']);

        // ruangan
        Route::post('/admin/ruangan', [RuanganController::class, 'ruanganStore']);
        Route::put('/admin/ruangan/{ruangan}', [RuanganController::class, 'ruanganUpdate']);
        Route::delete('/admin/ruangan/{ruangan}', [RuanganController::class, 'ruanganDelete']);

        //dashboard
        Route::get('/dashboard', [UserController::class, 'dashboardStats']);

        // jadwal
        Route::post('/jadwal', [JadwalController::class, 'store']);
        Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update']);
        Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy']);

        //pengumuman
        Route::post('/pengumuman', [PengumumanController::class, 'store']);
        Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update']);
        Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy']);
    });

    // public
    Route::get('/jadwal', [JadwalController::class, 'index']);
    Route::get('/admin/user', [UserController::class, 'userIndex']);
    Route::get('/admin/ruangan', [RuanganController::class, 'ruanganIndex']);
    Route::get('/admin/kelas', [KelasController::class, 'kelasIndex']);
    Route::get('/admin/tingkatan', [TingkatanController::class, 'tingkatanIndex']);
    Route::get('/admin/jenis', [JenisController::class, 'jenisIndex']);
    Route::get('/pengumuman', [PengumumanController::class, 'index']);
    Route::post('/user/reset-password/{user}', [UserController::class, 'userResetPassword']);
    Route::get('/pengajar/dashboard', [UserController::class, 'dashboardPengajar']);


    // lockscreen
    Route::post('/admin/verify-password', [UserController::class, 'verifyPassword']);



    // barcode
    Route::get('/barcode', [BarcodeController::class, 'index']);
    Route::get('/barcode/generate/{hari}', [BarcodeController::class, 'generateForDay']);
    Route::post('/barcode/regenerate-all', [BarcodeController::class, 'regenerateAll']);

    // absensi
    Route::post('/absensi/tandai', [AbsensiController::class, 'tandai']);
    Route::post('/absensi/scan', [AbsensiController::class, 'scan']);
    Route::get('/absensi/dashboard/{siswa_id}', [AbsensiController::class, 'dashboard']);
    Route::get('/absensi/rekap/jadwal/{jadwal_id}', [AbsensiController::class, 'rekapByJadwal']);
    Route::get('/absensi', [AbsensiController::class, 'index']);
});
