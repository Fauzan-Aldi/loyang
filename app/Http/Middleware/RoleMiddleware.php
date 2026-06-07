<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('role:pusat') or ->middleware('role:pusat,cabang')
     *
     * @param Request $request
     * @param Closure $next
     * @param string ...$roles  Allowed roles (comma-separated via route definition)
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, $roles)) {
            if ($request->expectsJson() || $request->header('X-Inertia')) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            return redirect()->route('dashboard')->with('flash', [
                'isSuccess' => false,
                'message' => 'Anda tidak memiliki akses ke halaman tersebut.',
            ]);
        }

        return $next($request);
    }
}
