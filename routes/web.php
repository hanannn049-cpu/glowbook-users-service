
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BeauticianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SsoController;
Route::get('/', function () {
    return view('welcome');
})->name('landing');

Auth::routes();

Route::get('/home', [
    HomeController::class, 'index'
])->name('home');

// Language Switch
Route::get('/language/{locale}', function ($locale) {

    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }

    return back();

})->name('language.switch');

// Admin Routes
Route::middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/admin/dashboard', [
            DashboardController::class,
            'admin'
        ])->name('admin.dashboard');

        Route::resource(
            'admin/users',
            UserController::class
        )
            ->names('admin.users')
            ->except(['show']);

    });

// Beautician Routes
Route::middleware(['auth', 'role:beautician'])
    ->group(function () {

        Route::get('/beautician/dashboard', [
            DashboardController::class,
            'beautician'
        ])->name('beautician.dashboard');

        Route::get('/beautician/profile', [
            BeauticianController::class,
            'profile'
        ])->name('beautician.profile');

        Route::post('/beautician/profile', [
            BeauticianController::class,
            'updateProfile'
        ])->name('beautician.profile.update');

        Route::get('/beautician/working-hours', [
            BeauticianController::class,
            'workingHours'
        ])->name('beautician.hours');

        Route::post('/beautician/working-hours', [
            BeauticianController::class,
            'saveWorkingHours'
        ])->name('beautician.hours.store');

        Route::delete('/beautician/working-hours/{id}', [
            BeauticianController::class,
            'deleteWorkingHours'
        ])->name('beautician.hours.destroy');

    });

// Customer Routes
Route::middleware(['auth', 'role:customer'])
    ->group(function () {

        Route::get('/customer/dashboard', [
            DashboardController::class,
            'customer'
        ])->name('customer.dashboard');

    });

    Route::get('/sso/launch/{destination}', [
    SsoController::class,
    'launch'
])->middleware('auth')->name('sso.launch');
