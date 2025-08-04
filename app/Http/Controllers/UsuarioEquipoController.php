<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuarioEquipo;
use App\Models\Usuarios;
use App\Models\Equipos;
use App\Models\Categoria;

class UsuarioEquipoController extends Controller
{
    public function mostrar_usuario_equipo(Request $request)
    {
        $departamento = $request->get('departamento');
        $tipo_categoria = $request->get('tipo_categoria');

        $uniones = UsuarioEquipo::with(['usuarios', 'equipos.categoria'])->get();

        // Filtrar usuarios
        $usuariosQuery = Usuarios::query();
        if ($departamento) {
            $usuariosQuery->where('departamento', $departamento);
        }
        $usuarios = $usuariosQuery->get();

        // Filtrar equipos
        if ($tipo_categoria) {
            $categoria = Categoria::where('tipo_categoria', $tipo_categoria)->first();
            if ($categoria) {
                $equipos = Equipos::where('id_categoria', $categoria->id_categoria)->get();
            } else {
                $equipos = collect();
            }
        } else {
            $equipos = Equipos::all();
        }

        $departamentos = Usuarios::pluck('departamento')->unique();
        $categorias = Categoria::pluck('tipo_categoria')->unique();

        return view('usuarios_equipos', compact(
            'uniones',
            'usuarios',
            'equipos',
            'departamentos',
            'categorias',
            'departamento',
            'tipo_categoria'
        ));
    }

    public function guardar_usuario_equipo(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_equipo' => 'required|exists:equipos,id_equipo',
        ]);

        UsuarioEquipo::create([
            'id_usuario' => $request->id_usuario,
            'id_equipo' => $request->id_equipo,
            'fecha_asignacion' => now(),
        ]);

        return redirect()->route('usuarios_equipos', [
            'departamento' => $request->departamento,
            'tipo_categoria' => $request->tipo_categoria,
        ])->with('success', 'Relación guardada correctamente.');
    }

    public function detalle_usuario_equipo(Request $request)
    {
        //
    }

    public function actualizar_usuario_equipo(Request $request, $id)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_equipo' => 'required|exists:equipos,id_equipo',
        ]);

        $relacion = UsuarioEquipo::findOrFail($id);
        $relacion->update([
            'id_usuario' => $request->id_usuario,
            'id_equipo' => $request->id_equipo,
        ]);

        return redirect()->route('usuarios_equipos', [
            'departamento' => $request->departamento,
            'tipo_categoria' => $request->tipo_categoria,
        ])->with('success', 'Relación actualizada correctamente.');
    }

    public function eliminar_usuario_equipo(Request $request)
    {
        $request->validate([
            'id_usuario_equipo' => 'required|exists:usuario_equipo,id_usuario_equipo',
        ]);

        UsuarioEquipo::where('id_usuario_equipo', $request->id_usuario_equipo)->delete();

        return redirect()->route('usuarios_equipos', [
            'departamento' => $request->departamento,
            'tipo_categoria' => $request->tipo_categoria,
        ])->with('success', 'Relación eliminada correctamente.');
    }
}
