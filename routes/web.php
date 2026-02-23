<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\EbookCatalogController;
use App\Http\Controllers\User\LibraryController;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/**
 * Public
 */
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Catalogue public
Route::get('/ebooks', [EbookCatalogController::class, 'index'])->name('ebooks.index');
Route::get('/ebooks/{ebook:slug}', [EbookCatalogController::class, 'show'])->name('ebooks.show');

/**
 * Auth routes (Jetstream/Fortify)
 */
require __DIR__ . '/auth.php';

/**
 * Authenticated + Verified
 */
Route::middleware(['auth', 'verified'])->group(function () {

    /**
     * Dashboard -> redirection selon rôle
     * Admin => admin.ebooks.index (Pages/Admin/Ebooks/Index.vue)
     * User  => user.dashboard (Pages/User/Dashboard.vue)
     */
    Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    return ($user && $user->role === 'admin')
        ? redirect()->route('admin.ebooks.index')
        : redirect()->route('user.dashboard');
})->name('dashboard');

    // User dashboard dédié
    Route::get('/user/dashboard', function () {
        return Inertia::render('User/Dashboard');
    })->name('user.dashboard');

    // Library (downloads)
    Route::get('/library', [LibraryController::class, 'index'])->name('user.library');
    Route::get('/library/{ebook}/download', [LibraryController::class, 'download'])->name('user.library.download');
});

/**
 * Profile (auth uniquement suffit)
 */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/**
 * Admin eBooks
 */
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('ebooks', \App\Http\Controllers\Admin\EbookController::class);
    });