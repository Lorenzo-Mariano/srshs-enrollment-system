<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */

    // Available guards:
    // web (for admin)
    // students
    // teachers

    public function handle(Request $request, Closure $next, string $guard): Response
    {
        // Log::info('Provided guard:');
        // Log::info($guard);

        if (! auth()->guard($guard)->check()) {
            Log::info('User not authenticated on required guard: '.$guard);

            return redirect('/')->with('error', 'Please login to access this page.');
        }

        // $user = auth()->guard($guard)->user();

        // Log::info('CheckUserRole Middleware', [
        //     'user' => $user,
        //     'guard' => $guard,
        // ]);

        return $next($request);
    }
}
