<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class CustomSanctumAuthentication
{
    public function handle(Request $request, Closure $next)
    {
        // Handle language header first
        if ($language = $request->header('Accept-Language')) {
            app()->setLocale($language);
        }
    
        // Check for auth token
        if ($token = $request->header('X-Auth-Token')) {
            $request->headers->set('Authorization', 'Bearer ' . $token);
            $token = str_replace('Bearer ', '', $token);
            
            $accessToken = PersonalAccessToken::findToken($token);
    
            if (!$accessToken) {
                return response()->json([
                    'status' => 'failed',
                    'message' => trans('auth.invalid_token')
                ], 401);
            }
            
            // Check if token is expired
            if (config('sanctum.expiration') && $accessToken->created_at->lte(now()->subMinutes(config('sanctum.expiration')))) {
                return response()->json([
                    'status' => 'failed',
                    'message' => trans('auth.token_expired')
                ], 401);
            }
            
            Auth::login($accessToken->tokenable);
        }
    
        return $next($request);
    }
}
