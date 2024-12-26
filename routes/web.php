<?php

use App\Http\Controllers\admin\AccessCodeController;
use App\Http\Controllers\admin\auth\AdminAuthController;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\admin\BoardController;
use App\Http\Controllers\admin\BookSeriesController;
use App\Http\Controllers\admin\BookSetController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\ClassController;
use App\Http\Controllers\admin\CmsPageController;
use App\Http\Controllers\admin\CouponController;
use App\Http\Controllers\admin\CourseController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\EmailTemplateController;
use App\Http\Controllers\admin\EnquiriesController;
use App\Http\Controllers\admin\HolidayController;
use App\Http\Controllers\admin\LanguageController;
use App\Http\Controllers\admin\LessonController;
use App\Http\Controllers\admin\LevelController;
use App\Http\Controllers\admin\MediaGallaryController;
use App\Http\Controllers\admin\MediumController;
use App\Http\Controllers\admin\PlanController;
use App\Http\Controllers\admin\PlannerController;
use App\Http\Controllers\admin\PrefixController;
use App\Http\Controllers\admin\roles\PermissionController;
use App\Http\Controllers\admin\roles\RoleController;
use App\Http\Controllers\admin\SchoolController;
use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\SmsTemplateController;
use App\Http\Controllers\admin\SubjectController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\websitePagesControllers\HomePageContentController;
use App\Http\Controllers\admin\websitePagesControllers\TestimonialController;
// use App\Http\Controllers\admin\websitePagesControllers\InstructorController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\frontend\FrontPageController;
use App\Http\Controllers\frontend\PlanSubscriptionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\schoolPortal\MediaContentController;
use App\Http\Controllers\schoolPortal\MyCoursesController;
use App\Http\Controllers\schoolPortal\SchoolPortalController;
use App\Http\Controllers\schoolPortal\SchoolPortalPlannerController;
use App\Http\Controllers\schoolPortal\SchoolPortalProfileController;
use App\Http\Controllers\schoolPortal\SchoolPortalUserController;
use Illuminate\Support\Facades\Route;

// front controllers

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

Route::controller(FrontPageController::class)->group(function () {
    Route::get('access-denied', 'accessDenied')->name('access-denied');
    Route::get('', 'index')->name('/');
    Route::get('mail', 'mail')->name('test.mail');
    Route::get('home', 'index')->name('front.index');
    Route::get('about-us', 'aboutUs')->name('about-us');
    Route::get('blogs', 'blogs')->name('blogs');
    Route::get('blog/{slug}', 'blogDetails')->name('blog.details');
    Route::get('contact-us', 'contactUs')->name('contact-us');
    Route::post('contact-us', 'contactUsSave')->name('contact-us.save');
    Route::get('privacy-policy', 'privacypolicy')->name('privacy.policy');
    Route::get('terms-and-conditions', 'termsCondition')->name('terms.condition');

    Route::get('about-academic-course/{slug}', 'aboutAcademicCourse')->name('about-acadcourse');
    Route::get('about-non-academic-course/{slug}', 'aboutNonAcadCourse')->name('about-nonacadcourse');
    Route::get('courses/{category_slug}', 'showCoursesListing')->name('courses.listing');
});

// user plan subscription process route
Route::controller(PlanSubscriptionController::class)->group(function () {

    Route::get('plan-detail/{id}', 'planDetails')->name('plan.detail');
    Route::get('/get-book-series', 'getBookSeries')->name('get.book.series');
    Route::post('get-subcategories/{id}', 'getSubcategories')->name('get-subcategories');
    Route::post('get-courses/{id}', 'getCoursesByCategory')->name('get-courses');
    Route::post('get-courses-by-subcategory/{id}', 'getCoursesBySubCategory')->name('get-courses-by-subcategory');

    Route::get('cart', 'showCart')->name('cart');
    Route::post('delete-item-from-cart', 'deleteItemFromCart');
    Route::post('cart/checkout/process', 'processCheckout')->name('cart.checkout.process');
    Route::post('razorpay-payment', 'store')->name('razorpay.payment.store');
});

