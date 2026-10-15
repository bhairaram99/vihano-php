<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (!$user || !$user->is_active) {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Your account is inactive or you must log in.');
        }

        // Super Admin has unrestricted access to everything
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Check against provided roles
        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            abort(403, 'Unauthorized. Your role (' . $user->role . ') does not permit this action.');
        }

        return $next($request);
    }
}
