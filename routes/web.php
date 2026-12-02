<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use Illuminate\Auth\Access\AssessmentSession;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\OperatorController;
use App\Http\Controllers\SuperAdmin\CriteriaController;
use App\Http\Controllers\SuperAdmin\AhpProfileController;
use App\Http\Controllers\SuperAdmin\AssessmentSessionController;
use App\Http\Controllers\SuperAdmin\BusAssessmentController;
use App\Http\Controllers\SuperAdmin\RouteController;
use App\Http\Controllers\SuperAdmin\BusController;
use App\Http\Controllers\SuperAdmin\CalculationController;
// Redirect halaman utama
// Redirect halaman utama berdasarkan status login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('superadmin.dashboard');
    }

    return redirect()->route('login');
});
// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

// Superadmin
Route::middleware(['auth', 'role:Superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen User
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('users.status');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // Manajemen Operator
        Route::resource('operators', OperatorController::class)
            ->except(['show']);

        Route::patch('/operators/{operator}/status', [OperatorController::class, 'toggleStatus'])
            ->name('operators.status');


        // Manajemen Kriteria
        Route::resource('criterias', CriteriaController::class)
            ->except(['show']);

        Route::patch('/criterias/{criteria}/status', [CriteriaController::class, 'toggleStatus'])
            ->name('criterias.status');

        // Manajemen Profil AHP
        // AHP Profile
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

        // Sesi Penilaian
        Route::get('/assessments', [AssessmentSessionController::class, 'index'])
            ->name('assessments.index');

        Route::delete('/assessments/{session}', [AssessmentSessionController::class,  'destroy'])
            ->name('assessments.destroy');

        Route::get('/assessments/create', [AssessmentSessionController::class, 'create'])
            ->name('assessments.create');

        Route::post('/assessments', [AssessmentSessionController::class, 'store'])
            ->name('assessments.store');

        Route::get('/assessments/{session}', [AssessmentSessionController::class, 'show'])
            ->name('assessments.show');

        // Input Penilaian Bus
        Route::post('/assessments/{session}/scores', [BusAssessmentController::class, 'store'])
            ->name('assessments.scores.store');
        // Manajemen Rute
        Route::resource('routes', RouteController::class)
            ->except(['show']);

        Route::patch('/routes/{route}/status', [RouteController::class, 'toggleStatus'])
            ->name('routes.status');

        Route::resource('buses', BusController::class)
            ->except(['show']);

        Route::patch('buses/{bus}/toggle-status', [BusController::class, 'toggleStatus'])
            ->name('buses.toggle-status');
        Route::get(
            '/assessments/{session}/buses/{bus}',
            [BusAssessmentController::class, 'show']
        )->name('assessments.buses.show');

        Route::get(
            '/assessments/{session}/buses/{bus}/edit',
            [BusAssessmentController::class, 'edit']
        )->name('assessments.buses.edit');

        Route::post(
            '/assessments/{session}/buses/{bus}/scores',
            [BusAssessmentController::class, 'store']
        )->name('assessments.buses.scores.store');

        // Route::get(
        //     '/assessments/{session}/buses/{bus}/history',
        //     [BusAssessmentController::class, 'history']
        // )->name('assessments.buses.history');
        //penilaian setiap bus
        // Route::resource('assessment-sessions', AssessmentSessionController::class)
        //     ->only(['index', 'create', 'store', 'show', 'destroy']);


        Route::post(
            '/assessments/{session}/calculate',
            [CalculationController::class, 'store']
        )->name('assessments.calculate');

        Route::get(
            '/assessments/{session}/results/{run}',
            [CalculationController::class, 'show']
        )->name('assessments.results.show');
    });

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
