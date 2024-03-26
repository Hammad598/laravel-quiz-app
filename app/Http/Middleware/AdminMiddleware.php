<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     if (!auth()->check()) {
    //         return redirect('/');
    //     }
    //     if (auth()->user()->roles()->where('title', 'user')->count() > 0) {
    //         return redirect('/');
    //     }

    //     return $next($request);

    //     // if (auth()->check() && auth()->user()->roles()->where('title', 'admin')->exists()) {
    //     //     return $next($request);
    //     // }
    //     // abort(403, 'Unauthorized action.');
    // }

    public function handle($request, Closure $next)
    {
        // Check if the user is authenticated
        if (Auth::check()) {
            // Check if the authenticated user has the "admin" role
            if (Auth::user()->hasRole('admin')) {
                return $next($request);
            }
        }

        // If the user is not authenticated or does not have the "admin" role, redirect or return an error response
        return redirect()->route('login')->with('error', 'You do not have permission to access this page.');
    }
}
