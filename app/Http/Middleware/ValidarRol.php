<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Usuarios;

class ValidarRol
{
    public function handle(Request $request, Closure $next, ...$rolesPermitidos)
    {
        $usuarioId = session('id_usuario');
        $rolSesion = session('rol');

        if (!$usuarioId) {
            return redirect()->route('login')->with('error', 'Debe iniciar sesión');
        }

        if (!$rolSesion) {
            $usuario = Usuarios::find($usuarioId);
            if (!$usuario) {
                return redirect()->route('login')->with('error', 'Usuario no encontrado');
            }

            $rolSesion = $usuario->rolusuario->tipo_rol ?? null;
            if (!$rolSesion) {
                return redirect()->route('login')->with('error', 'Rol no asignado');
            }
        }

        if (!in_array(strtolower($rolSesion), array_map('strtolower', $rolesPermitidos))) {
            return redirect()->route('login')->with('error', 'Acceso denegado');
        }

        return $next($request);
    }
}
