<?php

namespace App\Providers;

use App\Models\Board;
use App\Models\Medium;
use App\Models\Setting;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Blade::if('isPermission', function ($perm) {
            return isPermission($perm);
        });

        // Share current user and their additional details globally
        // View::composer('schoolPortal.layouts.master', function ($view) {
        View::composer('*', function ($view) {
            $links = Setting::pluck('field_value', 'field_name')->toArray();
            $adminSidebarUserRoles = Role::where('role_slug', 'like', '%school%')->get();
            $adminSidebarsytemUserRoles = Role::where('role_slug', 'not like', '%school%')->get();

            $currentUser = Auth::check()
                ? User::with('userAdditionalDetail', 'schoolDetails')->find(Auth::id())
                : null;
            $schoolMediumOptions = Medium::pluck('name', 'id')->toArray();
            $schoolBoardOptions = Board::pluck('name', 'id')->toArray();

            $view->with(['links' => $links, 'adminSidebarUserRoles' => $adminSidebarUserRoles, 'adminSidebarsytemUserRoles' => $adminSidebarsytemUserRoles, 'currentUser' => $currentUser, 'schoolMediumOptions' => $schoolMediumOptions, 'schoolBoardOptions' => $schoolBoardOptions]);
        });
    }
}
