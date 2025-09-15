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
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            Log::info('middleware rule not passed.');
            return redirect('/')->with('error', 'You do not have permission to access this page.');
        }

        Log::info('CheckUserRole Middleware', [
            'user' => $request->user(),
            'required_role' => $role,
        ]);

        return $next($request);
    }
}
