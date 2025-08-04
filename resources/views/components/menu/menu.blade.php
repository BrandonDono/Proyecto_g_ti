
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