// Auth::routes();
Route::redirect('admin', 'admin/login');
Route::prefix('admin')->group(function () {
    // Admin Authentication Routes
    Route::controller(AdminAuthController::class)->group(function () {
        Route::middleware('admin.guest')->group(function () {
            Route::get('login', 'loginShow')->name('admin.login');
            Route::post('login', 'login')->name('admin.login.submit');
            Route::get('register', 'registerShow')->name('admin.register');
            Route::post('register', 'register')->name('admin.register.submit');
            Route::get('reset-password', 'resetPasswordShow')->name('admin.reset-password');
            Route::post('reset-password/mail', 'resetPasswordMail')->name('admin.reset-password.mail');
            Route::post('reset-password/otp', 'resetPasswordOtp')->name('admin.reset-password.otp');
            Route::post('chnage-password', 'changePassword')->name('admin.change-password');
        });
        Route::get('logout', 'logout')->name('admin.logout');
    });

    Route::middleware(['auth'])->group(function () {

        // Role & Permission Management
        Route::controller(RoleController::class)->group(function () {
            Route::resource('roles', RoleController::class);
        });
        Route::controller(PermissionController::class)->group(function () {
            Route::resource('permissions', PermissionController::class);
            Route::get('permission/assign', 'assignPermissions')->name('permissions.assign');
            Route::post('permissions/save', 'saveAssigndPermissions')->name('permissions.save');
            Route::post('permissions/assign-to-role', 'assignToRole')->name('permissions.assign-to-role');
            Route::post('permissions/assign-to-user', 'assignToUser')->name('permissions.assign-to-user');

            Route::get('permission/add', 'addPermission')->name('permissions.add');
            Route::get('permission/all', 'allPermissions')->name('permissions.all');
            Route::post('permission/new/save', 'newPermissionSave')->name('permissions.new.save');
            Route::get('permission/delete/{id}', 'permissionDelete')->name('permission.delete');
            Route::get('permission/edit/{id}', 'editPermission')->name('permission.edit');

            // Route::get('permission/store', 'storePermission')->name('permissions.store');

        });

        // Plan Routes
        Route::controller(PlanController::class)->group(function () {
            Route::get('plans', 'index')->name('plans.index');
            Route::get('plans/add', 'addPlan')->name('plans.add');
            Route::get('plans/edit/{id}', 'editPlan')->name('plans.edit');
            Route::get('plans/view/{id}', 'viewPlan')->name('plans.view');
            Route::post('plans/save', 'savePlan')->name('plans.save');
            Route::get('plans/delete/{id}', 'destroy')->name('plans.delete');
        });

        // Dashboard Routes
        Route::controller(DashboardController::class)->group(function () {
            Route::get('dashboard', 'dashboard')->name('dashboard');
            Route::get('profile', 'profile')->name('profile');
        });

        //user role routes by ashmit
        Route::controller(UserController::class)->group(function () {
            Route::get('user/create', 'userCreate')->name('user.create');
            Route::post('user/save', 'userSave')->name('user.save');
            Route::get('user/index', 'userShow')->name('user.index');
            Route::get('user/edit/{id}', 'editUser')->name('user.edit');
            Route::get('user/view/{id}', 'viewUser')->name('user.view');
            Route::get('user/delete/{id}', 'userDelete')->name('user.delete');
            Route::get('user/status/{id}', 'userActiveInactive')->name('user.active.inactive');
            Route::get('user/download-sample/{roleKey}', 'downloadSampleFile')->name('user.download.sample');
            Route::post('user/import', 'uploadUsers')->name('user.import');
            Route::get('/cities/{state}', 'getCities')->name('getCities');
        });

        Route::controller(AccessCodeController::class)->group(function () {
            Route::get('access-code/create', 'accessCodeCreate')->name('access.code.create');
            Route::post('access-code/save', 'accessCodeSave')->name('access.code.save');
            Route::get('access-code/index', 'index')->name('access.code.index');
            Route::get('access-code/edit/{id}', 'editAccessCode')->name('access.code.edit');
            Route::get('access-code/delete/{id}', 'destroy')->name('access.code.delete');
            Route::get('access-code-activate/{id}', 'accessCodeActivate')->name('access.code.activate');
            // Export routes
            Route::get('access-code/export/{type}', 'exportCode')->name('access.code.export');
            Route::post('access-code/send/{type}', 'sendCode')->name('access.code.send');
        });

        // Website Pages Routes by Jitesh
        Route::controller(HomePageContentController::class)->group(function () {
            Route::get('home/page-content/add', 'homeContentAdd')->name('home.page-content');
            Route::post('home/page-content/save', 'homeContentSave')->name('home.page-content.save');
        });

        // Instructor Routes by Jitesh
        // Route::controller(InstructorController::class)->group(function () {
        //     Route::get('home/instructor/index', 'instructorContentindex')->name('home.instructor.index');
        //     Route::get('home/instructor/page-content/add', 'instructorContentAdd')->name('home.instructor.page-content.add');
        //     Route::post('home/instructor/page-content/save', 'instructorContentSave')->name('home.instructor.page-content.save');
        //     Route::get('home/instructor/page-content/edit/{id}', 'instructorContentEdit')->name('home.instructor.page-content.edit');
        // });

        // testimonial Routes by Jitesh
        Route::controller(TestimonialController::class)->group(function () {
            Route::get('testimonial/index', 'testimonialContentindex')->name('testimonial.index');
            Route::get('testimonial/page-content/add', 'testimonialContentAdd')->name('testimonial.page-content.add');
            Route::post('testimonial/page-content/save', 'testimonialContentSave')->name('testimonial.page-content.save');
            Route::get('testimonial/page-content/edit/{id}', 'testimonialContentEdit')->name('testimonial.page-content.edit');
            Route::get('testimonial/page-content/delete/{id}', 'testimonialDelete')->name('testimonial.page-content.delete');
        });

        // Email Template Routes by Jitesh
        Route::controller(EmailTemplateController::class)->group(function () {
            Route::get('email-template/index', 'listTemplate')->name('email-template.index');
            Route::get('email-template/add', 'addTemplate')->name('email-template.add');
            Route::get('email-template/edit/{id}', 'editTemplate')->name('email-template.edit');
            Route::post('email-template/save', 'saveTemplate')->name('email-template.save');
        });

        Route::controller(SmsTemplateController::class)->group(function () {
            Route::get('sms-template/index', 'index')->name('sms-template.index');
            Route::get('sms-template/add', 'add')->name('sms-template.add');
            Route::get('sms-template/edit/{id}', 'edit')->name('sms-template.edit');
            Route::post('sms-template/save', 'save')->name('sms-template.save');
        });

        // Category Routes by Jitesh
        Route::controller(CategoryController::class)->group(function () {
            Route::get('category/index', 'index')->name('category.index');
            Route::get('sub-category/add', 'addShow')->name('sub-category.add');
            Route::post('sub-category/save', 'save')->name('sub-category.save');
            Route::get('sub-category/edit/{id}', 'edit')->name('sub-category.edit');
            Route::put('sub-category/update/{id}', 'update')->name('sub-category.update');
        });
        // Category Routes by Jitesh
        Route::controller(SettingsController::class)->group(function () {
            Route::get('settings/add', 'add')->name('setting.add');
            Route::post('settings/save', 'save')->name('setting.save');
        });
        Route::controller(HolidayController::class)->group(function () {
            Route::get('index/holiday', 'index')->name('index.holiday');
            Route::get('add/holiday', 'add')->name('add.holiday');
            Route::get('edit/holiday/{id}', 'edit')->name('edit.holiday');
            Route::get('delete/holiday/{id}', 'delete')->name('delete.holiday');
            Route::post('save/holiday', 'save')->name('save.holiday');
        });
        Route::controller(CmsPageController::class)->group(function () {
            Route::get('cms/add', 'add')->name('cms.add');
            Route::post('cms/save', 'save')->name('cms.save');
            Route::get('cms/edit/{id}', 'edit')->name('cms.edit');
            Route::get('cms/delete/{id}', 'delete')->name('cms.delete');
            Route::get('cms/index', 'index')->name('cms.index');
            Route::get('cms-faq/index', 'faqIndex')->name('cms-faq.index');
            Route::get('cms-faq/add', 'faqAdd')->name('cms-faq.add');
            Route::post('cms-faq/save', 'faqSave')->name('cms-faq.save');
            Route::get('cms-faq/edit/{id}', 'faqEdit')->name('cms-faq.edit');
            Route::get('cms-faq/delete/{id}', 'faqDelete')->name('cms-faq.delete');
            Route::get('cms-about/index', 'aboutUsIndex')->name('cms-about.index');
            Route::get('cms-about/add', 'aboutUsAdd')->name('cms-about.add');
            Route::post('cms-about/save', 'aboutUsSave')->name('cms-about.save');
            Route::get('cms-about/edit/{id}', 'aboutUsEdit')->name('cms-about.edit');
            Route::get('cms-about/delete/{id}', 'aboutUsDelete')->name('cms-about.delete');
        });

        // Course Routes by Vikash
        Route::controller(CourseController::class)->group(function () {
            Route::get('course/index', 'index')->name('course.index');
            Route::get('course/create', 'create')->name('course.create');
            Route::post('course/store', 'saveCourse')->name('course.store');
            Route::get('course/chapter/add/{course_id}', 'createChapter')->name('course.add.chapter');
            Route::post('course/chapter/store', 'saveChapter')->name('course.add.chapter.store');
            Route::get('course/chapter/edit/{id}', 'editChapter')->name('course.chapter.edit');
            Route::put('course/chapter/update/{id}', 'updateChapter')->name('course.chapter.update');
            Route::get('course/chapter/delete/{id}', 'deleteChapter')->name('course.chapter.delete');
            Route::get('course/chapter/file/delete/{id}', 'deleteChapterFiles')->name('course.chapter.file.delete');
            Route::get('course/edit/{id}', 'edit')->name('course.edit');
            Route::put('course/update/{id}', 'update')->name('course.update');
            Route::get('course/delete/{id}', 'delete')->name('course.delete');

            Route::get('course/add', 'addShow')->name('course.add');
            Route::get('course/add-more', 'addMore')->name('course.add-more');
            Route::post('course/save-more', 'saveMore')->name('course.save-more');
            // Route::get('course/details/{id}', 'showCourse')->name('course.details');
        });

        Route::controller(CouponController::class)->group(function () {
            Route::get('coupon/index', 'index')->name('coupon.index');
            Route::get('coupon/create', 'create')->name('coupon.create');
            Route::get('coupon/edit/{id}', 'edit')->name('coupon.edit');
            Route::put('coupon/update/{id}', 'storeAndUpdate')->name('coupon.update');
            Route::post('coupon/store', 'storeAndUpdate')->name('coupon.store');
            Route::delete('/coupons/{id}', 'destroyCoupon')->name('coupon.destroy');
        });

        Route::controller(PlannerController::class)->group(function () {
            Route::get('planner/index', 'index')->name('planner.index');
            Route::get('planner/create', 'create')->name('planner.create');
            Route::post('planner/save', 'plannerSave')->name('planner.save');
            Route::get('planner/edit/{id}', 'plannerEdit')->name('planner.edit');
            Route::put('planner/update/{id}', 'plannerSave')->name('planner.update');
            Route::get('planner/delete/{id}', 'deletePlanner')->name('planner.delete');
        });

        // Blog Routes by Ashmit
        Route::controller(BlogController::class)->group(function () {
            Route::get('blog/create', 'blogCreate')->name('blog.create');
            Route::post('blog/store', 'blogSave')->name('blog.save');
            Route::get('blog/index', 'blogShow')->name('blog.index');
            Route::get('blog/edit/{id}', 'blogEdit')->name('blog.edit');
            // Route::post('blog/update/{id}', 'blogUpdate')->name('blog.update');
            Route::get('blog/delete/{id}', 'blogDelete')->name('blog.delete');
            Route::get('blog/category/index', 'blogCategoryShow')->name('blog.category.index');
            Route::get('blog/category/create', 'blogCategoryCreate')->name('blog.category.create');
            Route::post('blog/category/store', 'blogCategorySave')->name('blog.category.save');
            Route::get('blog/sub-category/create/{id}', 'blogSubCategoryCreate')->name('blog.sub_category.create');
            Route::post('blog/sub-category/store', 'blogSubCategoryStore')->name('blog.sub_category.store');
            Route::get('blog/category/delete/{id}', 'blogCategoryDelete')->name('blog.category.delete');
            Route::get('blog/category/edit/{id}', 'blogCategoryEdit')->name('blog.category.edit');
            // Route::put('blog/category/update/{id}', 'blogCategoryUpdate')->name('blog.category.update');
            Route::get('blog/categories/subcategories', 'showSubcategories')->name('blog.category.subcategories');
            Route::get('blog/subcategories/{categoryId}', 'getBlogSubcategories');
        });

        Route::controller(BoardController::class)->group(function () {
            Route::get('boards/create/', 'createBoard')->name('board.create');
            Route::get('boards/edit/{id}', 'editBoard')->name('board.edit');
            Route::post('boards/save', 'boardSave')->name('board.save');
            Route::get('board/index', 'boardShow')->name('board.index');
            Route::get('board/delete/{id}', 'boardDelete')->name('board.delete');
        });

        Route::controller(ClassController::class)->group(function () {
            Route::get('class/create/', 'createClass')->name('class.create');
            Route::get('class/edit/{id}', 'editClass')->name('class.edit');
            Route::post('class/save', 'classSave')->name('class.save');
            Route::get('class/index', 'classShow')->name('class.index');
            Route::get('class/delete/{id}', 'classDelete')->name('class.delete');
        });

        Route::controller(BookSetController::class)->group(function () {
            Route::get('bookset/create/', 'createBookSet')->name('bookset.create');
            Route::get('bookset/edit/{id}', 'editBookSet')->name('bookset.edit');
            Route::post('bookset/save', 'bookSetSave')->name('bookset.save');
            Route::get('bookset/index', 'bookSetShow')->name('bookset.index');
            Route::get('bookset/delete/{id}', 'bookSetDelete')->name('bookset.delete');
        });

        //by jitesh
        Route::controller(LevelController::class)->group(function () {
            Route::get('level/create/', 'createLevel')->name('level.create');
            Route::get('level/edit/{id}', 'editLevel')->name('level.edit');
            Route::post('level/save', 'levelSave')->name('level.save');
            Route::get('level/index', 'levelShow')->name('level.index');
            Route::get('level/delete/{id}', 'levelDelete')->name('level.delete');
        });

        Route::controller(LanguageController::class)->group(function () {
            Route::get('language/create/', 'createLanguage')->name('language.create');
            Route::get('language/edit/{id}', 'editLanguage')->name('language.edit');
            Route::post('language/save', 'languageSave')->name('language.save');
            Route::get('language/index', 'languageShow')->name('language.index');
            Route::get('language/delete/{id}', 'languageDelete')->name('language.delete');
        });
        Route::controller(LessonController::class)->group(function () {
            Route::get('lesson/create/', 'createLessonNumber')->name('lesson.create');
            Route::get('lesson/edit/{id}', 'editLessonNumber')->name('lesson.edit');
            Route::post('lesson/save', 'lessonNumberSave')->name('lesson.save');
            Route::get('lesson/index', 'lessonNumberShow')->name('lesson.index');
            Route::get('lesson/delete/{id}', 'lessonNumberDelete')->name('lesson.delete');
        });

        Route::controller(SubjectController::class)->group(function () {
            Route::get('subject/create/', 'createSubject')->name('subject.create');
            Route::get('subject/edit/{id}', 'editSubject')->name('subject.edit');
            Route::post('subject/save', 'subjectSave')->name('subject.save');
            Route::get('subject/index', 'subjectShow')->name('subject.index');
            Route::get('subject/delete/{id}', 'subjectDelete')->name('subject.delete');
        });

        Route::controller(MediumController::class)->group(function () {
            Route::get('medium/create/', 'createMedium')->name('medium.create');
            Route::get('medium/edit/{id}', 'editMedium')->name('medium.edit');
            Route::post('medium/save', 'mediumSave')->name('medium.save');
            Route::get('medium/index', 'mediumShow')->name('medium.index');
            Route::get('medium/delete/{id}', 'mediumDelete')->name('medium.delete');
        });

        Route::controller(BookSeriesController::class)->group(function () {
            Route::get('bookSeries/create/', 'createBookseries')->name('book.series.create');
            Route::get('bookSeries/edit/{id}', 'editBookSeries')->name('book.series.edit');
            Route::post('bookSeries/save', 'bookSeriesSave')->name('book.series.save');
            Route::get('bookSeries/index', 'bookSeriesShow')->name('book.series.index');
            Route::get('bookSeries/delete/{id}', 'bookSeriesDelete')->name('book.series.delete');
        });

        Route::controller(EnquiriesController::class)->group(function () {
            Route::get('enquiries', 'allEnquiries')->name('enquiries');
            Route::get('enquiry/view/{id}', 'enquiryView')->name('enquiry.view');
            Route::post('enquiry/save/{id}', 'enquirySave')->name('enquiry.save');
        });
        Route::controller(SchoolController::class)->group(function () {
            Route::get('school-list', 'schoolList')->name('school.list');
            Route::get('school-verify/{id}', 'schoolVerify')->name('school.verify');
            Route::get('school-access-code/{id}', 'schoolAccessCode')->name('school.access.code');
            Route::get('school-edit/{id}', 'schoolEdit')->name('school.edit');
            Route::post('school-update', 'schoolUpdate')->name('school.update');
            Route::get('school-access-code/delete/{id}', 'schoolAccessDeleted')->name('school.access.code.delete');
            // Export routes
            Route::get('school-access-code/export/excel/{classId}', 'exportExcel')->name('class.access.code.export.excel');
            Route::get('school-access-code/export/csv/{classId}', 'exportCSV')->name('class.access.code.export.csv');
            Route::get('school-access-code/export/print/{classId}', 'exportPrint')->name('class.access.code.export.print');
        });
        Route::controller(PrefixController::class)->group(function () {
            Route::get('prefix-list', 'prefixList')->name('prefix.list');
            Route::get('prefix-edit/{id}', 'prefixEdit')->name('prefix.edit');
            Route::post('prefix-update', 'prefixUpdate')->name('prefix.update');
            Route::get('prefix-access-code/delete/{id}', 'prefixDelete')->name('prefix.delete');
        });

        Route::controller(MediaGallaryController::class)->group(function () {
            Route::get('media/gallery/upload', 'mediaGalleryUpload')->name('media.gallery.upload');
            Route::post('create/folder', 'createFolder')->name('create.folder');
            Route::get('folder/list', 'folderList')->name('folder.list');
            Route::get('media/gallery/folder/view/{id}', 'mediaGalleryFolderView')->name('media.gallery.folder.view');
            Route::post('store/files', 'storeFile')->name('store.files');
            Route::get('media/gallery/delete/{id}', 'mediaGalleryDelete')->name('media.gallery.delete');
            Route::get('media/gallery-file/delete/{id}', 'fileDelete')->name('media.gallery.file.delete');
            Route::get('class/media/gallery/folder', 'classmediaGalleryFolder')->name('class.media.gallery.folder');
        });
    });
});

