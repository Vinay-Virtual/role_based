<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsUser;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/** Route for Users **/
Route::middleware(['auth', 'verified', IsUser::class])->group(function () {
    Route::get('/dashboard', function () { return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    //Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/** Route for Admin **/
Route::middleware(['auth', IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AdminController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [AdminController::class, 'destroy'])->name('profile.destroy');


    Route::get('/users', [AdminUserController::class, 'usersList'])->name('users');
    Route::get('/users/{user}/view', [AdminUserController::class, 'viewUser'])->name('users.view');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'editUser'])->name('users.edit');
    Route::patch('/users/{user}', [AdminUserController::class, 'updateUser'])->name('users.update');
    Route::get('/users/{user}/delete', [AdminUserController::class, 'deleteUser'])->name('users.delete');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroyUser'])->name('users.destroy');
});


require __DIR__ . '/auth.php';
