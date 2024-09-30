<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class BreadcrumbMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $routeName = Route::currentRouteName();
        $breadcrumbs = $this->getBreadcrumbs($routeName, $request);

        // Share breadcrumbs with all views
        view()->share('breadcrumbs', $breadcrumbs);

        return $next($request);
    }

    protected function getBreadcrumbs($routeName, Request $request)
    {
        $baseBreadcrumbs = [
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
            'blog.index' => [
                ['title' => 'Home', 'url' => route('admin.dashboard')],
                ['title' => 'Blogs', 'url' => route('blog.index')],
            ],
            'blog.edit' => function () use ($request) {
                $id = $request->route('id');
                return [
                    ['title' => 'Home', 'url' => route('admin.dashboard')],
                    ['title' => 'Blogs', 'url' => route('blog.index')],
                    ['title' => 'Edit', 'url' => route('blog.edit', ['id' => $id])],
                ];
            },
        ];

        return isset($baseBreadcrumbs[$routeName])
            ? (is_callable($baseBreadcrumbs[$routeName]) ? $baseBreadcrumbs[$routeName]() : $baseBreadcrumbs[$routeName])
            : [];
    }
}
