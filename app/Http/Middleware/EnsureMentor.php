<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMentor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isMentor()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Silakan login sebagai Mentor.',
            ]);
        }

        return $next($request);
    }
}
