<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasFactory;
use App\Models\Usuarios;
use App\Models\RolesUsuarios;
use Illuminate\Support\Facades\Hash;

class UsuariosController extends Controller
{
   public function mostrar_usuarios()
{
    $usuarios = Usuarios::all();
    $rolusuario = RolesUsuarios::all();  // Importante: pasar los roles para el select
    return view('usuarios', compact('usuarios', 'rolusuario'));
}

    
    public function formulario_usuario()
{
    $rolusuario = RolesUsuarios::all();
    return view('crear_usuario', compact('rolusuario'));
}
    
    public function guardar_usuario(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:200',
            'departamento' => 'required|string|max:200',
            'correo' => 'required|string|max:200',
            'contraseña' => 'required|string|min:8|max:250|confirmed',
            'id_rol' => 'required|exists:roles_usuarios,id_rol',
        ]);

        $usuario = new Usuarios($request->except('contraseña', 'contraseña_confirmation'));
$usuario->contraseña = Hash::make($request->contraseña);
$usuario->save();


        return redirect()->route('usuarios')->with('success','su rol a sido creado exitosamente');
    }
    
    public function detalle_usuario($id)
{
    
    $usuarios = Usuarios::findOrFail($id);  

    return view('detalle_usuario', compact('usuarios'));
}
  
    public function formulario_modificar_usuarios($id)
{
    $usuarios = Usuarios::findOrFail($id);
    $rolusuario = RolesUsuarios::all(); 
    return view('editar_usuario', compact('usuarios', 'rolusuario'));
}
    
    public function actualizar_usuario(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required|string|max:200',
        'departamento' => 'required|string|max:200',
        'correo' => 'required|string|max:200',
        'contraseña' => 'nullable|string|min:8|max:250|confirmed',
        'id_rol' => 'required|exists:roles_usuarios,id_rol',
    ]);

    $usuario = Usuarios::findOrFail($id);

    $usuario->fill($request->except('contraseña', 'contraseña_confirmation'));

    if ($request->filled('contraseña')) {
        $usuario->contraseña = Hash::make($request->contraseña);
    }

    $usuario->save();

    return redirect()->route('usuarios')->with('success', 'Usuario actualizado exitosamente.');
}


    public function eliminar_usuario($id)
    {
        $usuarios = Usuarios::findOrFail($id);
        $usuarios->delete();

        return redirect()->route('usuarios')->with('success','El rol de a eliminado con exito');
    }
}
