<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UseAreaSessionCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $base = preg_replace('/(?:-admin|-pengawas)$/', '', (string) config('session.cookie'));

        $cookie = match (true) {
            $request->is('admin', 'admin/*') => $base.'-admin',
            $request->is('pengawas', 'pengawas/*') => $base.'-pengawas',
            default => $base,
        };

        config(['session.cookie' => $cookie]);

        return $next($request);
    }
}
