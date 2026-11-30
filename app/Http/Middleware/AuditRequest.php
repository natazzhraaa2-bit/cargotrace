<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;

class AuditRequest
{
    private array $sensitiveRoutes = [
        'login', 'logout', 'password',
        'shipments.store', 'shipments.destroy',
        'admin.users',
    ];

    public function handle(Request $request, Closure $next): mixed
    {
        $response = $next($request);

        // Log write operations for authenticated users
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE']) && auth()->check()) {
            try {
                AuditLog::create([
                    'user_id'    => auth()->id(),
                    'action'     => strtolower($request->method()) . '_request',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url'        => $request->fullUrl(),
                    'method'     => $request->method(),
                ]);
            } catch (\Exception $e) {
                // Don't fail request due to audit logging failure
            }
        }

        return $response;
    }
}
