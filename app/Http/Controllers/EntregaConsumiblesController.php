<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EntregaConsumibles;
use App\Models\Consumibles;
use App\Models\UsuarioEquipo;

class EntregaConsumiblesController extends Controller
{
   public function mostrar_entregaconsumibles(Request $request)
{
    $departamento = $request->get('departamento');

    $entregas = EntregaConsumibles::with(['consumible', 'usuario_equipo'])->get();
    $consumibles = Consumibles::all();

    // Query para usuarios_equipos con filtros
    $usuarios_equipos = UsuarioEquipo::with(['usuarios', 'equipos']);

    if ($departamento) {
        $usuarios_equipos = $usuarios_equipos->whereHas('usuarios', function ($query) use ($departamento) {
            $query->where('departamento', $departamento);
        });
    }

    $usuarios_equipos = $usuarios_equipos->get();

    // Para llenar select departamentos disponibles
    $departamentos = \App\Models\Usuarios::pluck('departamento')->unique();

    return view('entrega_consumibles', compact('entregas', 'consumibles', 'usuarios_equipos', 'departamentos', 'departamento'));
}




    public function formulario_crear_entregaconsumibles()
    {
        $consumibles = Consumibles::all();
        $usuarios_equipos = UsuarioEquipo::with(['usuarios', 'equipos'])->get();
        return view('crear_entrega_consumibles', compact('consumibles', 'usuarios_equipos'));
    }

    public function guardar_entregaconsumibles(Request $request)
    {
        $request->validate([
            'id_consumible' => 'required|exists:consumibles,id_consumible',
            'id_usuario_equipo' => 'required|exists:usuario_equipo,id_usuario_equipo',
            'fecha_entrega' => 'required|date',
            'cantidad_entregada' => 'required|numeric|min:1'
        ]);

        EntregaConsumibles::create($request->all());
        return redirect()->route('entrega_consumibles')->with('success', 'Entrega registrada exitosamente.');
    }

    public function detalle_entregaconsumibles($id)
    {
        $entrega = EntregaConsumibles::with(['consumible', 'usuario_equipo'])->findOrFail($id);
        return view('detalle_entrega_consumibles', compact('entrega'));
    }

    public function formulario_editar_entregaconsumibles($id)
    {
        $entrega = EntregaConsumibles::findOrFail($id);
        $consumibles = Consumibles::all();
        $usuarios_equipos = UsuarioEquipo::with(['usuarios', 'equipos'])->get();
        return view('editar_entrega_consumibles', compact('entrega', 'consumibles', 'usuarios_equipos'));
    }

    public function actualizar_entregaconsumibles(Request $request, $id)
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

    public function eliminar_entregaconsumibles($id)
    {
        $entrega = EntregaConsumibles::findOrFail($id);
        $entrega->delete();
        return redirect()->route('entrega_consumibles')->with('success', 'Entrega eliminada exitosamente.');
    }
}
