<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request and verify the user's role and granular permissions.
     */
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        // Guard against member or normal user entering admin backend
        if (!$user->canAccessAdminPanel()) {
            if ($user->isMember()) {
                return redirect()->route('member.login')
                    ->with('error', '🔒 Access Denied: The Admin panel is reserved for Staff & Editors. Please use the Member Portal.');
            }

            abort(403, 'Access Denied: You do not have permission to access the administration console.');
        }

        // Check granular permission if specified
        if ($permission !== null && !$user->hasPermission($permission)) {
            // Also check if permission has a menu_ or manage_ counterpart
            $counterpart = str_starts_with($permission, 'manage_')
                ? str_replace('manage_', 'menu_', $permission)
                : (str_starts_with($permission, 'menu_') ? str_replace('menu_', 'manage_', $permission) : null);

            if ($counterpart && $user->hasPermission($counterpart)) {
                return $next($request);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Forbidden',
                    'message' => "Access Denied: You do not have the required permission ('{$permission}').",
                ], 403);
            }

            abort(403, "Access Denied: Your role ({$user->role_label}) does not have permission to access this module ('{$permission}').");
        }

        return $next($request);
    }
}
