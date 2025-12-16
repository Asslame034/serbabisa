<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsMitra
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isMitra()) {
            return redirect('/')->with('error', 'Akses khusus mitra.');
        }

        return $next($request);
    }
}

