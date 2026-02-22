<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\User\LibraryController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

/**
 * Dashboard -> redirection vers l'espace adapté
 * - Admin: vers admin.ebooks.index
 * - User: vers user.dashboard
 */
Route::middleware(['auth', 'verified'])->get('/dashboard', function (Request $request) {
    // ✅ Middleware 'admin' basé sur EnsureUserIsAdmin (souvent is_admin)
    // On réutilise la même logique: si champ is_admin ou méthode isAdmin existe
    $user = $request->user();

    $isAdmin = false;
    if (method_exists($user, 'isAdmin')) {
        $isAdmin = (bool) $user->isAdmin();
    } elseif (isset($user->is_admin)) {
        $isAdmin = (bool) $user->is_admin;
    }

    return $isAdmin
        ? redirect()->route('admin.ebooks.index')
        : redirect()->route('user.dashboard');
})->name('dashboard');

/**
 * User dashboard dédié
 */
Route::middleware(['auth', 'verified'])->get('/user/dashboard', function () {
    return Inertia::render('User/Dashboard');
})->name('user.dashboard');

/**
 * Profil
 */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/**
 * User Library (downloads)
 */
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/library', [LibraryController::class, 'index'])->name('user.library');
    Route::get('/library/{ebook}/download', [LibraryController::class, 'download'])->name('user.library.download');
});

/**
 * Admin eBooks
 */
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('ebooks', \App\Http\Controllers\Admin\EbookController::class);
        // plus tard: orders, commissions...
    });

require __DIR__ . '/auth.php';