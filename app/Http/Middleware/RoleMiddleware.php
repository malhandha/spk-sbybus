<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim(Auth::user()->role->name ?? ''));
        if ($userRole === 'admin') {
            $userRole = 'superadmin';
        }

        $allowedRoles = array_map(function ($role) {
            $normalized = strtolower(trim($role));
            return $normalized === 'admin' ? 'superadmin' : $normalized;
        }, $roles);

        if (!in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}