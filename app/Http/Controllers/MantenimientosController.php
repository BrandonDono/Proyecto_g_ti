<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MantenimientosController extends Controller
{
    public function mostrar_mantenimientos()
    {
        $mantenimientos = Mantenimientos::with(['consumible', 'usuario_equipo'])->get();
        return view('mantenimientos', compact('mantenimientos'));
    }

    public function formulario_crear_mantenimeinto()
    {
        $consumibles = Consumibles::all();
        $usuarios_equipos = UsuarioEquipo::with(['usuarios', 'equipos'])->get();
        return view('crear_mantenimiento', compact('mantenimientos', 'usuarios_equipos'));
    }

    public function guardar_mantenimiento(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:250',
            'tipo_mantenimiento' => 'required|string|max:200',
            'fecha_realizacion' => 'required|date',
            'id_usuario_equipo' => 'required|exists:usuario_equipo,id_usuario_equipo',
            'id_estado' => 'required|exists:estado,id_estado',
        ]);

        EntregaConsumibles::create($request->all());
        return redirect()->route('entrega_consumibles')->with('success', 'Entrega registrada exitosamente.');
    }

    public function detalle_mantenimiento($id)
    {
        $entrega = EntregaConsumibles::with(['consumible', 'usuario_equipo'])->findOrFail($id);
        return view('detalle_entrega_consumibles', compact('entrega'));
    }

    public function formulario_editar_mantenimeinto($id)
    {
        $entrega = EntregaConsumibles::findOrFail($id);
        $consumibles = Consumibles::all();
        $usuarios_equipos = UsuarioEquipo::with(['usuarios', 'equipos'])->get();
        return view('editar_entrega_consumibles', compact('entrega', 'consumibles', 'usuarios_equipos'));
    }

    public function actualizar_mantenimiento(Request $request, $id)
    {
        $request->validate([
            'id_consumible' => 'required|exists:consumibles,id_consumible',
            'id_usuario_equipo' => 'required|exists:usuario_equipo,id_usuario_equipo',
            'fecha_entrega' => 'required|date',
            'cantidad_entregada' => 'required|numeric|min:1'
        ]);

        $entrega = EntregaConsumibles::findOrFail($id);
        $entrega->update($request->all());
        return redirect()->route('entrega_consumibles')->with('success', 'Entrega actualizada exitosamente.');
    }

    public function eliminar_mantenimiento($id)
    {
        $entrega = EntregaConsumibles::findOrFail($id);
        $entrega->delete();
        return redirect()->route('entrega_consumibles')->with('success', 'Entrega eliminada exitosamente.');
    }
}
