<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleDashboardController;

use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\OperatorController;
use App\Http\Controllers\SuperAdmin\CriteriaController;
use App\Http\Controllers\SuperAdmin\AhpProfileController;
use App\Http\Controllers\SuperAdmin\AssessmentSessionController;
use App\Http\Controllers\SuperAdmin\BusAssessmentController;
use App\Http\Controllers\SuperAdmin\RouteController;
use App\Http\Controllers\SuperAdmin\BusController;
use App\Http\Controllers\SuperAdmin\CalculationController;
use App\Http\Controllers\SuperAdmin\ReportingController;

// ======================================================
// HALAMAN UTAMA
// ======================================================
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// ======================================================
// AUTHENTICATION
// ======================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Fallback jika /logout diakses lewat GET (ketik URL manual / refresh)
Route::get('/logout', function () {
    return redirect()->route('login');
});
// ======================================================
// DASHBOARD MASING-MASING ROLE (DIPERTAHANKAN)
// ======================================================
Route::middleware('auth')->group(function () {

    // Pengarah Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Dashboard User
    Route::get('/dashboard/user', [RoleDashboardController::class, 'user'])
        ->middleware('role:User')
        ->name('dashboard.user');

    // Dashboard Manager
    Route::get('/dashboard/manager', [RoleDashboardController::class, 'manager'])
        ->middleware('role:Manager')
        ->name('dashboard.manager');

    // Dashboard Kepala Cabang
    Route::get('/dashboard/kepala-cabang', [RoleDashboardController::class, 'kepalaCabang'])
        ->middleware('role:Kepala Cabang')
        ->name('dashboard.kepala-cabang');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});

// ======================================================
// 1. AKSES SUPERADMIN & USER (BUAT SESI & INPUT/EDIT PENILAIAN)
// ======================================================
Route::middleware(['auth', 'role:Superadmin,Admin,User,Kepala Cabang'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Daftar Sesi Penilaian
        Route::get('/assessments', [AssessmentSessionController::class, 'index'])
            ->name('assessments.index');

        // Buat Sesi Penilaian (wajib di atas /assessments/{session})
        Route::get('/assessments/create', [AssessmentSessionController::class, 'create'])
            ->name('assessments.create');

        Route::post('/assessments', [AssessmentSessionController::class, 'store'])
            ->name('assessments.store');

        // Input & Edit Penilaian Bus (Massal per Sesi)
        Route::post('/assessments/{session}/scores', [BusAssessmentController::class, 'storeSessionScores'])
            ->name('assessments.scores.store');

        Route::get('/assessments/{session}/scores', function ($session) {
            return redirect()->route('superadmin.assessments.show', $session);
        });

        // Input & Edit Penilaian Bus Satuan
        Route::get('/assessments/{session}/buses/{bus}/edit', [BusAssessmentController::class, 'edit'])
            ->name('assessments.buses.edit');

        Route::post('/assessments/{session}/buses/{bus}/scores', [BusAssessmentController::class, 'store'])
            ->name('assessments.buses.scores.store');
    });

// ======================================================
// 2. AKSES SEMUA ROLE (LIHAT SESI, DETAIL BUS, & HASIL RANKING)
// ======================================================
Route::middleware(['auth', 'role:Superadmin,Admin,User,Manager,Kepala Cabang'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Daftar Sesi (agar Manager & Kepala Cabang bisa pilih sesi untuk lihat ranking)
        Route::get('/assessments', [AssessmentSessionController::class, 'index'])
            ->name('assessments.index');

        Route::get('/assessments/{session}', [AssessmentSessionController::class, 'show'])
            ->name('assessments.show');

        Route::get('/assessments/{session}/buses/{bus}', [BusAssessmentController::class, 'show'])
            ->name('assessments.buses.show');

        Route::get('/assessments/{session}/results/{run}', [CalculationController::class, 'show'])
            ->name('assessments.results.show');
    });

// ======================================================
// 3. KHUSUS SUPERADMIN / ADMIN (DASHBOARD ADMIN, MASTER DATA, AHP, HITUNG SPK)
// ======================================================
Route::middleware(['auth', 'role:Superadmin,Admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen User
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Manajemen Operator
        Route::resource('operators', OperatorController::class)->except(['show']);
        Route::patch('/operators/{operator}/status', [OperatorController::class, 'toggleStatus'])->name('operators.status');

        // Manajemen Kriteria
        Route::resource('criterias', CriteriaController::class)->except(['show']);
        Route::patch('/criterias/{criteria}/status', [CriteriaController::class, 'toggleStatus'])->name('criterias.status');

        // Manajemen Profil AHP
        Route::get('/ahp', [AhpProfileController::class, 'index'])->name('ahp.index');
        Route::get('/ahp/create', [AhpProfileController::class, 'create'])->name('ahp.create');
        Route::post('/ahp', [AhpProfileController::class, 'store'])->name('ahp.store');
        Route::get('/ahp/{ahp}/edit', [AhpProfileController::class, 'edit'])->name('ahp.edit');
        Route::put('/ahp/{ahp}', [AhpProfileController::class, 'update'])->name('ahp.update');
        Route::delete('/ahp/{ahp}', [AhpProfileController::class, 'destroy'])->name('ahp.destroy');
        Route::get('/ahp/{ahp}/comparisons', [AhpProfileController::class, 'comparisons'])->name('ahp.comparisons');
        Route::post('/ahp/{ahp}/calculate', [AhpProfileController::class, 'calculate'])->name('ahp.calculate');
        Route::get('/ahp/{ahp}/result', [AhpProfileController::class, 'result'])->name('ahp.result');
        Route::get('/ahp/{ahp}', [AhpProfileController::class, 'show'])->name('ahp.show');

        // Manajemen Rute
        Route::resource('routes', RouteController::class)->except(['show']);
        Route::patch('/routes/{route}/status', [RouteController::class, 'toggleStatus'])->name('routes.status');

        // Manajemen Bus
        Route::resource('buses', BusController::class)->except(['show']);
        Route::patch('buses/{bus}/toggle-status', [BusController::class, 'toggleStatus'])->name('buses.toggle-status');

    });

    // ======================================================
// 4. AKSES REPORTING (SUPERADMIN & MANAGER)
// ======================================================
Route::middleware(['auth', 'role:Superadmin,Admin,Manager,Kepala Cabang'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        Route::get('/reporting', [ReportingController::class, 'index'])
            ->name('reporting.index');

        Route::get('/reporting/{run}/excel', [ReportingController::class, 'exportExcel'])
            ->name('reporting.excel');

        Route::get('/reporting/{run}/pdf', [ReportingController::class, 'exportPdf'])
            ->name('reporting.pdf');

                    // Jalankan Perhitungan SPK
        Route::post('/assessments/{session}/calculate', [CalculationController::class, 'store'])
            ->name('assessments.calculate');        
        // Hapus Sesi Penilaian
        Route::delete('/assessments/{session}', [AssessmentSessionController::class, 'destroy'])
            ->name('assessments.destroy');
    });
