<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VarshaAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('varsha_logged_in')) {
            return redirect()->route('varsha.login');
        }

        return $next($request);
    }
}
