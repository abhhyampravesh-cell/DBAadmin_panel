<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
        return redirect()->route('employee.dashboard');
    }
    return redirect()->route('admin.dashboard');
});

Route::prefix('admin')->name('admin.')->group(function () {


    // Guest routes (Unauthenticated)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
        Route::post('/signup', [AuthController::class, 'signup']);
    });

    
     // NOted routes are written for admin..................

    // Protected routes for Admin
    Route::middleware('auth:admin')->group(function () {
        Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
        
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/visitors', [AdminController::class, 'visitors'])->name('visitors');
        Route::get('/ssi-list', [AdminController::class, 'getCompanyWiseSSI'])->name('ssi_list');
        
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
        Route::get('/users/{id}/edit', [AdminController::class, 'edit'])->name('users.edit');

        // for user list can edit,delete or changes status
        Route::put('/users/{id}', [AdminController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'delete'])->name('users.delete');
        Route::put('/users/{id}/status', [AdminController::class, 'changeStatus'])->name('users.status');


        // for visitors
        Route::get('/visitors/{id}/edit', [AdminController::class, 'editVisitor'])->name('visitors.edit');
        Route::put('/visitors/{id}', [AdminController::class, 'updateVisitor'])->name('visitors.update');
        Route::delete('/visitors/{id}', [AdminController::class, 'deleteVisitor'])->name('visitors.delete');
    });
});


// Noted:: for employees routes are written below......

Route::prefix('employee')->name('employee.')->group(function () {
    // Protected routes for Employee
    Route::middleware('auth:web')->group(function () {
        Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
        
        Route::get('/dashboard', [AdminController::class, 'employeeDashboard'])->name('dashboard');
        Route::get('/visitors', [AdminController::class, 'visitors'])->name('visitors');
        Route::get('/ssi-list', [AdminController::class, 'getCompanyWiseSSI'])->name('ssi_list');
        
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

        // for visitors
        Route::get('/visitors/{id}/edit', [AdminController::class, 'editVisitor'])->name('visitors.edit');
        Route::put('/visitors/{id}', [AdminController::class, 'updateVisitor'])->name('visitors.update');
        Route::delete('/visitors/{id}', [AdminController::class, 'deleteVisitor'])->name('visitors.delete');
    });
});
