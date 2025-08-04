<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Usuarios y Equipos</title>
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
        <button type="button" class="btn btn-success mb-4 mt-3" data-bs-toggle="modal" data-bs-target="#crearModal">
            <i class="fa-solid fa-user fa-lg"></i><i class="fa-solid fa-laptop fa-lg me-2"></i>Añadir Unión
        </button>

        <div class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="crearModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header  bg-success">
                        <h4 class="modal-title text-center w-100" style="color: #FFFFFF; id="crearModalLabel">Asignar usuario a equipo</h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="departamento" class="form-label">Departamento</label>
                                <select id="departamento" name="departamento" class="form-select">
                                    <option value="">Todos</option>
                                    @foreach($departamentos as $depto)
                                        <option value="{{ $depto }}" {{ $departamento == $depto ? 'selected' : '' }}>{{ $depto }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tipo_categoria" class="form-label">Categoría</label>
                                <select id="tipo_categoria" name="tipo_categoria" class="form-select">
                                    <option value="">Todas</option>
                                    @foreach($categorias as $cat)
                                        <option value="{{ $cat }}" {{ $tipo_categoria == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                   
                        <form action="{{ route('guardar_usuario_equipo') }}" method="POST" id="formulario-asignacion">
                            @csrf
                            <div class="mb-3">
                                <label for="id_usuario" class="form-label">Usuario</label>
                                <select name="id_usuario" id="id_usuario" class="form-select" required>
                                    <option value="">Seleccione un usuario</option>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id_usuario }}">{{ $usuario->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_equipo" class="form-label">Equipo</label>
                                <select name="id_equipo" id="id_equipo" class="form-select" required>
                                    <option value="">Seleccione un equipo</option>
                                    @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id_equipo }}">{{ $equipo->marca }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">Guardar asignación</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <table class="table mt-4 table-hover shadow p-4" style="border-radius: 10px; overflow: hidden;">
                <thead style="background-color: #3f7fff; color: #ffffff;" class="text-center">
                    <tr>
                        <th>Usuario</th>
                        <th>Departamento</th>
                        <th>Categoría</th>
                        <th>Equipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @forelse($uniones as $union)
                        <tr>
                            <td>{{ $union->usuarios->nombre ?? 'Sin usuario' }}</td>
                            <td>{{ $union->usuarios->departamento ?? '-' }}</td>
                            <td>{{ $union->equipos->categoria->tipo_categoria ?? '-' }}</td>
                            <td>{{ $union->equipos->marca ?? 'Sin equipo' }}</td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detalleUsuarioModal{{ $union->id_usuario_equipo }}">
                                    <i class="fa-solid fa-eye"></i>
                                </button>

                              
                                <div class="modal fade text-start" id="detalleUsuarioModal{{ $union->id_usuario_equipo }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-info">
                                                <h4 class="modal-title text-center w-100 text-white">Detalles de Usuario y Equipo</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>ID:</strong> {{ $union->id_usuario_equipo }}</p>
                                                <p><strong>Usuario:</strong> {{ $union->usuarios->nombre ?? 'Sin usuario' }}</p>
                                                <p><strong>Departamento:</strong> {{ $union->usuarios->departamento ?? '-' }}</p>
                                                <p><strong>Categoría:</strong> {{ $union->equipos->categoria->tipo_categoria ?? '-' }}</p>
                                                <p><strong>Equipo:</strong> {{ $union->equipos->marca ?? 'Sin equipo' }}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-info" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>



<button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editarModal{{ $union->id_usuario_equipo }}">
    <i class="fa-solid fa-pen-to-square"></i>
