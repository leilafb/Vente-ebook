<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CaptureReferralCode
{
    public function handle(Request $request, Closure $next)
    {
        // Si déjà stocké, ne pas écraser
        if (!$request->session()->has('referral_code')) {
            $ref = $request->query('ref');

            if (is_string($ref)) {
                $ref = strtoupper(trim($ref));

                // garde-fous simples
                if ($ref !== '' && strlen($ref) <= 32) {
                    $request->session()->put('referral_code', $ref);
                }
            }
        }

        return $next($request);
    }
}