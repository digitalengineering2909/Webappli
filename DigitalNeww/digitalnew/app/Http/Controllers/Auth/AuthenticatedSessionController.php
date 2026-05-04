<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        
        // Check if user is active and approved
        if (!$user->isActive()) {
            Auth::logout();
            
            if ($user->isPendingIT()) {
                return redirect()->back()->withErrors([
                    'email' => 'Your account is pending IT approval. Please contact HR department.',
                ]);
            } elseif ($user->isRejected()) {
                return redirect()->back()->withErrors([
                    'email' => 'Your account has been rejected. Please contact HR department.',
                ]);
            } else {
                return redirect()->back()->withErrors([
                    'email' => 'Your account is not active. Please contact HR department.',
                ]);
            }
        }

        // Update last login time
        $user->update(['last_login_at' => now()]);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
