<?php

use App\Http\Controllers\IdeaController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

// Redirect the root URL to the ideas dashboard
Route::redirect('/', '/ideas');

// Idea Routes (Protected by 'auth' middleware)
Route::middleware('auth')->group(function () {
    Route::get('/ideas', [IdeaController::class, 'index'])->name('idea.index');
    Route::post('/ideas', [IdeaController::class, 'store'])->name('idea.store');
    Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->name('idea.show');
    Route::patch('/ideas/{idea}', [IdeaController::class, 'update'])->name('idea.update');
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('idea.destroy');

    // Step (To-Do) Routes for an Idea
    Route::post('/ideas/{idea}/steps', [StepController::class, 'store'])->name('step.store');
    Route::patch('/steps/{step}', [StepController::class, 'update'])->name('step.update');
    Route::delete('/steps/{step}', [StepController::class, 'destroy'])->name('step.destroy');

    // Logout Route
    Route::post('/logout', [SessionsController::class, 'destroy'])->name('logout');
});

// Guest Authentication Routes (Register & Login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store']);
});
