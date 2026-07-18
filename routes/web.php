<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TasksController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\TaskController as AdminTaskController;





Route::get('/', function () {
    return view('auth.login');
});
Route::get('/register', function () {
    return view('auth.register');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/dashboard', [AdminTaskController::class, 'index'])->name('dashboard');
Route::middleware(['auth', 'isAdmin', 'verified'])->group(function () {
    Route::get('/admin/tasks/{task}', [AdminTaskController::class, 'show'])->name('admin.tasks.show');

    // Add task
    Route::post('/tasks', [AdminTaskController::class, 'store'])->name('admin.tasks.store');

    // Task review page
    Route::get('/admin/tasks/{task}', [AdminTaskController::class, 'show'])->name('admin.tasks.show');


    Route::put('/admin/tasks/{task}', [AdminTaskController::class, 'update'])->name('admin.tasks.update');

    // Submit review
    Route::post('/tasks/{task}/review', [AdminTaskController::class, 'review'])->name('admin.tasks.review');

    // Delete task
    Route::delete('/tasks/{task}', [AdminTaskController::class, 'destroy'])->name('admin.tasks.destroy');
});


Route::middleware(['auth', 'verified', 'isStudent'])->group(function () {

    Route::get('/tasks', [TasksController::class, 'index'])->name('tasks.index');
    Route::post('/tasks/{task}/submit', [TasksController::class, 'submit'])->name('tasks.submit');
    Route::get('/user-dashboard', [UserDashboardController::class, 'index'])->name('user-dashboard');
});

require __DIR__ . '/auth.php';
