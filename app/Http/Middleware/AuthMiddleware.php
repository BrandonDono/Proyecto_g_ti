<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthMiddleware
{
     public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('user_id')) {
            // Si no hay sesión, redirige a login
            return redirect()->route('login')->with('error', 'Debes iniciar sesión primero.');
        }

        return $next($request);
    }
}
