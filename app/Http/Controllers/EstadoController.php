<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasFactory; 
use App\Models\Estado;
class EstadoController extends Controller
{
     public function mostrar_estado()
    {
        $estados = Estado::all();
        return view('estados', compact('estados'));
    }
    
    public function formulario_estado()
    {
        return view('crear_estado');
    }
    
    public function guardar_estado(Request $request)
    {
        $request->validate([
            'tipo_estado' => 'required|string|max:200',
        ]);

        
        Estado::create($request->all());

        return redirect()->route('categorias')->with('success', 'Categoría creada con éxito.');
    }
    
    public function detalle_estado($id)
{
    
    $estados = Estado::findOrFail($id);  

    return view('detalles_estado', compact('estados'));
}
    public function formulario_modificar_estado($id)
    {
        $estados = Estado::findOrFail($id);
        return view('editar_estado', compact('estados'));
    }
    
    public function actualizar_estado(Request $request, $id)
    {
        $request->validate([
            'tipo_estado' => 'required|string|max:200',
        ]);

        $estados = Estado::findOrFail($id);
        $estados->update($request->all());

        return redirect()->route('estados')->with('success', 'Categoría actualizada con éxito.');
    }

    public function eliminar_estado($id)
    {
        $estados = Estado::findOrFail($id);
        $estados->delete();

        return redirect()->route('estados')->with('success', 'Categoría eliminada con éxito.');
    }
}
