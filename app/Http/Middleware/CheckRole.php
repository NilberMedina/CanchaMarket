<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ?string $roles = null)
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        if (! $roles) {
            return $next($request);
        }

        $user = Auth::user();
        $allowedRoles = array_map('trim', explode(',', $roles));

        if (! in_array($user->role, $allowedRoles, true)) {
            abort(403, 'No autorizado.');
        }

        return $next($request);
    }
}
