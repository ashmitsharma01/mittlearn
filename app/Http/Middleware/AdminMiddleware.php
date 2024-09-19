<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, $guard = 'web')
    {
        // Check if user is authenticated with the specified guard
        if (Auth::guard($guard)->check() && Auth::guard($guard)->user()->is_admin) {
            return $next($request);
        }

        return redirect('/login');
    }
}
