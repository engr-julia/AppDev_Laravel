<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// 1. Public Landing Page
Route::get('/', function () {
    return view('welcome');
});

// 2. Auth-Protected Routes (The Nexus, The Vault, and Profile)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Redirect default dashboard to your custom Nexus
    Route::get('/dashboard', function () {
        return redirect()->route('nexus.index');
    })->name('dashboard');

    // --- The Nexus App Routes ---
    Route::get('/nexus', [TaskController::class, 'index'])->name('nexus.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    
    /** * Destroy: This triggers the Soft Delete (Moves task to The Vault)
     * because your Task model now uses the SoftDeletes trait.
     */
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    
    // Task Specific Actions
    Route::patch('/tasks/{task}/star', [TaskController::class, 'toggleStar'])->name('tasks.star');
    
    // --- The Vault (Soft Deletes Logic) ---
    // This displays the "Deleted Memories"
    Route::get('/vault', [TaskController::class, 'vault'])->name('tasks.vault');
    
    /**
     * Restore: We use {id} instead of {task} here because a normal 
     * Route Model Binding won't find a task that has been soft-deleted.
     */
    Route::patch('/tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');

    // --- Profile Management (Laravel Breeze Defaults) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. Authentication Routes (Login, Register, etc.)
require __DIR__.'/auth.php';