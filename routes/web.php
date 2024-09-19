<?php

use App\Http\Controllers\admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\auth\AdminAuthController;
use App\Http\Controllers\admin\ContentController;
use App\Http\Controllers\admin\roles\RoleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::prefix('admin')->group(function () {

    Route::get('login', [AdminAuthController::class, 'loginShow'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::get('register', [AdminAuthController::class, 'registerShow'])->name('admin.register');
    Route::post('register', [AdminAuthController::class, 'register'])->name('admin.register.submit');
    Route::post('chnage-password', [AdminAuthController::class, 'changePassword'])->name('admin.change-password');

    Route::get('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::resource('roles', RoleController::class);
        // Route::resource('products', ContentController::class);

        Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('profile', [DashboardController::class, 'profile'])->name('admin.profile');
    });

});
