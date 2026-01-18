<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // Check if user has admin role
        if (Auth::user()->role !== 'admin') {
            // If user is not admin, redirect to dashboard with error
            return redirect()->route('dashboard')->with('error', 'Access denied. Admin only.');
        }

        // User is admin, proceed to next middleware/controller
        return $next($request);
    }
}