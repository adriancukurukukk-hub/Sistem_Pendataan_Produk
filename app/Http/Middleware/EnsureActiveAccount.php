<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() !== null && ! $request->user()->refresh()->is_active) {
            abort(403, 'Akun Anda sedang dinonaktifkan.');
        }

        return $next($request);
    }
}
