<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Enforce dynamic Maintenance Mode configured in Admin -> Settings -> System.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Always allow admin panel, deploy runner, health check, webhooks, and static assets
        if (
            $request->is(
                'admin',
                'admin/*',
                'deploy-runner*',
                'up',
                'api/membership/*',
                'membership/webhook/*',
                'css/*',
                'js/*',
                'images/*',
                'storage/*',
                'uploads/*',
                'vendor/*',
                'build/*',
                'favicon.ico',
                'robots.txt'
            )
        ) {
            return $next($request);
        }

        // Safely read maintenance_mode flag from Settings
        try {
            $isMaintenance = (bool) Setting::get('maintenance_mode', false);
        } catch (\Throwable $e) {
            return $next($request);
        }

        if (!$isMaintenance) {
            return $next($request);
        }

        // Allow logged-in Admin / Staff users to preview the live site during maintenance
        $user = $request->user();
        if ($user && method_exists($user, 'canAccessAdminPanel') && $user->canAccessAdminPanel()) {
            return $next($request);
        }

        $message = trim((string) Setting::get(
            'maintenance_message',
            'IASSW portal is undergoing scheduled maintenance to upgrade academic resources. We will be back online shortly.'
        ));
        if ($message === '') {
            $message = 'We are currently performing scheduled maintenance. Please check back shortly.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'status'  => 'maintenance',
            ], 503, ['Retry-After' => '3600']);
        }

        $siteName = (string) Setting::get('company_name', 'IASSW AIETS');
        $contactEmail = trim((string) Setting::get('contact_email', 'support@iassw-aiets.org'));

        return response()
            ->view('errors.maintenance', [
                'maintenanceMessage' => $message,
                'siteName'           => $siteName,
                'contactEmail'       => $contactEmail,
            ], 503)
            ->header('Retry-After', '3600')
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
