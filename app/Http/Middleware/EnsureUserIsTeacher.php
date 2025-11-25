<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsTeacher
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Check if user is authenticated and has a teacher profile
        if (!$user || !$user->teacher) {
            Auth::logout();
            return redirect('/teacher/login')->with('error', 'Access denied. Only teachers can access this area.');
        }

        return $next($request);
    }
}