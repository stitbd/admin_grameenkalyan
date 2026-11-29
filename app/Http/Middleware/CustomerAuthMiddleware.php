<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {

            if (!auth('customer')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login first. Authentication token is required.',
                ], 401);
            }

            return $next($request);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired authentication token.',
            ], 401);
        }
    }
}