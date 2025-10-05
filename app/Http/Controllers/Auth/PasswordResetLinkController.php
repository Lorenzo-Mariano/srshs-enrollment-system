<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $userStatus = Password::broker('users')->sendResetLink(
            $request->only('email')
        );

        if ($userStatus === Password::RESET_LINK_SENT) {
            return back()->with('status', __($userStatus));
        }

        $student = Student::where('Email', $request->email)->first();
        if (! $student) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => __('passwords.user')]);
        }

        $studentStatus = Password::broker('students')->sendResetLink([
            'email' => $student->Email,
        ]);

        return $studentStatus === Password::RESET_LINK_SENT
                    ? back()->with('status', __($studentStatus))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($studentStatus)]);
    }
}
