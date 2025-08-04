<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;


use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\RolesUsuariosController;
use App\Http\Controllers\ConsumiblesController;
use App\Http\Controllers\EstadoController;
use App\Http\Controllers\EquiposController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\UsuarioEquipoController;
use App\Http\Controllers\EntregaConsumiblesController;

// --- LOGIN / LOGOUT ---
Route::get('/', function () {
    return view('login');
});

Route::get('/login', [LoginController::class, 'formulario_login'])->name('login');
Route::post('/validar', [LoginController::class, 'iniciar_sesion'])->name('validacion_usuario');
Route::get('/logout', [LoginController::class, 'cerrar_sesion'])->name('logout');

// --- RUTAS PROTEGIDAS ---
Route::middleware([\App\Http\Middleware\ValidarRol::class . ':administrador'])->group(function () {

 //---CATEGORIAS---
    Route::get('/categorias', [CategoriaController::class, 'mostrar_categorias'])->name('categorias');
    Route::get('/categorias/crear', [CategoriaController::class, 'formulario_categoria'])->name('crear_categoria');
    Route::post('/categorias', [CategoriaController::class, 'guardar_categoria'])->name('guardar_categoria');
    Route::get('/categorias/{id}', [CategoriaController::class, 'detalle_categoria'])->name('detalles_categoria');
    Route::get('/categorias/{id}/editar', [CategoriaController::class, 'formulario_modificar_categoria'])->name('editar_categoria');
    Route::put('/categorias/{id}', [CategoriaController::class, 'actualizar_categoria'])->name('actualizar_categoria');
    Route::delete('/categorias/{id}', [CategoriaController::class, 'eliminar_categoria'])->name('eliminar_categoria');

    //---ROLESUSUARIOS---
    Route::get('/roles', [RolesUsuariosController::class, 'mostrar_roles'])->name('roles_usuarios');
    Route::get('/rol_usuario/crear', [RolesUsuariosController::class, 'formulario_rol_usuario'])->name('crear_rol_usuario');
    Route::post('/rol/guardar', [RolesUsuariosController::class, 'guardar_rol_usuario'])->name('guardar_rol_usuario');
    Route::get('/rol_usuario/{id}', [RolesUsuariosController::class, 'detalle_rol_usuario'])->name('detalles_roles');
    Route::get('/rol_usuario/{id}/editar', [RolesUsuariosController::class, 'formulario_modificar_rolusuario'])->name('editar_rol');
    Route::put('/rol_usuario/{id}', [RolesUsuariosController::class, 'actualizar_rol_usuario'])->name('actualizar_rol_usuario');
    Route::delete('/rol_usuario/{id}', [RolesUsuariosController::class, 'eliminar_rol_usuario'])->name('eliminar_rol_usuario');

    //---CONSUMIBLES---
    Route::get('/consumibles', [ConsumiblesController::class, 'mostrar_consumibles'])->name('consumibles');
    Route::get('/consumibles/crear', [ConsumiblesController::class, 'formulario_consumibles'])->name('crear_consumibles');
    Route::post('/consumibles/guardar', [ConsumiblesController::class, 'guardar_consumibles'])->name('guardar_consumibles');
    Route::get('/consumibles/{id}', [ConsumiblesController::class, 'detalle_consumibles'])->name('detalles_consumibles');
    Route::get('/consumibles/{id}/editar', [ConsumiblesController::class, 'formulario_modificar_consumibles'])->name('editar_consumibles');
    Route::put('/consumibles/{id}', [ConsumiblesController::class, 'actualizar_consumibles'])->name('actualizar_consumibles');
    Route::delete('/consumibles/{id}', [ConsumiblesController::class, 'eliminar_consumibles'])->name('eliminar_consumibles');

    //---ESTADOS---
    Route::get('/estados', [EstadoController::class, 'mostrar_estado'])->name('estados');
    Route::get('/estado/crear', [EstadoController::class, 'formulario_estado'])->name('crear_estado');
    Route::post('/estado/guardar', [EstadoController::class, 'guardar_estado'])->name('guardar_estado');
    Route::get('/estado/{id}', [EstadoController::class, 'detalle_estado'])->name('detalles_estado');
    Route::get('/estado/{id}/editar', [EstadoController::class, 'formulario_modificar_estado'])->name('editar_estado');
    Route::put('/estado/{id}', [EstadoController::class, 'actualizar_estado'])->name('actualizar_estado');
    Route::delete('/estado/{id}', [EstadoController::class, 'eliminar_estado'])->name('eliminar_estado');

    //---EQUIPOS---
    Route::get('/equipos', [EquiposController::class, 'mostrar_equipos'])->name('equipos');
    Route::get('/equipos/crear', [EquiposController::class, 'formulario_equipos'])->name('crear_equipo');
    Route::post('/equipo/guardar', [EquiposController::class, 'guardar_equipo'])->name('guardar_equipo');
    Route::get('/equipo/{id}', [EquiposController::class, 'detalle_equipo'])->name('detalle_equipo');
    Route::get('/equipo/{id}/editar', [EquiposController::class, 'formulario_modificar_equipos'])->name('editar_equipo');
    Route::put('/equipo/{id}', [EquiposController::class, 'actualizar_equipo'])->name('actualizar_equipo');
    Route::delete('/equipo/{id}', [EquiposController::class, 'eliminar_equipo'])->name('eliminar_equipo');

    //---USUARIOS---
    Route::get('/usuarios', [UsuariosController::class, 'mostrar_usuarios'])->name('usuarios');
    Route::get('/usuarios/crear', [UsuariosController::class, 'formulario_usuario'])->name('crear_usuario');
    Route::post('/usuario/guardar', [UsuariosController::class, 'guardar_usuario'])->name('guardar_usuario');
    Route::get('/usuario/{id}', [UsuariosController::class, 'detalle_usuario'])->name('detalle_usuario');
    Route::get('/usuario/{id}/editar', [UsuariosController::class, 'formulario_modificar_usuarios'])->name('editar_usuario');
    Route::put('/usuario/{id}', [UsuariosController::class, 'actualizar_usuario'])->name('actualizar_usuario');
    Route::delete('/usuario/{id}', [UsuariosController::class, 'eliminar_usuario'])->name('eliminar_usuario');

    //---USUARIOS_EQUIPOS---
    Route::get('/usuarios_equipos', [UsuarioEquipoController::class, 'mostrar_usuario_equipo'])->name('usuarios_equipos');
    Route::get('/usuario_equipo/crear', [UsuarioEquipoController::class, 'formulario_usuarios_equipos'])->name('crear_usuario_equipo');
    Route::post('/usuario_equipo/guardar', [UsuarioEquipoController::class, 'guardar_usuario_equipo'])->name('guardar_usuario_equipo');
    Route::get('/usuario_equipo/{id}', [UsuarioEquipoController::class, 'detalle_usuario_equipo'])->name('detalle_usuario_equipo');
    Route::get('/usuario_equipo/{id}/editar', [UsuarioEquipoController::class, 'formulario_modificar_usuario_equipo'])->name('editar_usuario_equipo');
    Route::put('/usuario_equipo/{id}', [UsuarioEquipoController::class, 'actualizar_usuario_equipo'])->name('actualizar_usuario_equipo');
    Route::delete('/usuario_equipo/{id}', [UsuarioEquipoController::class, 'eliminar_usuario_equipo'])->name('eliminar_usuario_equipo');
    Route::post('usuario_equipo/{id}', [UsuarioEquipoController::class, 'actualizar_usuario_equipo'])->name('actualizar_usuario_equipo');

    //---ENTREGA_CONSUMIBLES---
    Route::get('/entregas', [EntregaConsumiblesController::class, 'mostrar_entregaconsumibles'])->name('entrega_consumibles');
    Route::get('/entrega/crear', [EntregaConsumiblesController::class, 'formulario_crear_entregaconsumibles'])->name('crear_entrega_consumibles');
    Route::post('/entrega/guardar', [EntregaConsumiblesController::class, 'guardar_entregaconsumibles'])->name('guardar_entregaconsumibles');
    Route::get('/detalle/{id}', [EntregaConsumiblesController::class, 'detalle_entregaconsumibles'])->name('detalle_entrega_consumibles');
    Route::get('/{id}/editar', [EntregaConsumiblesController::class, 'formulario_editar_entregaconsumibles'])->name('editar_entrega_consumibles');
    Route::put('/actualizar/{id}', [EntregaConsumiblesController::class, 'actualizar_entregaconsumibles'])->name('actualizar_entregaconsumibles');
    Route::delete('/entrega_eliminar/{id}', [EntregaConsumiblesController::class, 'eliminar_entregaconsumibles'])->name('eliminar_entregaconsumibles');

});
