<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/index', function() {
    return view('index');
});

Route::get('/index', function() {
    return view('index');
});

Route::get('/catalog', function() {
    return view('catalog');
});

Route::get('/booking', function(){
    return view('players.index');
});

Route::get('/', [AuthController::class, 'index'])->name('index');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('show.register');
    Route::get('/login', 'showLogin')->name('show.login');
    Route::post('/register', 'register')->name('register');
    Route::post('/login', 'login')->name('login');
});


Route::get('/index', function () {
    return view('index');
})->middleware('auth');

Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware('auth');


use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;

Route::get('/catalog', [CatalogController::class, 'index']);
Route::get('/package/{id}', [CatalogController::class, 'viewPackage']);

Route::get('booking', [BookingController::class,'index'])->name('booking.index');
Route::post('booking/store', [BookingController::class,'store'])->name('booking.store');

// Mock payment routes
Route::get('booking/payment/{code}', [BookingController::class,'payment'])->name('booking.payment');
Route::post('booking/payment/{code}/confirm', [BookingController::class,'confirmPayment'])->name('booking.payment.confirm');

// Profile page
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');



Route::prefix('admin')->group(function() {
  Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/history', [AdminController::class, 'history'])
    ->name('admin.history');

});

Route::post('booking/store', [BookingController::class,'store'])
    ->middleware('auth')
    ->name('booking.store');

