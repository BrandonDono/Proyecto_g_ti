<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasFactory; 
use App\Models\RolesUsuarios;

class RolesUsuariosController extends Controller
{
    
    public function mostrar_roles()
    {
        $rolusuario = RolesUsuarios::all();
        return view('roles_usuarios', compact('rolusuario'));
    }
    
    public function formulario_rol_usuario()
    {
        return view('crear_rol_usuario');
    }
    
    public function guardar_rol_usuario(Request $request)
    {
        $request->validate([
            'tipo_rol' => 'required|string|max:200',
        ]);

        
        RolesUsuarios::create($request->all());

        return redirect()->route('roles_usuarios')->with('success','su rol a sido creado exitosamente');
    }
    
    public function detalle_rol_usuario($id)
{
    
    $rolusuario = RolesUsuarios::findOrFail($id);  

    return view('detalles_roles', compact('rolusuario'));
}
  
    public function formulario_modificar_rolusuario($id)
    {
        $rolusuario = RolesUsuarios::findOrFail($id);
        return view('editar_rol', compact('rolusuario'));
    }
    
    public function actualizar_rol_usuario(Request $request, $id)
    {
        $request->validate([
            'tipo_rol' => 'required|string|max:200',
        ]);

        $rolusuario = RolesUsuarios::findOrFail($id);
        $rolusuario ->update($request->all());

        return redirect()->route('roles_usuarios')->with('success','Rol actualizado exitosamente.');
    }

    public function eliminar_rol_usuario($id)
    {
        $rolusuario = RolesUsuarios::findOrFail($id);
        $rolusuario->delete();

        return redirect()->route('roles_usuarios')->with('success','El rol de a eliminado con exito');
    }
}
