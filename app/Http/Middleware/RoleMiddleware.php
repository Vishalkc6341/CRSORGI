<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;
use App\Models\User;

class RoleMiddleware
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

        /** @var User $user */
        $user = Auth::user();
        
        // Convert incoming role args to enums or numeric ids
        $allowedRoles = array_map(function ($role) {
            if (is_numeric($role)) {
                return (int) $role; // numeric id supported
            }
            return UserRole::from($role);
        }, $roles);
        
        if (!$user->hasAnyRole($allowedRoles)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