</button>

   
<div class="modal fade" id="editarModal{{ $union->id_usuario_equipo }}" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h4 class="modal-title w-100 text-center text-white">Editar Asignación</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Departamento</label>
            <select class="form-select filtro-editar" data-union-id="{{ $union->id_usuario_equipo }}" data-tipo="departamento">
              <option value="">Todos</option>
              @foreach($departamentos as $depto)
                <option value="{{ $depto }}" {{ $union->usuarios->departamento == $depto ? 'selected' : '' }}>{{ $depto }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Categoría</label>
            <select class="form-select filtro-editar" data-union-id="{{ $union->id_usuario_equipo }}" data-tipo="categoria">
              <option value="">Todas</option>
              @foreach($categorias as $cat)
                <option value="{{ $cat }}" {{ $union->equipos->categoria->tipo_categoria == $cat ? 'selected' : '' }}>{{ $cat }}</option>
              @endforeach
            </select>
          </div>
        </div>
        
        <form action="{{ route('actualizar_usuario_equipo', $union->id_usuario_equipo) }}" method="POST">
          @csrf
          @method('PUT')

          <input type="hidden" name="id_usuario_equipo" value="{{ $union->id_usuario_equipo }}">

          <div class="mb-3">
            <label class="form-label">Usuario</label>
            <select name="id_usuario" id="editar_usuario_{{ $union->id_usuario_equipo }}" class="form-select" required>
              @foreach($usuarios as $usuario)
                <option 
                  value="{{ $usuario->id_usuario }}" 
                  data-departamento="{{ $usuario->departamento }}" 
                  {{ $usuario->id_usuario == $union->id_usuario ? 'selected' : '' }}>
                  {{ $usuario->nombre }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Equipo</label>
            <select name="id_equipo" id="editar_equipo_{{ $union->id_usuario_equipo }}" class="form-select" required>
              @foreach($equipos as $equipo)
                <option 
                  value="{{ $equipo->id_equipo }}" 
                  data-categoria="{{ $equipo->categoria->tipo_categoria }}" 
                  {{ $equipo->id_equipo == $union->id_equipo ? 'selected' : '' }}>
                  {{ $equipo->marca }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-warning">Actualizar</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>



<button type="button" class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#eliminarRelacionModal{{ $union->id_usuario_equipo }}">
    <i class="fa-sharp fa-solid fa-trash fa-lg"></i>
</button>
<div class="modal fade" id="eliminarRelacionModal{{ $union->id_usuario_equipo}}" tabindex="-1" aria-labelledby="eliminarRelacionModal{{ $union->id_usuario_equipo }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header  bg-danger">
        <h4 class="modal-title text-center w-100 text-white" id="eliminarRelacionModal{{ $union->id_usuario_equipo }}">Confirmar Eliminación</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro que deseas eliminar la union<br><strong>{{ $union->usuarios->nombre ?? 'Sin usuario' }} - {{ $union->equipos->marca ?? 'Sin equipo' }}</strong>?</p>
      </div>

      <div class="modal-footer">
        <form action="{{ route('eliminar_usuario_equipo', $union->id_usuario_equipo) }}" method="POST" style="display:inline-block;">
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
                            <td colspan="5" class="text-center">No hay relaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', () => {
    const departamento = document.getElementById('departamento');
    const categoria = document.getElementById('tipo_categoria');

    function actualizarFormulario() {
        const dep = departamento.value;
        const cat = categoria.value;
        const url = `{{ route('usuarios_equipos') }}?desde_modal=1&departamento=${encodeURIComponent(dep)}&tipo_categoria=${encodeURIComponent(cat)}`;

        fetch(url)
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const nuevoUsuario = doc.querySelector('#id_usuario');
                const nuevoEquipo = doc.querySelector('#id_equipo');

                if (nuevoUsuario && nuevoEquipo) {
                    const selectUsuario = document.getElementById('id_usuario');
                    const selectEquipo = document.getElementById('id_equipo');

                    // Guardar valores actuales seleccionados
                    const valorUsuarioActual = selectUsuario.value;
                    const valorEquipoActual = selectEquipo.value;

                    // Reemplazar opciones
                    selectUsuario.innerHTML = nuevoUsuario.innerHTML;
                    selectEquipo.innerHTML = nuevoEquipo.innerHTML;

                    // Reasignar valor anterior si sigue disponible
                    if ([...selectUsuario.options].some(o => o.value === valorUsuarioActual)) {
                        selectUsuario.value = valorUsuarioActual;
                    } else {
                        selectUsuario.selectedIndex = 0; // o "" si hay opción vacía
                    }

                    if ([...selectEquipo.options].some(o => o.value === valorEquipoActual)) {
                        selectEquipo.value = valorEquipoActual;
                    } else {
                        selectEquipo.selectedIndex = 0;
                    }
                }
            });
    }

    departamento.addEventListener('change', actualizarFormulario);
    categoria.addEventListener('change', actualizarFormulario);
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const filtrarOpciones = (selectUsuarios, selectEquipos, depSel, catSel) => {
    for (const o of selectUsuarios.options) {
      o.style.display = (!depSel || depSel === o.getAttribute('data-departamento')) ? '' : 'none';
    }
    for (const o of selectEquipos.options) {
      o.style.display = (!catSel || catSel === o.getAttribute('data-categoria')) ? '' : 'none';
    }
  };

  const aplicarFiltrado = (contenedor) => {
    const depSel = contenedor.querySelector('select[data-tipo="departamento"]') || contenedor.querySelector('#departamento');
    const catSel = contenedor.querySelector('select[data-tipo="categoria"]') || contenedor.querySelector('#tipo_categoria');
    const selectUsuarios = contenedor.querySelector('select[id^="editar_usuario_"]') || contenedor.querySelector('#id_usuario');
    const selectEquipos = contenedor.querySelector('select[id^="editar_equipo_"]') || contenedor.querySelector('#id_equipo');

    if (!depSel || !catSel || !selectUsuarios || !selectEquipos) return;

    const filtrar = () => filtrarOpciones(selectUsuarios, selectEquipos, depSel.value, catSel.value);

    depSel.addEventListener('change', filtrar);
    catSel.addEventListener('change', filtrar);

    filtrar();
  };

  // Aplicar en formulario principal
  aplicarFiltrado(document);

  // Aplicar en cada modal (contenido)
  document.querySelectorAll('.modal-content').forEach(modal => aplicarFiltrado(modal));
});
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
