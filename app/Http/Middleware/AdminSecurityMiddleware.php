<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminSecurityMiddleware
{
    /**
     * Handle an incoming request.
     * Additional security layer for admin panel
     */
    public function handle(Request $request, Closure $next)
    {
        // Log all admin access attempts
        if (auth()->guard('admin')->check()) {
            $admin = auth()->guard('admin')->user();
            
            // Check for suspicious activity patterns
            $suspiciousPatterns = [
                'eval(',
                'base64_decode(',
                'exec(',
                'system(',
                'shell_exec',
                'passthru',
                '../',
                '..\\',
                '<script',
                'javascript:',
                'onload=',
                'onerror=',
            ];
            
            $requestData = json_encode($request->all());
            $isSuspicious = false;
            
            foreach ($suspiciousPatterns as $pattern) {
                if (stripos($requestData, $pattern) !== false) {
                    $isSuspicious = true;
                    break;
                }
            }
            
            // Block suspicious requests
            if ($isSuspicious) {
                // Block the request
                abort(403, 'Suspicious activity detected');
            }
            
            // Track admin session changes
            $currentIp = $request->ip();
            $sessionKey = 'admin_last_ip_' . $admin->id;
            $lastIp = session($sessionKey);
            
            session([$sessionKey => $currentIp]);
        }
        
        return $next($request);
    }
}
