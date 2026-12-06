<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Log;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
<<<<<<< HEAD
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {
        Log::info('ROLE MIDDLEWARE CHECK', [
            'user_id' => $request->user()?->id,
            'role_user' => $request->user()?->role?->name,
            'role_required' => $role,
            'session_id' => $request->session()->getId(),
            'auth_check' => auth()->check(),
        ]);
    
        if ($request->user()?->role?->name !== $role) {
=======
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $allowedRoles = array_map('trim', explode(',', $role));

        $userRole = $request->user()?->role?->name;

        if (!$userRole || !in_array($userRole, $allowedRoles, true)) {
>>>>>>> yudha
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }
    
        return $next($request);
    }
}
