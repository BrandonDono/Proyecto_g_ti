<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Equipos</title>
    <script src="https://kit.fontawesome.com/106dbebdec.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <button type="button" class="btn btn-success mb-3 mt-5" data-bs-toggle="modal" data-bs-target="#crearEquipoModal">
        <i class="fa-solid fa-desktop fa-lg me-2"></i>Añadir Equipo
    </button>

    <div class="modal fade" id="crearEquipoModal" tabindex="-1" aria-labelledby="crearEquipoModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center w-100" style="color: #198754;" id="crearEquipoModal">
                        Crear Nuevo Equipo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form action="{{ route('guardar_equipo') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="ip" class="form-label">IP del equipo</label>
                            <input type="text" class="form-control" id="ip" name="ip" required>
                        </div>
                        <div class="mb-3">
                            <label for="marca" class="form-label">Marca</label>
                            <input type="text" class="form-control" id="marca" name="marca" required>
                        </div>
                        <div class="mb-3">
                            <label for="numero_serie" class="form-label">Número de serie</label>
                            <input type="text" class="form-control" id="numero_serie" name="numero_serie" required>
                        </div>
                        <div class="mb-3">
                            <label for="procesador" class="form-label">Procesador</label>
                            <input type="text" class="form-control" id="procesador" name="procesador" required>
                        </div>
                        <div class="mb-3">
                            <label for="memoria" class="form-label">Memoria</label>
                            <input type="text" class="form-control" id="memoria" name="memoria" required>
                        </div>
                        <div class="mb-3">
                            <label for="disco_duro_tipo" class="form-label">Tipo de disco</label>
                            <input type="text" class="form-control" id="disco_duro_tipo" name="disco_duro_tipo" required>
                        </div>
                        <div class="mb-3">
                            <label for="tamaño_disco" class="form-label">Tamaño del disco</label>
                            <input type="text" class="form-control" id="tamaño_disco" name="tamaño_disco" required>
                        </div>
                        <div class="mb-3">
                            <label for="sistema_operativo" class="form-label">Sistema operativo</label>
                            <input type="text" class="form-control" id="sistema_operativo" name="sistema_operativo" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_categoria" class="form-label">Categoría</label>
                            <select class="form-select @error('id_categoria') is-invalid @enderror" id="id_categoria" name="id_categoria">
                                <option value="">Seleccione una categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id_categoria }}" {{ old('id_categoria') == $categoria->id_categoria ? 'selected' : '' }}>
                                        {{ $categoria->tipo_categoria }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                         <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Crear</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <table class="table mt-4 table-hover shadow p-4" style="border-radius: 10px; overflow: hidden;">
        <thead style="background-color: #3f7fff; color: #ffffff;" class="text-center">
            <tr>
                <th>Número de serie</th>
                <th>IP</th>
                <th>Marca</th>
                <th>Procesador</th>
                <th>Memoria</th>
                <th>Disco duro</th>
                <th>Tamaño de disco</th>
                <th>Sistema operativo</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @forelse($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->numero_serie }}</td>
                    <td>{{ $equipo->ip }}</td>
                    <td>{{ $equipo->marca }}</td>
                    <td>{{ $equipo->procesador }}</td>
                    <td>{{ $equipo->memoria }}</td>
                    <td>{{ $equipo->disco_duro_tipo }}</td>
                    <td>{{ $equipo->tamaño_disco }}</td>
                    <td>{{ $equipo->sistema_operativo }}</td>
                    <td>{{ $equipo->categoria->tipo_categoria ?? 'Sin categoría' }}</td>
                    <td>
                  
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detalleEquipoModal{{ $equipo->id_equipo }}">
                            <i class="fa-solid fa-eye"></i>
                        </button>

                   
                        <div class="modal fade text-start" id="detalleEquipoModal{{ $equipo->id_equipo }}" tabindex="-1" aria-labelledby="detalleEquipoLabel{{ $equipo->id_equipo }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-center w-100" style="color: #0133de;" id="detalleEquipoLabel{{ $equipo->id_equipo }}">Detalles del Equipo</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>ID:</strong> {{ $equipo->id_equipo }}</p>
                                        <p><strong>IP:</strong> {{ $equipo->ip }}</p>
                                        <p><strong>Marca:</strong> {{ $equipo->marca }}</p>
                                        <p><strong>Número de serie:</strong> {{ $equipo->numero_serie }}</p>
                                        <p><strong>Procesador:</strong> {{ $equipo->procesador }}</p>
                                        <p><strong>Memoria:</strong> {{ $equipo->memoria }}</p>
                                        <p><strong>Tipo de disco:</strong> {{ $equipo->disco_duro_tipo }}</p>
                                        <p><strong>Tamaño de disco:</strong> {{ $equipo->tamaño_disco }}</p>
                                        <p><strong>Sistema operativo:</strong> {{ $equipo->sistema_operativo }}</p>
                                        <p><strong>Categoría:</strong> {{ $equipo->categoria->tipo_categoria ?? 'Sin categoría' }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

               
<button type="button" class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editarEquipoLabel{{ $equipo->id_equipo }}">
                            <i class="fa-solid fa-pen-to-square fa-lg"></i>
                        </button>
                        <div class="modal fade text-start" id="editarEquipoLabel{{ $equipo->id_equipo }}" tabindex="-1" aria-labelledby="editarEquipoLabel{{ $equipo->id_equipoo }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title text-center w-100" style="color: #e6ea00  ;" id="editarEquipoLabel{{ $equipo->id_equipo }}">Editar Equipo</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('actualizar_equipo', $equipo->id_equipo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="ip" class="form-label">IP del equipo</label>
                <input type="text" class="form-control" id="ip" name="ip" value="{{ old('ip', $equipo->ip) }}" required>
            </div>

            <div class="mb-3">
                <label for="marca" class="form-label">Marca</label>
                <input type="text" class="form-control" id="marca" name="marca" value="{{ old('marca', $equipo->marca) }}" required>
            </div>

            <div class="mb-3">
                <label for="numero_serie" class="form-label">Número de serie</label>
                <input type="text" class="form-control" id="numero_serie" name="numero_serie" value="{{ old('numero_serie', $equipo->numero_serie) }}" required>
            </div>

            <div class="mb-3">
                <label for="procesador" class="form-label">Procesador</label>
                <input type="text" class="form-control" id="procesador" name="procesador" value="{{ old('procesador', $equipo->procesador) }}" required>
            </div>

            <div class="mb-3">
                <label for="memoria" class="form-label">Memoria</label>
                <input type="text" class="form-control" id="memoria" name="memoria" value="{{ old('memoria', $equipo->memoria) }}" required>
            </div>

            <div class="mb-3">
                <label for="disco_duro_tipo" class="form-label">Tipo de disco</label>
                <input type="text" class="form-control" id="disco_duro_tipo" name="disco_duro_tipo" value="{{ old('disco_duro_tipo', $equipo->disco_duro_tipo) }}" required>
            </div>

            <div class="mb-3">
                <label for="tamaño_disco" class="form-label">Tamaño del disco</label>
                <input type="text" class="form-control" id="tamaño_disco" name="tamaño_disco" value="{{ old('tamaño_disco', $equipo->tamaño_disco) }}" required>
            </div>

            <div class="mb-3">
                <label for="sistema_operativo" class="form-label">Sistema operativo</label>
                <input type="text" class="form-control" id="sistema_operativo" name="sistema_operativo" value="{{ old('sistema_operativo', $equipo->sistema_operativo) }}" required>
            </div>

            <div class="mb-3">
                <label for="id_categoria" class="form-label">Categoría</label>
                <select class="form-select @error('id_categoria') is-invalid @enderror" id="id_categoria" name="id_categoria">
                    <option value="">Seleccione una categoría</option>
                     @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id_categoria }}" {{ old('id_categoria') == $categoria->id_categoria ? 'selected' : '' }}>
                                        {{ $categoria->tipo_categoria }}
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

              


<button type="button" class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#eliminarEquipoModal{{ $equipo->id_equipo }}">
    <i class="fa-sharp fa-solid fa-trash fa-lg"></i>
</button>

<div class="modal fade" id="eliminarEquipoModal{{ $equipo->id_equipo }}" tabindex="-1" aria-labelledby="eliminarEquipoModal{{ $equipo->id_equipo }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title text-center w-100"" id="eliminarEquipoModal{{ $equipo->id_equipo }}" style="color: #ff0000  ;"">Confirmar Eliminación</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro que deseas eliminar el Equipo <br><strong>{{ $equipo->marca }}</strong>?</p>
      </div>

      <div class="modal-footer">
        <form action="{{ route('eliminar_equipo', $equipo->id_equipo) }}" method="POST" style="display:inline-block;">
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
                    <td colspan="10" class="text-center">No se encontraron equipos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
