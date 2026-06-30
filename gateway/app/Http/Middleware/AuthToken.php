<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthToken
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('token')) {
            return redirect('/');
        }

        return $next($request);
    }
}