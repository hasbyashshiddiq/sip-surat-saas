<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SuperAdminPaymentController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

// Halaman Publik Multi-Halaman
Route::get('/', [PublicPageController::class, 'home'])->name('landing');
Route::get('/masalah-solusi', [PublicPageController::class, 'masalahSolusi'])->name('pages.masalah');
Route::get('/fitur', [PublicPageController::class, 'fitur'])->name('pages.fitur');
Route::get('/alur-kerja', [PublicPageController::class, 'alurKerja'])->name('pages.alur');
Route::get('/harga', [PublicPageController::class, 'harga'])->name('pages.harga');
Route::get('/faq', [PublicPageController::class, 'faq'])->name('pages.faq');

// Verifikasi Publik Keaslian TTE & QR Code
Route::get('/verifikasi/{hash?}', [VerificationController::class, 'show'])->name('verify.letter');

// Verifikasi Email Pembayaran Sekolah (bisa dibuka langsung dari email tanpa login)
Route::get('/pembayaran/verifikasi-email/{token}', [PaymentController::class, 'verifyEmail'])->name('payments.verifyEmail');

// Autentikasi Multi-Sekolah
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Panel Super Admin (Pengelola Platform SIP Surat)
Route::middleware(['auth', EnsureSuperAdmin::class])
    ->prefix('super-admin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/schools/{school}', [SuperAdminController::class, 'showSchool'])->name('schools.show');
        Route::patch('/schools/{school}/toggle-status', [SuperAdminController::class, 'toggleStatus'])->name('schools.toggle');
        Route::put('/schools/{school}/plan', [SuperAdminController::class, 'updatePlan'])->name('schools.plan');
        Route::delete('/schools/{school}', [SuperAdminController::class, 'deleteSchool'])->name('schools.delete');
        Route::get('/export/schools', [SuperAdminController::class, 'exportSchools'])->name('schools.export');
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users');

        // Pengelola Pembayaran & Pengaturan QRIS/Harga
        Route::get('/pembayaran', [SuperAdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('/pembayaran/manual', [SuperAdminPaymentController::class, 'storeManual'])->name('payments.manual');
        Route::patch('/pembayaran/{payment}/approve', [SuperAdminPaymentController::class, 'approve'])->name('payments.approve');
        Route::patch('/pembayaran/{payment}/reject', [SuperAdminPaymentController::class, 'reject'])->name('payments.reject');
        Route::post('/pembayaran/{payment}/resend-email', [SuperAdminPaymentController::class, 'resendEmail'])->name('payments.resendEmail');
        Route::delete('/pembayaran/{payment}', [SuperAdminPaymentController::class, 'destroy'])->name('payments.destroy');
        Route::get('/pembayaran/export', [SuperAdminPaymentController::class, 'export'])->name('payments.export');

        Route::get('/pengaturan-pembayaran', [SuperAdminPaymentController::class, 'editSettings'])->name('paymentSettings.edit');
        Route::post('/pengaturan-pembayaran', [SuperAdminPaymentController::class, 'updateSettings'])->name('paymentSettings.update');
    });

// Ruang Kerja Sekolah (Multi-Halaman per Menu)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/workspace', fn () => redirect()->route('workspace.page', 'dashboard'))->name('workspace.index');

    // Halaman Pembayaran Paket untuk Admin Sekolah
    Route::get('/workspace/pembayaran', [PaymentController::class, 'schoolPage'])->name('workspace.payments');
    Route::post('/workspace/pembayaran', [PaymentController::class, 'submit'])->name('workspace.payments.submit');

    Route::get('/workspace/{page}', [WorkspaceController::class, 'index'])
        ->whereIn('page', ['dashboard', 'buat-surat', 'status-surat', 'validasi-tte', 'surat-masuk', 'arsip-surat', 'kelola-tim', 'pengaturan'])
        ->name('workspace.page');

    Route::post('/workspace/letters', [WorkspaceController::class, 'storeLetter'])->name('letters.store');
    Route::get('/workspace/letters/{letter}/edit', [WorkspaceController::class, 'editLetter'])->name('letters.edit');
    Route::put('/workspace/letters/{letter}', [WorkspaceController::class, 'updateLetter'])->name('letters.update');
    Route::patch('/workspace/letters/{letter}/send-tte', [WorkspaceController::class, 'sendToTte'])->name('letters.sendTte');
    Route::post('/workspace/letters/{letter}/sign-tte', [WorkspaceController::class, 'signTte'])->name('letters.signTte');
    Route::patch('/workspace/letters/{letter}/return-tu', [WorkspaceController::class, 'returnToTu'])->name('letters.returnTu');
    Route::post('/workspace/reset-tte-pin', [WorkspaceController::class, 'resetTtePin'])->name('tte.resetPin');

    Route::post('/workspace/incoming-letters', [WorkspaceController::class, 'storeIncoming'])->name('incoming.store');
    Route::patch('/workspace/incoming-letters/{incomingLetter}/status', [WorkspaceController::class, 'updateIncomingStatus'])->name('incoming.status');

    Route::post('/workspace/team', [WorkspaceController::class, 'storeTeamUser'])->name('team.store');
    Route::delete('/workspace/team/{member}', [WorkspaceController::class, 'deleteTeamUser'])->name('team.delete');

    Route::get('/workspace/export/{type}', [WorkspaceController::class, 'exportAgenda'])->whereIn('type', ['keluar', 'masuk'])->name('agenda.export');
    Route::post('/workspace/settings', [WorkspaceController::class, 'updateSettings'])->name('settings.update');
    Route::get('/workspace/letters/{letter}/print', [WorkspaceController::class, 'printLetter'])->name('letters.print');
});