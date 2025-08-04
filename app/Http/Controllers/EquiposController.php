<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasFactory;
use App\Models\Equipos;
use App\Models\Categoria;

class EquiposController extends Controller
{
    public function mostrar_equipos()
    {
        $equipos = Equipos::all();
        $categorias = Categoria::all();
        return view('equipos', compact('equipos', 'categorias'));
    }
    
    public function formulario_equipos()
    {
        $categorias = Categoria::all();
        return view('crear_equipo', compact('categorias'));
        
    }
    
    public function guardar_equipo(Request $request)
    {
        $request->validate([
            'ip' => 'required|string|max:200',
            'marca' => 'required|string|max:200',
            'numero_serie' => 'required|string|max:200',
            'procesador' => 'required|string|max:200',
            'memoria' => 'required|string|max:200',
            'disco_duro_tipo' => 'required|string|max:200',
            'tamaño_disco' => 'required|string|max:200',
            'sistema_operativo' => 'required|string|max:200',
            'id_categoria' => 'required|exists:categoria,id_categoria',
        ]);

        
        Equipos::create($request->all());

        return redirect()->route('equipos')->with('success','su rol a sido creado exitosamente');
    }
    
    public function detalle_equipo($id)
{
    
    $equipos = Equipos::findOrFail($id);  

    return view('detalle_equipo', compact('equipos'));
}
  
    public function formulario_modificar_equipos($id)
{
    $equipos = Equipos::findOrFail($id);
    $categorias = Categoria::all(); 
    return view('editar_equipo', compact('equipos', 'categorias'));
}
    
    public function actualizar_equipo(Request $request, $id)
    {
        $request->validate([
            'ip' => 'required|string|max:200',
            'marca' => 'required|string|max:200',
            'numero_serie' => 'required|string|max:200',
            'procesador' => 'required|string|max:200',
            'memoria' => 'required|string|max:200',
            'disco_duro_tipo' => 'required|string|max:200',
            'tamaño_disco' => 'required|string|max:200',
            'sistema_operativo' => 'required|string|max:200',
            'id_categoria' => 'required|exists:categoria,id_categoria',
        ]);

        $equipos = Equipos::findOrFail($id);
        $equipos ->update($request->all());
        $categorias = Categoria::all();

        return redirect()->route('equipos' )->with('success','Rol actualizado exitosamente.');
    }

    public function eliminar_equipo($id)
    {
        $equipos = Equipos::findOrFail($id);
        $equipos->delete();

        return redirect()->route('equipos')->with('success','El rol de a eliminado con exito');
    }
}
