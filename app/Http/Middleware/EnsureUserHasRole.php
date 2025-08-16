<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        //dd($user);

        // Si no tiene roles activos, denegar acceso
        if (!$user->roles()->exists()) {
            abort(403, 'No tienes roles asignados para acceder a esta sección.');
        }

        // Si se especificaron roles específicos, verificar que tenga al menos uno
        if (!empty($roles)) {
            if (!$user->hasAnyRole($roles)) {
                abort(403, 'No tienes permisos suficientes para acceder a esta sección.');
            }
        }

        return $next($request);
    }
}
