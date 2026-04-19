<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Fortify;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [HomeController::class, 'explore'])->name('explore');
Route::get('/places/{place}', [HomeController::class, 'show'])->name('places.show');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');

// Custom auth GET routes for views (Fortify only provides POST)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/logout', function () {
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    auth()->logout();

    return redirect('/');
})->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{place}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Reviews
    Route::post('/places/{place}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/places/{place}/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Trips
    Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
    Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
    Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');
    Route::delete('/trips/{trip}', [TripController::class, 'destroy'])->name('trips.destroy');
    Route::post('/trips/{trip}/items', [TripController::class, 'addItem'])->name('trips.items.add');
    Route::delete('/trips/{trip}/items/{item}', [TripController::class, 'removeItem'])->name('trips.items.remove');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Admin routes - using custom admin middleware
    Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/places', [AdminController::class, 'places'])->name('admin.places');
        Route::get('/places/create', [AdminController::class, 'createPlace'])->name('admin.places.create');
        Route::post('/places', [AdminController::class, 'storePlace'])->name('admin.places.store');
        Route::get('/places/{place}/edit', [AdminController::class, 'editPlace'])->name('admin.places.edit');
        Route::put('/places/{place}', [AdminController::class, 'updatePlace'])->name('admin.places.update');
        Route::delete('/places/{place}', [AdminController::class, 'deletePlace'])->name('admin.places.delete');
        Route::delete('/images/{image}', [AdminController::class, 'deleteImage'])->name('admin.images.delete');

        // User management routes
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    });
});
