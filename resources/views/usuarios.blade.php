<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Listado de Usuarios</title>
    <script src="https://kit.fontawesome.com/106dbebdec.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<script>
setTimeout(() => {
  const toast = document.getElementById("toastSuccess");
  if (toast) {
    toast.classList.remove("show");
    setTimeout(() => toast.style.display = "none", 500); 
  }
}, 2000);
</script>


<div class="modal fade" id="modalSesion" tabindex="-1" aria-labelledby="modalSesionLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title w-100 text-center" id="modalSesionLabel">Sesión Actual</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        @if(session('id_usuario'))
            <p><strong>Nombre:</strong> {{ session('nombre') }}</p>
            <p><strong>Rol:</strong> {{ session('rol') }}</p>
        @else
            <p class="text-danger text-center">No hay sesión activa.</p>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<body>

<div class="container mt-1 ms-3">
  <button class="btn btn-primary mt-4" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
    <i class="fa-solid fa-ellipsis-vertical fa-lg me-2"></i>Menú
  </button>

  <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
      <h3 class="offcanvas-title mt-2 ms-1" id="offcanvasExampleLabel">Menú</h3>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>

    <div class="offcanvas-body p-0">
      <nav class="nav flex-column mt-4">

        <a class="nav-link fs-5 px-3 py-3 ms-2 mb-3 d-flex align-items-center gap-3 text-strong {{ request()->routeIs('usuarios_equipos') ? 'active bg-primary  bg-opacity-75 text-white' : '' }}" href="{{ route('usuarios_equipos') }}">
          <i class="fa-solid fa-users-gear fa-lg"></i>
          <span>Usuarios Equipos</span>
        </a>

        <a class="nav-link fs-5 px-3 py-3 ms-2 mb-3 d-flex align-items-center gap-3 text-strong {{ request()->routeIs('entrega_consumibles') ? 'active bg-primary bg-opacity-75 text-white' : '' }}" href="{{ route('entrega_consumibles') }}">
          <i class="fa-solid fa-keyboard fa-lg"></i>
          <span>Entrega Consumibles</span>
        </a>

        <a class="nav-link fs-5 px-3 py-3 ms-2 mb-3 d-flex align-items-center gap-3 text-strong {{ request()->routeIs('usuarios') ? 'active bg-primary bg-opacity-75 text-white' : '' }}" href="{{ route('usuarios') }}">
          <i class="fa-solid fa-users fa-lg"></i>
          <span>Usuarios</span>
        </a>

        <a class="nav-link fs-5 px-3 py-3 ms-2 mb-3 d-flex align-items-center gap-3 text-strong {{ request()->routeIs('equipos') ? 'active bg-primary  bg-opacity-75 text-white' : '' }}" href="{{ route('equipos') }}">
          <i class="fa-solid fa-computer fa-lg"></i>
          <span>Equipos</span>
        </a>

        <a class="nav-link fs-5 px-3 py-3 ms-2 mb-3 d-flex align-items-center gap-3  text-strong {{ request()->routeIs('categorias') ? 'active bg-primary  bg-opacity-75 text-white' : '' }}" href="{{ route('categorias') }}">
          <i class="fa-solid fa-box fa-lg"></i>
          <span>Categorías</span>
        </a>

        <a class="nav-link fs-5 px-3 py-3 ms-2 mb-3 d-flex align-items-center gap-3 text-strong {{ request()->routeIs('consumibles') ? 'active bg-primary bg-opacity-75  text-white' : '' }}" href="{{ route('consumibles') }}">
          <i class="fa-solid fa-print fa-lg"></i>
          <span>Consumibles</span>
        </a>

        <a class="nav-link fs-5 px-3 py-3 ms-2 mb-3 d-flex align-items-center gap-3  text-strong {{ request()->routeIs('roles_usuarios') ? 'active bg-primary bg-opacity-75 text-white' : '' }}" href="{{ route('roles_usuarios') }}">
          <i class="fa-solid fa-user-tie fa-lg"></i>
          <span>Roles de Usuario</span>
        </a>


 <a href="#" 
   class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2 px-3 py-1 ms-2 mb-3" 
   data-bs-toggle="modal" data-bs-target="#modalSesion" 
   style="height: 38px; min-width: 160px;">
  <i class="fa-solid fa-circle-info"></i> Ver Sesión
</a>

<form action="{{ route('logout') }}" method="GET" class="ms-2 mb-3" style="height: 38px; min-width: 160px;">
  @csrf
  <button type="submit" class="btn btn-outline-danger d-flex align-items-center justify-content-center gap-2 px-3 py-1 w-100" style="height: 38px;">
    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
  </button>
</form>



      </nav>
    </div>
  </div>
</div>


@if(session('success'))
<div class="position-relative" aria-live="polite" aria-atomic="true">
  <div class="toast-container position-absolute top-0 end-0 p-3">
    <div id="toastSuccess" class="toast text-bg-success border-0 fade show" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          {{ session('success') }}
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
      </div>
    </div>
  </div>
</div>
@endif




<div class="container mt-5">
    <button type="button" class="btn btn-success mb-3 mt-5" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">
    <i class="fa-solid fa-user-plus fa-lg me-2"></i>Crear Nuevo Usuario
</button>

