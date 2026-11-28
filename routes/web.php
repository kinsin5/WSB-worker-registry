
<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkEntryController;
use App\Http\Controllers\WorkEntryCommentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('landing');

Auth::routes(['verify' => true]);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::middleware('role:admin')
        ->get('/admin', [HomeController::class, 'admin'])
        ->name('dashboard.admin');

    Route::middleware('role:admin,supervisor')
        ->get('/supervisor', [HomeController::class, 'supervisor'])
        ->name('dashboard.supervisor');

    Route::middleware('role:employee')
        ->get('/employee', [HomeController::class, 'employee'])
        ->name('dashboard.employee');

    Route::middleware('role:admin')->group(function () {
        Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
        Route::post('/admin/users/delete', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/admin/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');
    });

    Route::middleware('role:admin,supervisor')->group(function () {
        Route::get('/work-entries/create', [WorkEntryController::class, 'create'])->name('work-entries.create');
        Route::post('/work-entries', [WorkEntryController::class, 'store'])->name('work-entries.store');
    });

    Route::get('/work-entries', [WorkEntryController::class, 'index'])->name('work-entries.index');

    Route::post('/work-entries/{workEntry}/comments', [WorkEntryCommentController::class, 'store'])
        ->name('work-entry-comments.store');
});
