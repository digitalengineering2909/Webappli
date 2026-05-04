<?php

namespace App\Traits;

trait AuthenticatedUser
{
    /**
     * Check if user is authenticated and has the required permission
     * 
     * @param string $permission
     * @return \Illuminate\Http\RedirectResponse|null
     */
    protected function checkAuthAndPermission($permission)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }
        
        if (!auth()->user()->hasPermission($permission)) {
            return redirect()->back()->with('error', "You do not have permission to access this feature.");
        }
        
        return null; // No redirect needed
    }

    /**
     * Check if user is authenticated and is admin
     * 
     * @return \Illuminate\Http\RedirectResponse|null
     */
    protected function checkAuthAndAdmin()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }
        
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'You do not have permission to access admin features.');
        }
        
        return null; // No redirect needed
    }

    /**
     * Check if user is authenticated (for API responses)
     * 
     * @return \Illuminate\Http\JsonResponse|null
     */
    protected function checkAuthForApi()
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this page.'
            ], 401);
        }
        
        return null; // No redirect needed
    }

    /**
     * Check if user is authenticated and has permission (for API responses)
     * 
     * @param string $permission
     * @return \Illuminate\Http\JsonResponse|null
     */
    protected function checkAuthAndPermissionForApi($permission)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this page.'
            ], 401);
        }
        
        if (!auth()->user()->hasPermission($permission)) {
            return response()->json([
                'success' => false,
                'message' => "You do not have permission to access this feature."
            ], 403);
        }
        
        return null; // No redirect needed
    }
}
