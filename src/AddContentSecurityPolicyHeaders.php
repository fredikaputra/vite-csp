<?php

declare(strict_types=1);

namespace FredikaPutra\ViteCsp;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;

final class AddContentSecurityPolicyHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (HttpResponse)  $next
     */
    public function handle(Request $request, Closure $next): HttpFoundationResponse
    {
        if (app()->environment('local')) {
            return $next($request);
        }

        Vite::useCspNonce();

        return $next($request)->withHeaders([
            'Content-Security-Policy' => "script-src 'nonce-".Vite::cspNonce()."'",
        ]);
    }
}