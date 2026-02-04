<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ActivityLog;

class LogLoginActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log login activity only on successful login
        if (auth()->check() && session()->has('login_timestamp') === false) {
            try {
                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'login',
                    'model_type' => 'User',
                    'model_id' => auth()->id(),
                    'ip_address' => $request->ip(),
                ]);

                session()->put('login_timestamp', now());
            } catch (\Exception $e) {
                // Silently fail if activity log can't be created
            }
        }

        return $response;
    }
}