Route::prefix('school-portal')->group(function () {
    // Route::middleware(['auth'])->group(function () {
    Route::middleware(['auth'])->group(function () {
        Route::controller(\App\Http\Controllers\schoolPortal\DashboardController::class)->group(function () {
            Route::get('dashboard', 'dashboard')->name('sp.dashboard');
        });
        Route::controller(SchoolPortalProfileController::class)->group(function () {
            Route::post('upload-profile-image', 'uploadProfileImage')->name('sp.upload.profile.image');
            Route::post('change-password', 'changePassword')->name('sp.change.password');
            Route::post('update-profile-details', 'updateProfileDetails')->name('sp.update.profile.details');
            Route::post('update-profile-address', 'updateProfileAddress')->name('sp.update.profile.address');
        });
        Route::controller(SchoolPortalPlannerController::class)->group(function () {
            Route::get('daily/planner', 'dailyPlanner')->name('daily.planner');
            Route::get('chapter/details', 'chapterDetails')->name('chapter.details');
        });
        Route::controller(SchoolPortalUserController::class)->group(function () {
            Route::get('student/manager', 'studentManager')->name('sp.student.manager');
            Route::post('student/save', 'userSave')->name('sp.student.save');

            Route::get('teacher/manager', 'teacherManager')->name('sp.teacher.manager');
            Route::post('teacher/save', 'userSave')->name('sp.teacher.save');
            Route::get('edit/teacher', 'editTeacher')->name('sp.edit.teacher');
            Route::get('/students/{id}', 'getStudentData');
            Route::get('/cities/{state}', 'getCities')->name('sp.getCities');
        });

        Route::controller(SchoolPortalController::class)->group(function () {
            Route::get('class/books', 'classBooks')->name('class.books');
            Route::get('class/subject/planner', 'classSubjectPlanner')->name('class.subject.planner');
            Route::get('lesson/planner', 'lessonPlanner')->name('lesson.planner');
            Route::get('lesson/view', 'lessonView')->name('lesson.view');
            Route::get('online/class', 'onlineClass')->name('online.class');
            Route::get('online/class/details', 'onlineClassDetails')->name('online.class.details');
        });
        Route::controller(MediaContentController::class)->group(function () {
            Route::get('content/upload', 'contentUpload')->name('content.upload');
            Route::post('create/folder', 'createFolder')->name('sp.create.folder');
            Route::get('content/folder/view/{id}', 'contentFolderView')->name('content.folder.view');
            Route::post('store/files', 'storeFile')->name('sp.store.files');
            Route::get('content/delete/{id}', 'contentDelete')->name('content.delete');
            Route::get('content-file/delete/{id}', 'fileDelete')->name('content.file.delete');
            Route::get('class/content/folder', 'classContentFolder')->name('class.content.folder');
            Route::get('/search-class-courses', 'search')->name('class.course.search');
        });

        Route::controller(MyCoursesController::class)->group(function () {
            Route::get('my-courses', 'myCourses')->name('sp.my.courses');
            Route::get('class-subject/{id}', 'classSubject')->name('sp.class.subject');
            Route::get('course-listing/access-codes/{id}', 'classAccessCodeView')->name('sp.access.codes');
            Route::get('course-listing/{id}/{class_id}', 'courseListing')->name('sp.course.listing');
            Route::post('course-listing/assign-access-codes', 'assignAccessCodes')->name('sp.assign.access.codes');
            Route::get('courses-details', 'coursesDetails')->name('sp.courses.details');
        });
    });
});

