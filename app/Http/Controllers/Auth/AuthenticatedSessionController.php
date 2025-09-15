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
        try {
            $request->authenticate();
            $request->session()->regenerate();

            // Get authenticated user
            /** @var \App\Models\User $user */
            $user = Auth::user();

            Log::info('User login successful', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'user_id' => $user->id,
                'role' => $user->role,
            ]);

            if ($user->isAdmin()) {
                $redirectTo = route('admin.dashboard');
            } elseif ($user->isStudent()) {
                $redirectTo = route('student.dashboard');
            }

            return redirect()->intended($redirectTo)
                ->with('status', 'Login successful! Welcome back.');

        } catch (\Exception $e) {
            Log::warning('Failed login attempt', ['email' => $request->email, 'ip' => $request->ip(), 'error' => $e->getMessage()]);
            throw $e;
        }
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
