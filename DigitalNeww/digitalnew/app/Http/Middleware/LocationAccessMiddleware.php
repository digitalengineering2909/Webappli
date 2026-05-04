<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LocationAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Admin can access everything
        if ($user->hasRole('admin')) {
            return $next($request);
        }

        // HR Manager can access all locations
        if ($user->isHRManager()) {
            return $next($request);
        }

        // Check if user is trying to access location-specific data
        $locationId = $request->route('location_id') ?? $request->input('location_id');
        
        if ($locationId && !$user->canAccessLocation($locationId)) {
            abort(403, 'You do not have access to this location.');
        }

        return $next($request);
    }
}
