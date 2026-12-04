<?php
namespace App\Http\Middleware;

use Closure;

class SanitizeLocale
{
    public function handle($request, Closure $next)
    {
        $locale = $request->server('HTTP_ACCEPT_LANGUAGE');
        
        if ($locale) {
            $sanitized = $this->sanitizeLocale($locale);
            app()->setLocale($sanitized);
        }
        
        return $next($request);
    }
    
    protected function sanitizeLocale(string $locale): string
    {
        $primary = explode(',', $locale)[0];
        $primary = explode(';', $primary)[0];
        $primary = explode('-', $primary)[0];
        
        return in_array($primary, config('app.available_locales', ['en'])) 
            ? $primary 
            : config('app.fallback_locale', 'en');
    }
}