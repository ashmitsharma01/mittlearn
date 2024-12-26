<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\user\UserDashboardController;
use App\Http\Controllers\Api\FrontController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\SchoolPortalApiController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
 */

// Route for getting the authenticated user details
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes without authentication
Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::post('login/otp', 'loginOtp');
    Route::post('login/verify-otp', 'verifyOtp');
    Route::post('forgot-password', 'forgotPassword');
    Route::post('reset-password', 'resetPassword');
});

// Routes require authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::post('verify-email-mobile', 'verifyEmailMobile');
        Route::post('verify-email-mobile-otp', 'verifyEmailMobileOtp');
        Route::post('logout', 'logout');
        Route::post('change-password', 'changePassword');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('/master-data', 'getMasterData');

        Route::get('/get-states', 'getStates');
        Route::post('/get-cities', 'getCities');
        Route::get('/get-subjects', 'getSubjects');
        Route::post('/get-classes', 'getClasses');

        Route::get('/users', 'getUsers');
        Route::post('/user/student/save', 'saveUser');
        Route::post('/user/teacher/save', 'saveUser');
    });
});

Route::controller(SubscriptionController::class)->group(function () {
    Route::post('item-add-to-cart', 'addToCart');
    Route::post('item-remove-from-cart', 'removeFromCart');
});

Route::controller(FrontController::class)->group(function () {
    Route::get('get-courses', 'getCourses');
    Route::get('get-academic-courses', 'getAcademicCourses');
    Route::get('get-non-academic-courses', 'getNonAcademicCourses');
    Route::post('contact-enquiries-save', 'saveContactEnquiries');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('')->group(function () {
        Route::controller(SchoolPortalApiController::class)->group(callback: function () {
            Route::post('dashboard', 'dashboard');
            Route::post('teacher/manager', 'teacherManager');
            Route::post('student/manager', 'studentManager');
            Route::post('student/add-edit', 'studentAddEdit');
            Route::post('teacher/add-edit', 'teacherAddEdit');
            Route::post('user/active-inactive', 'userActiveInactive');
            Route::post('user/active-inactive-log', 'userActiveInactiveLog');
            Route::post('school/details', 'schoolDetails');
            Route::post('school/details/update', 'schoolDetailsUpdate');
            Route::post('get-access-codes', 'getAccessCodes');
        });
    });

    Route::prefix('user')->group(function () {
        Route::controller(UserDashboardController::class)->group(callback: function () {
            Route::post('validate-access-code', 'validateAccessCode');
        });
    });

    Route::prefix('school')->group(function () {
        Route::controller(SchoolPortalApiController::class)->group(callback: function () {
            Route::get('my-courses', 'myCourses');
            Route::post('my-courses/class-subjects', 'classSubject');
            Route::post('my-courses/subject/course-list', 'courseListing');
            Route::post('assigin-access-code', 'assiginAccessCode');
            Route::get('school/content/folder/listing', 'schoolContentFolderListing');
            Route::post('school/folder/content/view', 'schoolFolderContentView');
            Route::post('create/folder', 'createFolder');
            Route::post('store/file', 'storeFile');
            Route::post('content/folder/delete', 'contentFolderDelete');
            Route::post('content/file/delete', 'fileDelete');
        });
    });
});


Route::get('/optimize', function () {
    $exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('route:clear');
    $exitCode = Artisan::call('view:clear');
    $exitCode = Artisan::call('optimize:clear');

    return '<h1>Web Cache Cleared</h1>';
});
