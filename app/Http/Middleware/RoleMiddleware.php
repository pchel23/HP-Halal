<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, \Closure $next, ...$roles)
    {
        $userRole = auth()->user()?->role;
        $roleValue = $userRole instanceof \BackedEnum ? $userRole->value : $userRole;

        if (!in_array($roleValue, $roles)) {
            abort(403, 'У вас нет прав доступа к этому разделу');
        }

        return $next($request);
    }
}
