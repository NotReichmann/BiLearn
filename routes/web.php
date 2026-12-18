<?php

use App\Http\Controllers\LibraryController;
use App\Http\Controllers\FlashcardController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShareController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'library.index' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! \Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();
        return redirect()->intended(route('library.index'));
    })->middleware('throttle:5,1');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', function (\Illuminate\Http\Request $request, string $token) {
        return view('auth.reset-password', [
            'email' => $request->query('email'),
            'token' => $token,
        ]);
    })->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::get('/overview', [DashboardController::class, 'overview'])->name('overview');
    Route::get('/progress', [DashboardController::class, 'progress'])->name('progress');

    Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
    Route::post('/library/preferences', [LibraryController::class, 'updatePreferences'])->name('library.preferences');
    
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // Share a course by link; whoever opens it can add a private copy to their own library
    Route::post('/courses/{course}/share', [ShareController::class, 'enable'])->name('courses.share.store');
    Route::delete('/courses/{course}/share', [ShareController::class, 'disable'])->name('courses.share.destroy');
    Route::get('/shared/{token}', [ShareController::class, 'show'])->where('token', '[A-Za-z0-9]{32}')->name('shared.show');
    Route::post('/shared/{token}/copy', [ShareController::class, 'copy'])->where('token', '[A-Za-z0-9]{32}')->name('shared.copy');

    // Add / delete modules (create must be registered before the {module} route below)
    Route::get('/courses/{course}/modules/create', [ModuleController::class, 'create'])->name('modules.create');
    Route::post('/courses/{course}/modules', [ModuleController::class, 'store'])->name('modules.store');
    Route::get('/modules/{module}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
    Route::put('/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
    Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');

    Route::post('/modules/{module}/flashcards', [FlashcardController::class, 'add'])->name('modules.flashcards.store');
    Route::post('/modules/{module}/flashcards/bulk', [FlashcardController::class, 'bulkAdd'])->name('modules.flashcards.bulk');
    Route::put('/flashcards/{flashcard}', [FlashcardController::class, 'update'])->name('flashcards.update');
    Route::delete('/flashcards/{flashcard}', [FlashcardController::class, 'destroy'])->name('flashcards.destroy');

    Route::get('/courses/{course}/modules/{module}', [LibraryController::class, 'showModule'])->name('modules.show');
    Route::post('/modules/{module}/complete', [LibraryController::class, 'toggleComplete'])->name('modules.complete');

    Route::get('/flashcards/create', [FlashcardController::class, 'create'])->name('flashcards.create');
    Route::post('/flashcards', [FlashcardController::class, 'store'])->name('flashcards.store');
    Route::get('/flashcards/study/{studySet}', [FlashcardController::class, 'study'])->name('flashcards.study');
});