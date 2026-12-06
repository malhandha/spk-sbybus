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
// LOGIN
// ======================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

});


// ======================================================
// DASHBOARD SEMUA ROLE
// ======================================================

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // DASHBOARD USER
    Route::get('/dashboard/user', [RoleDashboardController::class, 'user'])
        ->middleware('role:User')
        ->name('dashboard.user');

    // DASHBOARD MANAGER
    Route::get('/dashboard/manager', [RoleDashboardController::class, 'manager'])
        ->middleware('role:Manager')
        ->name('dashboard.manager');

    // DASHBOARD KEPALA CABANG
    Route::get('/dashboard/kepala-cabang', [RoleDashboardController::class, 'kepalaCabang'])
        ->middleware('role:Kepala Cabang')
        ->name('dashboard.kepala-cabang');

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});


// ======================================================
// FITUR ADMIN
// ======================================================

Route::middleware(['auth', 'role:Admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // DASHBOARD SUPER ADMIN
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])
            ->name('dashboard');    

        // MANAJEMEN USER

        Route::resource('users', UserController::class)
            ->except(['show']);

        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('users.status');


        // MANAJEMEN OPERATOR

        Route::resource('operators', OperatorController::class)
            ->except(['show']);

        Route::patch('/operators/{operator}/status', [OperatorController::class, 'toggleStatus'])
            ->name('operators.status');


        // MANAJEMEN KRITERIA

        Route::resource('criterias', CriteriaController::class)
            ->except(['show']);

        Route::patch('/criterias/{criteria}/status', [CriteriaController::class, 'toggleStatus'])
            ->name('criterias.status');


        // PROFIL AHP

        Route::get('/ahp', [AhpProfileController::class, 'index'])
            ->name('ahp.index');

        Route::get('/ahp/create', [AhpProfileController::class, 'create'])
            ->name('ahp.create');

        Route::post('/ahp', [AhpProfileController::class, 'store'])
            ->name('ahp.store');

        Route::get('/ahp/{ahp}/edit', [AhpProfileController::class, 'edit'])
            ->name('ahp.edit');

        Route::put('/ahp/{ahp}', [AhpProfileController::class, 'update'])
            ->name('ahp.update');

        Route::delete('/ahp/{ahp}', [AhpProfileController::class, 'destroy'])
            ->name('ahp.destroy');

        Route::get('/ahp/{ahp}/comparisons', [AhpProfileController::class, 'comparisons'])
            ->name('ahp.comparisons');

        Route::post('/ahp/{ahp}/calculate', [AhpProfileController::class, 'calculate'])
            ->name('ahp.calculate');

        Route::get('/ahp/{ahp}/result', [AhpProfileController::class, 'result'])
            ->name('ahp.result');

        Route::get('/ahp/{ahp}', [AhpProfileController::class, 'show'])
            ->name('ahp.show');


        // SESI PENILAIAN

        Route::get('/assessments', [AssessmentSessionController::class, 'index'])
            ->name('assessments.index');

        Route::get('/assessments/create', [AssessmentSessionController::class, 'create'])
            ->name('assessments.create');

        Route::post('/assessments', [AssessmentSessionController::class, 'store'])
            ->name('assessments.store');

        Route::get('/assessments/{session}', [AssessmentSessionController::class, 'show'])
            ->name('assessments.show');

        Route::delete('/assessments/{session}', [AssessmentSessionController::class, 'destroy'])
            ->name('assessments.destroy');


        // PENILAIAN BUS

        Route::post('/assessments/{session}/scores', [BusAssessmentController::class, 'store'])
            ->name('assessments.scores.store');

        Route::get('/assessments/{session}/buses/{bus}', [BusAssessmentController::class, 'show'])
            ->name('assessments.buses.show');

        Route::get('/assessments/{session}/buses/{bus}/edit', [BusAssessmentController::class, 'edit'])
            ->name('assessments.buses.edit');

        Route::post('/assessments/{session}/buses/{bus}/scores', [BusAssessmentController::class, 'store'])
            ->name('assessments.buses.scores.store');


        // MANAJEMEN RUTE

        Route::resource('routes', RouteController::class)
            ->except(['show']);

        Route::patch('/routes/{route}/status', [RouteController::class, 'toggleStatus'])
            ->name('routes.status');


        // MANAJEMEN BUS

        Route::resource('buses', BusController::class)
            ->except(['show']);

        Route::patch('/buses/{bus}/toggle-status', [BusController::class, 'toggleStatus'])
            ->name('buses.toggle-status');


        // PERHITUNGAN SPK

        Route::post('/assessments/{session}/calculate', [CalculationController::class, 'store'])
            ->name('assessments.calculate');

        Route::get('/assessments/{session}/results/{run}', [CalculationController::class, 'show'])
            ->name('assessments.results.show');


        // REPORTING

        Route::get('/reporting', [ReportingController::class, 'index'])
            ->name('reporting.index');

        Route::get('/reporting/{run}/excel', [ReportingController::class, 'exportExcel'])
            ->name('reporting.excel');

        Route::get('/reporting/{run}/pdf', [ReportingController::class, 'exportPdf'])
            ->name('reporting.pdf');

    });
