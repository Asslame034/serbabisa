<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsPekerja
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isPekerja()) {
            return redirect('/')->with('error', 'Akses khusus pekerja.');
        }

        return $next($request);
    }
}

