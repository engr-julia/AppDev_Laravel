<?php

use Illuminate\Support\Facades\Route;

//Laravel Activity 4
use App\Http\Controllers\RegistrationController;

// Import your controllers here
use App\Http\Controllers\TestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WelcomeController;
// Default Laravel Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// --- Exercise 1: Basic Controller Routes ---
Route::get('/basic', [TestController::class, 'showMessage']);
Route::get('/basic/{name}', [TestController::class, 'showName']);

// --- Exercise 2: Resource Controller Route ---
// This one line creates 7 different routes automatically
Route::resource('products', ProductController::class);
// TEMPORARY TESTING ROUTES
Route::get('/test-store', [ProductController::class, 'store']);
Route::get('/test-update/{id}', [ProductController::class, 'update']);
Route::get('/test-destroy/{id}', [ProductController::class, 'destroy']);

// --- Exercise 3: Single-Action (Invokable) Controller Route ---
Route::get('/welcome/{name?}', WelcomeController::class);

// --- Laravel Activity 4
Route::get('/', [RegistrationController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegistrationController::class, 'handleRegistration'])->name('register.submit');
Route::get('/summary', [RegistrationController::class, 'showSummary'])->name('register.summary');

