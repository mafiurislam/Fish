<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login')->with('error', 'Please log in to access the admin portal.');
        }

        if (!auth()->user()->isStaff()) {
            auth()->logout();
            return redirect()->route('admin.login')->with('error', 'Unauthorized. Access restricted to store administrators and staff.');
        }

        return $next($request);
    }
}
