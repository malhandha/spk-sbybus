<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\OperatorController;
use App\Http\Controllers\SuperAdmin\CriteriaController;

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
    });

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
