<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
        Log::info($request);

        // Try to authenticate against the users table first (admin)
        if (Auth::guard('web')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            return redirect('/admin/dashboard')
                ->with('status', 'Login successful! Welcome back.');
        }

        if (Auth::guard('students')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            $student = Auth::guard('students')->user();
            Log::info('Logged in user hopefully');
            Log::info('User authenticated via students guard', [
                'id' => $student->StudentID,
                'email' => $student->Email,
                'name' => $student->FirstName.' '.$student->LastName,
            ]);

            return redirect('/student/dashboard')
                ->with('status', 'Login successful! Welcome back.');
        }

        if (Auth::guard('teachers')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('teacher.dashboard'))
                ->with('status', 'Login successful! Welcome back.');
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        foreach (['web', 'students', 'teachers'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Log::info('Logging out user from guard: '.$guard);
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
