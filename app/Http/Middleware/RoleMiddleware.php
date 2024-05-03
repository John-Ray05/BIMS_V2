<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            // User is not logged in, redirect to login page
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if the user has any of the required roles
        if ($user->role == 'admin' || in_array($user->role, $roles)) {
            return $next($request);
        }
        
        return back();
    }
}
