<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockSuspiciousIps
{
    /**
     * Block explicitly listed suspicious IPs (configurable via Admin Settings `blocked_ips`)
     * and common exploit/CMS probe paths before heavy route/session work executes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = '/' . ltrim(strtolower($request->path()), '/');

        // 1. Immediately reject known WordPress / exploit probe paths (no DB/view work)
        $blockedPrefixes = [
            '/xmlrpc.php',
            '/wp-login.php',
            '/wp-cron.php',
            '/wp-config.php',
            '/wp-includes/',
            '/wp-admin/',
            '/.env',
            '/.git',
            '/phpmyadmin',
            '/pma',
            '/cgi-bin/',
        ];
        foreach ($blockedPrefixes as $prefix) {
            if ($path === rtrim($prefix, '/') || str_starts_with($path, $prefix)) {
                return response('Forbidden', 403);
            }
        }

        // 2. Enforce dynamic IP blocklist stored in settings (`blocked_ips`)
        try {
            $rawBlocked = trim((string) Setting::get('blocked_ips', ''));
            if ($rawBlocked !== '') {
                $clientIp = $request->header('CF-Connecting-IP') ?: $request->ip();
                if ($clientIp) {
                    $ips = preg_split('/[\s,;]+/', $rawBlocked, -1, PREG_SPLIT_NO_EMPTY);
                    foreach ($ips as $rule) {
                        $rule = trim($rule);
                        if ($rule === '') continue;
                        if ($rule === $clientIp || $this->ipMatchesCidr($clientIp, $rule)) {
                            return response('Access Denied', 403);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Never block legitimate users if DB/cache is temporarily unavailable
        }

        return $next($request);
    }

    protected function ipMatchesCidr(string $ip, string $cidr): bool
    {
        if (!str_contains($cidr, '/')) {
            return false;
        }
        [$subnet, $bits] = explode('/', $cidr, 2);
        $ipLong = ip2long($ip);
        $subLong = ip2long($subnet);
        $bits = (int) $bits;
        if ($ipLong === false || $subLong === false || $bits < 0 || $bits > 32) {
            return false;
        }
        $mask = $bits === 0 ? 0 : (~0 << (32 - $bits));
        return ($ipLong & $mask) === ($subLong & $mask);
    }
}
