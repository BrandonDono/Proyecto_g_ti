<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consumibles;
use App\Models\HasFactory;

class ConsumiblesController extends Controller
{
    public function mostrar_consumibles()
    {
        $consumibles = Consumibles::all();
        return view('consumibles', compact('consumibles'));
    }
    
    public function formulario_consumibles()
    {
        return view('crear_consumibles');
    }
    
    public function guardar_consumibles(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:200',
        ]);

        
        Consumibles::create($request->all());

        return redirect()->route('consumibles')->with('success', 'Categoría creada con éxito.');
    }
    
    public function detalle_consumibles($id)
{
    
    $consumibles = Consumibles::findOrFail($id);  

    return view('detalles_consumibles', compact('consumibles'));
}

    public function formulario_modificar_consumibles($id)
    {
        $consumibles = Consumibles::findOrFail($id);
        return view('editar_consumibles', compact('consumibles'));
    }
    
    public function actualizar_consumibles(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'required|string|max:200',
        ]);

        $consumibles = Consumibles::findOrFail($id);
        $consumibles->update($request->all());

        return redirect()->route('consumibles')->with('success', 'Categoría actualizada con éxito.');
    }

    public function eliminar_consumibles($id)
    {
        $consumibles = Consumibles::findOrFail($id);
        $consumibles->delete();

        return redirect()->route('consumibles')->with('success', 'Categoría eliminada con éxito.');
    }
}
