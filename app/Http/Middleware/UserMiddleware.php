<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // Check if user has user role
        if (Auth::user()->role !== 'user') {
            // If user is not regular user, redirect to dashboard with error
            return redirect()->route('dashboard')->with('error', 'Access denied. User access only.');
        }

        // User is regular user, proceed to next middleware/controller
        return $next($request);
    }
}