<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return redirect('/login');
});

use App\Http\Controllers\TaskController;

Route::middleware('auth')->group(function () {

    Route::get('/about', function () {
    return view('about');
});

    Route::get('/tasks', [TaskController::class, 'index']);

    Route::post('/tasks', [TaskController::class, 'store']);

    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit']);

    Route::put('/tasks/{id}', [TaskController::class, 'update']);

    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

    Route::put('/tasks/{id}/selesai', [TaskController::class, 'selesai']);

});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister']);

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

});

Route::get('/logout', [AuthController::class, 'logout']);