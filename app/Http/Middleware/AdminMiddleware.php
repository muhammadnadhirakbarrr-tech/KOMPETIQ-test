<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('user.role') !== 'admin') {
            abort(403, 'Akses ditolak. Tindakan ini hanya dapat dilakukan oleh Admin.');
        }

        return $next($request);
    }
}