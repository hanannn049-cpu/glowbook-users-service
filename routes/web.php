<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BeauticianController;
use App\Http\Controllers\AdminController;
Route::get('/', function () {
    return view('welcome');
})->name('landing');
Auth::routes();

Route::get('/home', [HomeController::class, 'index'])
    ->name('home');
Route::get('/language/{locale}', function ($locale) {

    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }

    return back();

})->name('language.switch');
// Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
   Route::get('/admin/dashboard',
    [AdminController::class, 'dashboard']
)->name('admin.dashboard');
    Route::resource('admin/users', UserController::class)
        ->names('admin.users')
        ->except(['show']);
});

// Beautician
Route::middleware(['auth', 'role:beautician'])->group(function () {
    Route::get('/beautician/dashboard', function () {
        return view('beautician.dashboard');
    })->name('beautician.dashboard');
    Route::get('/beautician/profile',
        [BeauticianController::class, 'profile']
    )->name('beautician.profile');
    Route::post('/beautician/profile',
        [BeauticianController::class, 'updateProfile']
    )->name('beautician.profile.update');
    Route::get('/beautician/working-hours',
        [BeauticianController::class, 'workingHours']
    )->name('beautician.hours');
    Route::post('/beautician/working-hours',
        [BeauticianController::class, 'saveWorkingHours']
    )->name('beautician.hours.store');
    Route::delete('/beautician/working-hours/{id}',
        [BeauticianController::class, 'deleteWorkingHours']
    )->name('beautician.hours.destroy');

});

// Customer
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');
});