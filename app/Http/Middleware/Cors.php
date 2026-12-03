<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Cors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $nonce = base64_encode(random_bytes(16));
        \Illuminate\Support\Facades\Vite::useCspNonce($nonce);
        view()->share('cspNonce', $nonce);
        if ($request->isMethod('OPTIONS')) {
            return response('', 204)
                ->header('Access-Control-Allow-Origin', env('ORIGIN_BASE_PATH'))
                ->header('Access-Control-Allow-Methods', 'POST, GET, PATCH, OPTIONS, PUT, DELETE')
                ->header('Access-Control-Allow-Headers', 'Content-Type, X-Auth-Token, Authorization, Origin')
                ->header('X-XSS-Protection', '1; mode=block')
                ->header('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->header('Permissions-Policy', 'geolocation=(self), microphone=(self), camera=(self), display-capture=(self)')
                ->header('Content-Security-Policy', "default-src 'self'; script-src 'self' 'wasm-unsafe-eval' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; font-src 'self' https://cdnjs.cloudflare.com data:; frame-ancestors 'none'; form-action 'self'; base-uri 'self'; object-src 'none';");
            }

        $response = $next($request);

        $response->headers->set('Access-Control-Allow-Origin', env('ORIGIN_BASE_PATH'));
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, X-Auth-Token, Authorization, Origin');
        $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, PATCH, OPTIONS, PUT, DELETE');
        $response->headers->set('Content-Security-Policy', 
            "default-src 'self' https://cloudflareinsights.com; " .
            "script-src 'self' https://cdnjs.cloudflare.com https://www.googletagmanager.com https://www.google-analytics.com 'nonce-{$nonce}' 'strict-dynamic' 'unsafe-inline' 'wasm-unsafe-eval' 'unsafe-eval'; " .
            "script-src-attr 'unsafe-inline'; " .
            "style-src 'self' https://cdnjs.cloudflare.com https://fonts.googleapis.com 'unsafe-inline'; " .
            "style-src-elem 'self' https://cdnjs.cloudflare.com https://fonts.googleapis.com 'unsafe-inline'; " .
            "style-src-attr 'unsafe-inline'; " .
            "font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com data:; " .
            "worker-src 'self' blob:; " .
            "connect-src 'self' http: https: ws: wss: https://www.google-analytics.com https://cloudflareinsights.com https://www.google.com; " .
            "img-src 'self' https://www.google-analytics.com https://*.cdninstagram.com https://*.fbcdn.net https://*.instagram.com https://*.rapidcdn.app https://rapidcdn.app https://*.snapinst.app https://snapinst.app https://*.snapsave.app https://snapsave.app https://*.fastdl.app https://fastdl.app cdninstagram.com fbcdn.net instagram.com data: blob:; " .
            "media-src 'self' blob: data: https://*.cdninstagram.com https://*.fbcdn.net https://*.instagram.com https://*.rapidcdn.app https://rapidcdn.app https://*.snapinst.app https://snapinst.app https://*.snapsave.app https://snapsave.app https://*.fastdl.app https://fastdl.app cdninstagram.com fbcdn.net instagram.com; " .
            "object-src 'none'; frame-ancestors 'none'; base-uri 'self'; form-action 'self';"
        );
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(self), microphone=(self), camera=(self), display-capture=(self)');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');
        return $response;
    }
}