<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => Auth::check() ? redirect(AuthController::home()) : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ADMIN PANEL
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('departments', Admin\DepartmentController::class)->except('show');
    Route::resource('tests', Admin\TestController::class);
    Route::resource('patients', Admin\PatientController::class)->except('show');
    Route::resource('bookings', Admin\BookingController::class)->except('show');
});

// USER PANEL
Route::middleware(['auth', RoleMiddleware::class . ':user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tests', [User\TestController::class, 'index'])->name('tests');
    Route::get('/bookings', [User\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [User\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [User\BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [User\BookingController::class, 'cancel'])->name('bookings.cancel');
});