<div class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h4 class="modal-title text-center w-100" style="color: #FFFFFF;" id="crearUsuarioModalLabel">
                    Crear Nuevo Usuario
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('guardar_usuario') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>

                    <div class="mb-3">
                        <label for="departamento" class="form-label">Departamento</label>
                        <input type="text" class="form-control" id="departamento" name="departamento" required>
                    </div>

                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo</label>
                        <input type="email" class="form-control" id="correo" name="correo" required>
                    </div>

                    <div class="mb-3">
                        <label for="contraseña" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contraseña" name="contraseña" required>
                    </div>

                    <div class="mb-3">
                        <label for="contraseña_confirmation" class="form-label">Confirmar Contraseña</label>
                        <input type="password" class="form-control" id="contraseña_confirmation" name="contraseña_confirmation" required>
                    </div>

                    <div class="mb-3">
                        <label for="id_rol" class="form-label">Rol</label>
                        <select class="form-select @error('id_rol') is-invalid @enderror" id="id_rol" name="id_rol" required>
                            <option value="">Seleccione un Rol</option>
                            @foreach($rolusuario as $rol)
                                <option value="{{ $rol->id_rol }}" {{ old('id_rol') == $rol->id_rol ? 'selected' : '' }}>
                                    {{ $rol->tipo_rol }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Crear</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

    <table class="table mt-4 table-hover shadow p-4" style="border-radius: 10px; overflow: hidden;">
        <thead style="background-color: #3f7fff; color: #ffffff;" class="text-center">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Departamento</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @forelse($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id_usuario }}</td>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->departamento }}</td>
                    <td>{{ $usuario->correo }}</td>
                    <td>{{ $usuario->rolusuario->tipo_rol ?? 'Sin rol' }}</td>
                    <td>
                        
                        <button type="button" class="btn btn-info btn-sm me-1" data-bs-toggle="modal" data-bs-target="#detalleUsuarioModal{{ $usuario->id_usuario }}">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                         <div class="modal fade text-start" id="detalleUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="detalleUsuarioLabel{{ $usuario->id_usuario }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-info">
                                <h3 class="modal-title text-center w-100" style="color: #FFFFFF;" id="detalleUsuarioLabel{{ $usuario->id_usuario }}">Detalles del Usuario</h3>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>ID:</strong> {{ $usuario->id_usuario }}</p>
                                <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
                                <p><strong>Departamento:</strong> {{ $usuario->departamento }}</p>
                                <p><strong>Correo:</strong> {{ $usuario->correo }}</p>
                                <p><strong>Rol:</strong> {{ $usuario->rolusuario->tipo_rol ?? 'Sin rol' }}</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-info" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>

                        <button type="button" class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editarUsuarioModal{{ $usuario->id_usuario }}">
                            <i class="fa-solid fa-pen-to-square fa-lg"></i>
                        </button>
                        <div class="modal fade text-start" id="editarUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="editarUsuarioLabel{{ $usuario->id_usuario }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title text-center w-100" style="color: #e6ea00  ;" id="editarUsuarioLabel{{ $usuario->id_usuario }}">Editar Usuario</h3>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('actualizar_usuario', $usuario->id_usuario) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="nombre{{ $usuario->id_usuario }}" class="form-label">Nombre</label>
                                        <input type="text" class="form-control" id="nombre{{ $usuario->id_usuario }}" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required />
                                    </div>

                                    <div class="mb-3">
                                        <label for="departamento{{ $usuario->id_usuario }}" class="form-label">Departamento</label>
                                        <input type="text" class="form-control" id="departamento{{ $usuario->id_usuario }}" name="departamento" value="{{ old('departamento', $usuario->departamento) }}" required />
                                    </div>

                                    <div class="mb-3">
                                        <label for="correo{{ $usuario->id_usuario }}" class="form-label">Correo</label>
                                        <input type="email" class="form-control" id="correo{{ $usuario->id_usuario }}" name="correo" value="{{ old('correo', $usuario->correo) }}" required />
                                    </div>

                                    <div class="mb-3">
                                        <label for="contraseña{{ $usuario->id_usuario }}" class="form-label">Contraseña</label>
                                        <input type="password" class="form-control" id="contraseña{{ $usuario->id_usuario }}" name="contraseña" />
                                    </div>

                                    <div class="mb-3">
                                        <label for="contraseña_confirmation{{ $usuario->id_usuario }}" class="form-label">Confirmar Contraseña</label>
                                        <input type="password" class="form-control" id="contraseña_confirmation{{ $usuario->id_usuario }}" name="contraseña_confirmation" />
                                    </div>

                                    <div class="mb-3">
                                        <label for="id_rol{{ $usuario->id_usuario }}" class="form-label">Rol</label>
                                        <select name="id_rol" id="id_rol{{ $usuario->id_usuario }}" class="form-select" required>
                                            @foreach($rolusuario as $roles)
                                                <option value="{{ $roles->id_rol }}" {{ $usuario->id_rol == $roles->id_rol ? 'selected' : '' }}>
                                                    {{ $roles->tipo_rol }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3 d-flex justify-content-between ">
                                        <button type="submit" class="btn btn-primary mt-3">Actualizar</button>
                                        <button type="button" class="btn btn-secondary mt-3" data-bs-dismiss="modal">Cancelar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

<button type="button" class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#eliminarUsuarioModal{{ $usuario->id_usuario }}">
    <i class="fa-sharp fa-solid fa-trash fa-lg"></i>
</button>
<div class="modal fade" id="eliminarUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="eliminarUsuarioLabel{{ $usuario->id_usuario }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title text-center w-100"" id="eliminarUsuarioLabel{{ $usuario->id_usuario }}" style="color: #ff0000  ;"">Confirmar Eliminación</h3>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro que deseas eliminar al usuario <br><strong>{{ $usuario->nombre }}</strong>?</p>
      </div>

      <div class="modal-footer">
        <form action="{{ route('eliminar_usuario', $usuario->id_usuario) }}" method="POST" style="display:inline-block;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>

    </div>
  </div>
</div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="text-center">No se encontraron usuarios.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
