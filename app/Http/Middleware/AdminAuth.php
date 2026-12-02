<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('is_admin') !== true) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Sesi habis. Silakan login lagi.'], 401)
                : redirect()->route('login');
        }

        return $next($request);
    }
}
