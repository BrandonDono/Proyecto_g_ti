<div class="modal fade" id="eliminarUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="eliminarUsuarioLabel{{ $usuario->id_usuario }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title text-center w-100"" id="eliminarUsuarioLabel{{ $usuario->id_usuario }}" style="color: #ff0000  ;"">Confirmar Eliminación</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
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