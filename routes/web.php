<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Regular user routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Add more regular user routes here as needed
});

// Admin routes (protected by both auth and admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Corrected dashboard route - removed the duplicate 'admin' prefix
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    // Example admin-only routes
    // Route::get('/users', [UserController::class, 'index'])->name('admin.users');
    // Route::resource('products', ProductController::class);
    
    // Add more admin routes here as needed
});