// Public Routes
Route::controller(LoginController::class)->group(function () {
    Route::get('login', 'index')->name('login');
    Route::post('login/submit', 'loginSubmit')->name('login.submit');
    Route::get('login/otp', 'loginOtp')->name('login.otp');
    Route::post('login/emailverify/check', 'loginEmailverifyCheck')->name('login.emailverify.check');
    Route::match(['get', 'post'], '/login/otp/fill', 'loginOtpFill')->name('login.otp.fill');
    Route::post('login/otp/check', 'loginOtpCheck')->name('login.otp.check');
    Route::post('resend-otp', 'resendOtp')->name('login.resend.otp');
    Route::get('logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('register', 'index')->name('register');
    Route::post('register/store', 'store')->name('register.store');
    Route::post('register/otp/check', 'registerOtpCheck')->name('register.otp.check');
});

Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('forgot_password', 'forgotPassword')->name('forgot_password');
    // Route::get('forgot_password/otp/fill', 'forgotPasswordOtpFill')->name('forgotPassword.otp.fill');
    Route::post('password/reset/otp/check', 'forgotPasswordOtpCheck')->name('forgot_password_otp_check');
    Route::match(['get', 'post'], 'password/reset/otp', 'resetOtpFill')->name('password_otp');
    // Route::post('password/reset/otp', 'reset_otp_fill')->name('password_otp');
});

Route::controller(ResetPasswordController::class)->group(function () {
    Route::get('password/reset', 'resetPassword')->name('password.reset');
    Route::post('password/reset/submit', 'resetPasswordSubmit')->name('reset.password.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::controller(HomeController::class)->group(function () {
        Route::get('home', 'index')->name('user.dashboard');
        Route::get('get-class-courses/{class_id}', 'getClassCourses')->name('get.class.courses');
        Route::post('purchase-subscription', 'purchaseSubscription')->name('purchase.subscription');
        Route::post('validate-access-code', 'validateAccessCode')->name('validate.access.code');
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
