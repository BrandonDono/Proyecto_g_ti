<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Listado de Entregas</title>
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
}, 3000);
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
    <div class="container">
        <button type="button" class="btn btn-success mb-4 mt-3" data-bs-toggle="modal" data-bs-target="#crearEntrega">
            <i class="fa-solid fa-box-open fa-lg me-2"></i>Agregar Entrega
        </button>

        <div class="modal fade" id="crearEntrega" tabindex="-1" aria-labelledby="crearEntregaLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-success">
                        <h4 class="modal-title text-center w-100" style="color: #FFFFFF;" id="crearEntregaLabel">Asignar Entrega</h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('guardar_entregaconsumibles') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                              <label>Departamento</label>
                                <select id="departamentoFilter" name="departamento" class="form-control" onchange="actualizarUsuarioEquipo()">
                                    @foreach($departamentos as $dep)
                                        <option value="{{ $dep }}" {{ (isset($departamento) && $departamento == $dep) ? 'selected' : '' }}>
                                            {{ $dep }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Usuario Equipo</label>
                                <select name="id_usuario_equipo" id="usuarioEquipoSelect" class="form-control" required>
                                    @foreach($usuarios_equipos as $rel)
                                        <option value="{{ $rel->id_usuario_equipo }}">
                                            {{ $rel->usuarios->nombre }} - {{ $rel->equipos->marca }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Consumible</label>
                                <select name="id_consumible" class="form-control" required>
                                    @foreach($consumibles as $item)
                                        <option value="{{ $item->id_consumible }}">{{ $item->descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Fecha de Entrega</label>
                                <input type="date" name="fecha_entrega" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Cantidad Entregada</label>
                                <input type="number" name="cantidad_entregada" class="form-control" min="1" required>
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

        <table class="table mt-4 table-hover shadow p-4" style="border-radius: 10px; overflow: hidden;">
            <thead style="background-color: #3f7fff; color: #ffffff;" class="text-center">
                <tr>
                    <th>Usuario</th>
                    <th>Equipo</th>
                    <th>Consumible</th>
                    <th>Fecha</th>
                    <th>Cantidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach($entregas as $entrega)
                <tr>
                    <td>{{ $entrega->usuario_equipo->usuarios->nombre }}</td>
                    <td>{{ $entrega->usuario_equipo->equipos->marca }}</td>
                    <td>{{ $entrega->consumible->descripcion }}</td>
                    <td>{{ $entrega->fecha_entrega }}</td>
                    <td>{{ $entrega->cantidad_entregada }}</td>
                    <td>
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detalleUsuarioModal{{ $entrega->id_entrega }}">
                            <i class="fa-solid fa-eye"></i>
                        </button>

                        <div class="modal fade text-start" id="detalleUsuarioModal{{ $entrega->id_entrega }}" tabindex="-1" aria-labelledby="detalleUsuarioLabel{{ $entrega->id_entrega }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-center w-100" style="color: #0133de;" id="detalleUsuarioLabel{{ $entrega->id_entrega }}">Detalles de Entrega</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>ID:</strong> {{ $entrega->id_entrega }}</p> 
                                        <p><strong>Usuario:</strong> {{ $entrega->usuario_equipo->usuarios->nombre }}</p> 
                                        <p><strong>Consumible:</strong> {{ $entrega->consumible->descripcion }}</p>
                                        <p><strong>Equipo:</strong> {{  $entrega->usuario_equipo->equipos->marca}}</p> 
                                        <p><strong>Fecha de Entrega:</strong> {{ $entrega->fecha_entrega }}</p> 
                                        <p><strong>Cantidad:</strong> {{ $entrega->cantidad_entregada }}</p> 
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editarEntregaModal{{ $entrega->id_entrega_consumible }}">
                           <i class="fa-solid fa-pen-to-square fa-lg"></i>
                        </button>

                        <!-- Modal Editar -->
                        <div class="modal fade" id="editarEntregaModal{{ $entrega->id_entrega_consumible }}" tabindex="-1" aria-labelledby="editarEntregaLabel{{ $entrega->id_entrega_consumible }}" aria-hidden="true">
                          <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                              <div class="modal-header bg-warning">
                                <h5 class="modal-title w-100 text-center" id="editarEntregaLabel{{ $entrega->id_entrega_consumible }}">Editar Entrega</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                              </div>
                              <div class="modal-body">
                                <form action="{{ route('actualizar_entregaconsumibles', $entrega->id_entrega_consumible) }}" method="POST">
                                  @csrf
                                  @method('PUT')

                                  <div class="mb-3">
                                     <label class="form-label text-start d-block mb-1">Departamento</label>
                                    <select id="departamentoFilter{{ $entrega->id_entrega_consumible }}" name="departamento" class="form-control" onchange="actualizarUsuarioEquipo({{ $entrega->id_entrega_consumible }})">
                                      @foreach($departamentos as $dep)
                                        <option value="{{ $dep }}" {{ (isset($departamento) && $departamento == $dep) ? 'selected' : '' }}>
                                          {{ $dep }}
                                        </option>
                                      @endforeach
                                    </select>
                                  </div>

                                  <div class="mb-3">
                                    <label class="form-label text-start d-block mb-1">Usuario Equipo</label>
                                    <select name="id_usuario_equipo" id="usuarioEquipoSelect{{ $entrega->id_entrega_consumible }}" class="form-control" required>
                                      @foreach($usuarios_equipos as $rel)
                                        <option value="{{ $rel->id_usuario_equipo }}" {{ $rel->id_usuario_equipo == $entrega->id_usuario_equipo ? 'selected' : '' }}>
                                          {{ $rel->usuarios->nombre }} - {{ $rel->equipos->marca }}
                                        </option>
                                      @endforeach
                                    </select>
                                  </div>

                                  <div class="mb-3">
                                    <label class="form-label text-start d-block mb-1">Consumible</label>
                                    <select name="id_consumible" class="form-control" required>
                                      @foreach($consumibles as $item)
                                        <option value="{{ $item->id_consumible }}" {{ $item->id_consumible == $entrega->id_consumible ? 'selected' : '' }}>
                                          {{ $item->descripcion }}
                                        </option>
                                      @endforeach
                                    </select>
                                  </div>

                                  <div class="mb-3">
                                    <label class="form-label text-start d-block mb-1">Fecha de Entrega</label>
                                    <input type="date" name="fecha_entrega" class="form-control" value="{{ $entrega->fecha_entrega }}" required>
                                  </div>

                                  <div class="mb-3">
                                    <label class="form-label text-start d-block mb-2">Cantidad Entregada</label>
                                    <input type="number" name="cantidad_entregada" class="form-control" value="{{ $entrega->cantidad_entregada }}" min="1" required>
                                  </div>

                                  <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-warning">Guardar cambios</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>



<button type="button" class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#eliminarEntrega{{ $entrega->id_entrega_consumible }}">
    <i class="fa-sharp fa-solid fa-trash fa-lg"></i>
</button>

<div class="modal fade" id="eliminarEntrega{{ $entrega->id_entrega_consumible }}" tabindex="-1" aria-labelledby="eliminarEntrega{{ $entrega->id_entrega_consumible }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title text-center w-100"" id="eliminarEntrega{{ $entrega->id_entrega_consumible }}" style="color: #ff0000  ;"">Confirmar Eliminación</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro que deseas eliminar la entrega <br><strong>{{$entrega->consumible->descripcion}} a {{ $rel->usuarios->nombre }} - {{ $rel->equipos->marca }}</strong>?</p>
      </div>

      <div class="modal-footer">
        <form action="{{ route('eliminar_entregaconsumibles', $entrega->id_entrega_consumible) }}" method="POST" style="display:inline-block;">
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
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
  function actualizarUsuarioEquipo(idModal = '') {
    // Definir selects según modal: '' para crear, o id para editar
    const departamento = idModal 
      ? document.getElementById('departamentoFilter' + idModal)
      : document.getElementById('departamentoFilter');
      
    const usuarioEquipoSelect = idModal 
      ? document.getElementById('usuarioEquipoSelect' + idModal)
      : document.getElementById('usuarioEquipoSelect');

    if (!departamento || !usuarioEquipoSelect) return;

    const dep = departamento.value;
    const url = `{{ route('entrega_consumibles') }}?desde_modal=1&departamento=${encodeURIComponent(dep)}`;

    fetch(url)
      .then(res => res.text())
      .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const nuevoSelect = doc.getElementById(idModal ? 'usuarioEquipoSelect' + idModal : 'usuarioEquipoSelect');
        if (nuevoSelect) {
          const valorActual = usuarioEquipoSelect.value;
          usuarioEquipoSelect.innerHTML = nuevoSelect.innerHTML;

          if ([...usuarioEquipoSelect.options].some(o => o.value === valorActual)) {
            usuarioEquipoSelect.value = valorActual;
          } else {
            usuarioEquipoSelect.selectedIndex = 0;
          }
        }
      });
  }

  // Cuando se abre un modal de editar, actualizar el select usuario equipo automáticamente
  document.querySelectorAll('[id^=editarEntregaModal]').forEach(modalEl => {
    modalEl.addEventListener('show.bs.modal', event => {
      const id = modalEl.id.replace('editarEntregaModal', '');
      actualizarUsuarioEquipo(id);
    });
  });

  // Al cargar la página, selecciona el primer usuario equipo en el modal crear
  document.addEventListener('DOMContentLoaded', () => {
    const usuarioEquipoSelectCrear = document.getElementById('usuarioEquipoSelect');
    if (usuarioEquipoSelectCrear && usuarioEquipoSelectCrear.options.length > 0) {
      usuarioEquipoSelectCrear.selectedIndex = 0;
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
