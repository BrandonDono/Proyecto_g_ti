<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuarios;

class LoginController extends Controller
{
    public function formulario_login()
    {
        return view('login');
    }

    public function iniciar_sesion(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required|string',
        ]);

        $usuario = Usuarios::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->contraseña, $usuario->contraseña)) {
            return back()->with('error', 'Correo o contraseña incorrectos');
        }

     
        session([
            'id_usuario' => $usuario->id_usuario,
            'nombre' => $usuario->nombre,
            'rol' => $usuario->rolusuario->tipo_rol, 
        ]);

        return redirect()->route('usuarios')->with('success', 'Sesión iniciada exitosamente');
    }

    public function cerrar_sesion()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente');
    }
}
