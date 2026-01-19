<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PerawatController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\KepegawaianController;
use App\Http\Controllers\DirekturController;

// Route Login (halaman utama)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.post');

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================
// ROUTE ADMIN (KEPALA PERAWAT)
// ============================================
Route::middleware(['auth', 'role:kepala perawat'])->prefix('admin')->group(function () {

    Route::get('/perawat/{id}', [AdminController::class, 'detailPerawat'])
        ->name('admin.perawat.detail');
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Pengajuan
    Route::get('/pengajuan', [AdminController::class, 'pengajuan'])->name('admin.pengajuan');
    Route::post('/pengajuan/process', [AdminController::class, 'processRequest'])->name('admin.process.request');

    // Kelola Jadwal
    Route::get('/kelola-jadwal', [ScheduleController::class, 'index'])->name('admin.kelola.jadwal');
    Route::post('/jadwal/tambah', [ScheduleController::class, 'store'])->name('admin.jadwal.store');
    Route::put('/jadwal/update/{id}', [ScheduleController::class, 'update'])->name('admin.jadwal.update');
    Route::delete('/jadwal/delete/{id}', [ScheduleController::class, 'destroy'])->name('admin.jadwal.destroy');

    // Tambah Perawat
    Route::get('/tambah-perawat', [AdminController::class, 'tambahPerawat'])->name('admin.tambah.perawat');
    Route::post('/tambah-perawat/store', [AdminController::class, 'storePerawat'])->name('admin.perawat.store');

    //request
    Route::post('/pengajuan/{id}/approve-jadwal', [RequestController::class, 'approveJadwal']);
    Route::post('/pengajuan/{id}/reject-jadwal', [RequestController::class, 'rejectJadwal']);
    
    // Fetch Schedule
    Route::get('/fetch-schedule', [AdminController::class, 'fetchSchedule'])->name('admin.fetch.schedule');
    Route::post('/tambah-jadwal', [AdminController::class, 'tambahJadwal'])->name('admin.tambah.jadwal');

    // schedule_requests
    Route::post('/pengajuan/schedule/approve/{id}', [AdminController::class, 'approveScheduleRequest'])->name('admin.approve.schedule.request');
    Route::post('/pengajuan/schedule/reject/{id}', [AdminController::class, 'rejectScheduleRequest'])->name('admin.reject.schedule.request');

    Route::get('/rekap-kehadiran', [AdminController::class, 'rekapKehadiran'])->name('admin.rekap.kehadiran');
    Route::get('/rekap-kehadiran/data', [AdminController::class, 'getRekapData'])->name('admin.rekap.data');
});

// ============================================
// ROUTE DIREKTUR
// ============================================
Route::middleware(['auth', 'role:direktur'])->prefix('direktur')->group(function () {
    
    // Dashboard Direktur
    Route::get('/dashboard', [DirekturController::class, 'dashboard'])->name('direktur.dashboard');

    // Pengajuan Direktur
    Route::get('/pengajuan', [DirekturController::class, 'pengajuan'])->name('direktur.pengajuan');
    
    // Process Perubahan Jadwal (Approve/Reject)
    Route::post('/pengajuan/jadwal/process', [DirekturController::class, 'processJadwal'])->name('direktur.process.jadwal');
    
    // Approve/Reject Cuti
    Route::post('/pengajuan/cuti/approve/{id}', [DirekturController::class, 'approveCuti'])->name('direktur.approve.cuti');
    Route::post('/pengajuan/cuti/reject/{id}', [DirekturController::class, 'rejectCuti'])->name('direktur.reject.cuti');

    // Daftar Perawat
    Route::get('/perawat', [DirekturController::class, 'perawat'])->name('direktur.perawat');

    Route::get('/rekap-kehadiran', [DirekturController::class, 'rekapKehadiran'])->name('direktur.rekap.kehadiran');
    Route::get('/rekap-kehadiran/data', [DirekturController::class, 'getRekapData'])->name('direktur.rekap.data');
});

