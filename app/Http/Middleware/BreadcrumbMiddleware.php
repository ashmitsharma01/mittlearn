<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class BreadcrumbMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Define breadcrumbs for each route
        $routeName = Route::currentRouteName();
        $breadcrumbs = [];

        $breadcrumbMap = [
            'admin.dashboard' => [
                ['title' => 'Home', 'url' => route('admin.dashboard')],
                ['title' => 'Dashboard', 'url' => ''],
            ],
            'permissions.index' => [
                ['title' => 'Home', 'url' => route('admin.dashboard')],
                ['title' => 'Permissions', 'url' => route('permissions.index')],
            ],
            'roles.index' => [
                ['title' => 'Home', 'url' => route('admin.dashboard')],
                ['title' => 'Roles', 'url' => route('roles.index')],
            ],
            'admin.profile' => [
                ['title' => 'Home', 'url' => route('admin.dashboard')],
                ['title' => 'Profile', 'url' => route('admin.profile')],
            ],
            // Add more routes and breadcrumb mappings here as needed
        ];

        if (isset($breadcrumbMap[$routeName])) {
            $breadcrumbs = $breadcrumbMap[$routeName];
        }

        // Share breadcrumbs with all views
        view()->share('breadcrumbs', $breadcrumbs);

        return $next($request);
    }
}
