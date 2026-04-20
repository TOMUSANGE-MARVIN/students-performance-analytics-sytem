<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: role:hod  or  role:hod,lecturer  or  role:admin,super_admin
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            // Redirect to their correct dashboard instead of 403
            return match ($userRole) {
                'super_admin', 'admin' => redirect('/admin/dashboard'),
                'hod'      => redirect('/hod/dashboard'),
                'lecturer' => redirect('/lecturer/dashboard'),
                'student'  => redirect('/student/dashboard'),
                default    => abort(403, 'Unauthorized'),
            };
        }

        return $next($request);
    }
}
