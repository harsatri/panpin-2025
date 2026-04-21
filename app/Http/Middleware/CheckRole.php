<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * Usage in routes: middleware('role:pemilik') or middleware('role:kasir,pemilik')
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            abort(401, 'Unauthorized');
        }

        // Handle both single role and multiple roles (variadic parameters)
        // e.g., middleware('role:pemilik') or middleware('role:kasir', 'pemilik')
        // Also handle comma-separated for backward compatibility: middleware('role:kasir,pemilik')
        $allowedRoles = [];
        foreach ($roles as $roleParam) {
            // Split by comma in case someone uses 'role:kasir,pemilik' format
            $allowedRoles = array_merge($allowedRoles, array_map('trim', explode(',', $roleParam)));
        }

        $userRole = $request->user()->peran;

        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Akses ditolak. Role yang dibutuhkan: '.implode(' atau ', $allowedRoles).'. Role Anda: '.$userRole);
        }

        return $next($request);
    }
}
