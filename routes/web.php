<?php

use App\Http\Controllers\admin\auth\AdminAuthController;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\roles\PermissionController;
use App\Http\Controllers\admin\roles\RoleController;
use Illuminate\Support\Facades\Route;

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

Route::prefix('admin')->group(function () {

    Route::get('login', [AdminAuthController::class, 'loginShow'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::get('register', [AdminAuthController::class, 'registerShow'])->name('admin.register');
    Route::post('register', [AdminAuthController::class, 'register'])->name('admin.register.submit');
    Route::get('reset-password', [AdminAuthController::class, 'resetPasswordShow'])->name('admin.reset-password');
    Route::post('reset-password/mail', [AdminAuthController::class, 'resetPasswordMail'])->name('admin.reset-password.mail');
    Route::post('reset-password/otp', [AdminAuthController::class, 'resetPasswordOtp'])->name('admin.reset-password.otp');
    Route::post('chnage-password', [AdminAuthController::class, 'changePassword'])->name('admin.change-password');

    Route::get('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::get('assign-role', [PermissionController::class, 'showAssignPermissionsForm'])->name('admin.permissions.showAssignPermissionsForm');
        Route::post('/admin/permissions/assign-to-role', [PermissionController::class, 'assignToRole'])->name('admin.permissions.assignToRole');
        Route::post('/admin/permissions/assign-to-user', [PermissionController::class, 'assignToUser'])->name('admin.permissions.assignToUser');

        
        Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('profile', [DashboardController::class, 'profile'])->name('admin.profile');

        //by ashmit
        Route::get('blog/create', [BlogController::class, 'blog_create'])->name('blog.create');
        Route::post('blog/store', [BlogController::class, 'blog_store'])->name('blog.store');
        Route::get('blog/index', [BlogController::class, 'blog_show'])->name('blog.index');
        Route::get('blog/edit/{id}', [BlogController::class, 'blog_edit'])->name('blog.edit');
        Route::post('blog/update/{id}', [BlogController::class, 'blog_update'])->name('blog.update');
        Route::get('blog/delete/{id}', [BlogController::class, 'blog_delete'])->name('blog.delete');



    });

});
