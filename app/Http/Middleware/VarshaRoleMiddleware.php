<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VarshaRoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $role = (string) $request->session()->get('varsha_role', '');

        if ($role === '' || ! in_array($role, $allowedRoles, true)) {
            abort(403, 'You are not allowed to access this page.');
        }

        return $next($request);
    }
}