// ============================================
// ROUTE PERAWAT (DIPERBAIKI - TIDAK ADA DUPLIKAT)
// ============================================
// ============================================
// ROUTE PERAWAT
// ============================================
Route::middleware(['auth', 'role:perawat'])->prefix('perawat')->group(function () {

    Route::get('/dashboard', [PerawatController::class, 'dashboard'])
        ->name('perawat.dashboard');

    Route::get('/pengajuan', [PerawatController::class, 'pengajuan'])
        ->name('perawat.pengajuan');

    Route::post('/pengajuan/submit', [PerawatController::class, 'submitRequest'])
        ->name('perawat.submit.request');

    // REQUEST JADWAL BARU
    Route::post('/request-jadwal/store', [PerawatController::class, 'storeRequestJadwal'])
        ->name('perawat.request.jadwal');

    Route::post('/update-photo', [PerawatController::class, 'updatePhoto'])
        ->name('perawat.updatePhoto');

    Route::post('/update-password', [PerawatController::class, 'updatePassword'])
        ->name('perawat.updatePassword');

    Route::get('/cetak-surat/{id}', [PerawatController::class, 'cetakSurat'])
        ->name('perawat.cetak.surat');

    // ROUTE AJUKAN PERUBAHAN JADWAL (POST SAJA, TANPA PARAMETER)
    Route::post('/ajukan', [PerawatController::class, 'submitAjukan'])
        ->name('perawat.ajukan');
});

// ============================================
// ROUTE KEPEGAWAIAN
// ============================================
Route::middleware(['auth', 'role:kepegawaian'])->group(function () {
    Route::get('/kepegawaian', function() {
        return redirect()->route('kepegawaian.jadwal');
    });
    
    // Dashboard (Daftar Perawat)
    Route::get('/kepegawaian/dashboard', [KepegawaianController::class, 'dashboard'])->name('kepegawaian.dashboard');
    
    // Perawat CRUD
    Route::post('/kepegawaian/perawat/store', [KepegawaianController::class, 'storePerawat'])->name('kepegawaian.store.perawat');
    Route::get('/kepegawaian/perawat/{id}/edit', [KepegawaianController::class, 'editPerawat'])->name('kepegawaian.edit.perawat');
    Route::put('/kepegawaian/perawat/{id}/update', [KepegawaianController::class, 'updatePerawat'])->name('kepegawaian.update.perawat');
    Route::delete('/kepegawaian/perawat/{id}/delete', [KepegawaianController::class, 'deletePerawat'])->name('kepegawaian.delete.perawat');
    
    // Detail & Upload File
    Route::get('/kepegawaian/perawat/{id}/detail', [KepegawaianController::class, 'detailPerawat'])->name('kepegawaian.detail');
    Route::post('/kepegawaian/perawat/{id}/upload', [KepegawaianController::class, 'uploadFile'])->name('kepegawaian.upload.file');
    Route::delete('/kepegawaian/perawat/{id}/file/{fileIndex}', [KepegawaianController::class, 'deleteFile'])->name('kepegawaian.delete.file');
    
    // Jadwal & Pengajuan
    Route::get('/kepegawaian/jadwal', [KepegawaianController::class, 'jadwal'])->name('kepegawaian.jadwal');
    Route::get('/kepegawaian/pengajuan', [KepegawaianController::class, 'pengajuan'])->name('kepegawaian.pengajuan');
    
    // Cetak Surat
    Route::post('/kepegawaian/cetak-surat/process', [KepegawaianController::class, 'cetakSuratProcess'])->name('kepegawaian.cetak.surat.process');
    Route::get('/kepegawaian/cetak-surat/{id}', [KepegawaianController::class, 'cetakSuratCuti'])->name('kepegawaian.cetak.surat');

    Route::get('/kepegawaian/rekap-kehadiran', [KepegawaianController::class, 'rekapKehadiran'])->name('kepegawaian.rekap.kehadiran');
    Route::get('/kepegawaian/rekap-kehadiran/data', [KepegawaianController::class, 'getRekapData'])->name('kepegawaian.rekap.data');
});