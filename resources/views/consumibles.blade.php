<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Consumibles</title>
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
        <button type="button" class="btn btn-success mb-3 mt-5" data-bs-toggle="modal" data-bs-target="#crearConsumibleModal">
     <i class="fa-solid fa-computer-mouse fa-lg me-2"></i></i>Añadir Consumibles
</button>
    
<div class="modal fade" id="crearConsumibleModal" tabindex="-1" aria-labelledby="crearConsumibleModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center w-100" style="color: #198754;" id="crearConsumibleModal">
                    Crear Nuevo Usuario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('guardar_consumibles') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="descripcion" class="form-label">Nombre de Categoría</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Crear</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
            </div>
        </form>
        </div>
    </div>
</div>

        <table class="table mt-4 table-hover shadow p-4 text-center" style="border-radius: 10px; overflow: hidden;">
    <thead style="background-color: #3f7fff; color: #ffffff;">
        <tr>
            <th class="text-center">ID</th>
            <th class="text-center">Descripción</th>
            <th class="text-center">Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($consumibles as $consumible)
            <tr>
                <td class="text-center">{{ $consumible->id_consumible }}</td>
                <td class="text-center">{{ $consumible->descripcion }}</td>
                <td class="text-center">
                      <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detalleUsuarioModal{{ $consumible->id_consumible }}">
    <i class="fa-solid fa-eye"></i>
</button>
                    <div class="modal fade text-start" id="detalleUsuarioModal{{ $consumible->id_consumible  }}" tabindex="-1" aria-labelledby="detalleUsuarioLabel{{ $consumible->id_consumible  }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" style="color: #0133de;" id="detalleUsuarioLabel{{ $consumible->id_consumible }}">Detalles del Consumible</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p><strong>ID:</strong> {{ $consumible->id_consumible }}</p> 
        <p><strong>Tipo de Rol:</strong> {{ $consumible->descripcion }}</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>



 <button type="button" class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editarConsumibleModal{{ $consumible->id_consumible }}">
                            <i class="fa-solid fa-pen-to-square fa-lg"></i>
                        </button>
                        

<div class="modal fade text-start" id="editarConsumibleModal{{ $consumible->id_consumible }}" tabindex="-1" aria-labelledby="editarConsumibleModal{{ $consumible->id_consumible  }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title text-center w-100" style="color: #e6ea00  ;" id="editarConsumibleModal{{ $consumible->id_consumible  }}">Editar Categoría</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                               
 <form action="{{ route('actualizar_consumibles', $consumible->id_consumible) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="descripciona" class="form-label">Nombre de Categoría</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" value="{{ $consumible->descripcion }}" required>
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


    <button type="button" class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#eliminarConsumibleModal{{ $consumible->id_consumible }}">
    <i class="fa-sharp fa-solid fa-trash fa-lg"></i>
</button>

<div class="modal fade" id="eliminarConsumibleModal{{ $consumible->id_consumible }}" tabindex="-1" aria-labelledby="eliminarConsumibleModal{{ $consumible->id_consumible }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title text-center w-100"" id="eliminarConsumibleModal{{ $consumible->id_consumible }}" style="color: #ff0000  ;"">Confirmar Eliminación</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro que deseas eliminar el Consumible <br><strong>{{ $consumible->descripcion }}</strong>?</p>
      </div>

      <div class="modal-footer">
        <form action="{{ route('eliminar_consumibles', $consumible->id_consumible) }}" method="POST" style="display:inline-block;">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
