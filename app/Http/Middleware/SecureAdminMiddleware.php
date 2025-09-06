<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $allowedIps = explode(',', env('ADMIN_ALLOWED_IPS', ''));
        $client_ip = !empty($request->header('x-forwarded-for')) ? explode(",", $request->header('x-forwarded-for'))[0] : $request->ip();

        if (app()->environment('local')) {
            $allowedIps[] = '127.0.0.1';
            $allowedIps[] = '::1';
        }
        
        if (!in_array($client_ip, $allowedIps)) {
            return redirect()->route('admin.ip.blocked');
        }

        return $next($request);
    }
}
