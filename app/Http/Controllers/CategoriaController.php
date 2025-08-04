<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\HasFactory;

class CategoriaController extends Controller
{

    public function mostrar_categorias()
    {
        $categorias = Categoria::all();
        return view('categorias', compact('categorias'));
    }
    
    public function formulario_categoria()
    {
        return view('crear_categoria');
    }
    
    public function guardar_categoria(Request $request)
    {
        $request->validate([
            'tipo_categoria' => 'required|string|max:250',
        ]);

        
        Categoria::create($request->all());

        return redirect()->route('categorias')->with('success', 'Categoría creada con éxito.');
    }
    
    public function detalle_categoria($id)
{
    
    $categoria = Categoria::findOrFail($id);  

    return view('detalles_categoria', compact('categoria'));
}
    public function formulario_modificar_categoria($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('editar_categoria', compact('categoria'));
    }
    
    public function actualizar_categoria(Request $request, $id)
    {
        $request->validate([
            'tipo_categoria' => 'required|string|max:250',
        ]);

        $categoria = Categoria::findOrFail($id);
        $categoria->update($request->all());

        return redirect()->route('categorias')->with('success', 'Categoría actualizada con éxito.');
    }

    public function eliminar_categoria($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();

        return redirect()->route('categorias')->with('success', 'Categoría eliminada con éxito.');
    }
}
