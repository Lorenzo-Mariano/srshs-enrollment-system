<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        foreach (config('auth.guards') as $guard => $guardConfig) {
            if (auth()->guard($guard)->check()) {
                // Log::info("TrackUserActivity: User authenticated on '$guard' guard.");
                $user = auth()->guard($guard)->user();

                if ($user && $guard == 'web') {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['last_active_at' => Carbon::now()]);

                    break;
                }

                if ($user && $guard == 'students') {
                    DB::table('students')
                        ->where('StudentID', $user->StudentID)
                        ->update(['last_active_at' => Carbon::now()]);

                    break;
                }
            }
        }

        return $next($request);
    }
}
