<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectLoginToClientLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Only intercept verify-email routes
        if ($request->is('verify-email/*')) {
            $id = $request->segment(2);
            $hash = $request->segment(3);
            
            // Verify the signature first (important for security)
            if (!$request->hasValidSignature()) {
                abort(403, 'Invalid verification link');
            }
            // Redirect to new URL format while preserving all query parameters
            $query = $request->query();
            $newUrl = url("/client/email-verification/verify/{$id}/{$hash}");
           
            if (!empty($query)) {
                $newUrl .= '?' . http_build_query($query);
            }
            
            return redirect($newUrl);
        }

        return $next($request);
    }
}
