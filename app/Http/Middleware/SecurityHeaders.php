<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Per-request nonce, usable in Blade as: nonce="{{ csp_nonce() }}"
        $nonce = base64_encode(random_bytes(16));
        app()->instance('csp-nonce', $nonce);

        // Make Vite tags carry the nonce automatically
        Vite::useCspNonce($nonce);

        /** @var Response $response */
        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
            'Cross-Origin-Resource-Policy' => 'same-site',
            'X-Permitted-Cross-Domain-Policies' => 'none',
            // Report-Only by default: nothing is blocked, violations are logged in the browser console.
            // Set config('security.csp_report_only') to false to enforce.
            (config('security.csp_report_only', true)
                ? 'Content-Security-Policy-Report-Only'
                : 'Content-Security-Policy') => $this->csp($nonce),
        ];

        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains; preload';
        }

        foreach ($headers as $name => $value) {
            // Don't override headers set explicitly by a controller
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }

    private function csp(string $nonce): string
    {
        // Allow the Vite dev server whenever public/hot exists (independent of APP_ENV/host)
        $dev = '';
        $ws = '';
        $hot = public_path('hot');
        if (is_file($hot)) {
            $origin = rtrim(trim(file_get_contents($hot)), '/');
            $dev = ' '.$origin;
            $ws = ' '.preg_replace('/^http/', 'ws', $origin);
        }

        $directives = [
            "default-src 'self'",
            // 'unsafe-eval' is required by the standard Alpine.js build (used by Livewire).
            // Remove it if you switch to @alpinejs/csp.
            "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval'{$dev}",
            "style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://fonts.googleapis.com{$dev}",
            "img-src 'self' data: blob: https:",
            "font-src 'self' data: https://fonts.bunny.net https://fonts.gstatic.com",
            "connect-src 'self'{$dev}{$ws}",
            "media-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];

        // Only when actually served over HTTPS (otherwise http assets on Laragon break)
        if (request()->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}

if (! function_exists('csp_nonce')) {
    function csp_nonce(): string
    {
        return app()->bound('csp-nonce') ? app('csp-nonce') : '';
    }
}
