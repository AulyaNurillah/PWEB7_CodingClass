<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $role = session('role');
        if (!$role || !in_array($role, $roles)) {
            return redirect()->route('dashboard.guest')->with('error', 'Akses ditolak!');
        }
        return $next($request);
    }
}
