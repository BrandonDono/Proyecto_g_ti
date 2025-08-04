<div class="modal fade" id="eliminarCategoriaModal{{ $categoria->id_categoria }}" tabindex="-1" aria-labelledby="eliminarCategoriaModal{{ $categoria->id_categoria }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title text-center w-100"" id="eliminarCategoriaModal{{ $categoria->id_categoria }}" style="color: #ff0000  ;"">Confirmar Eliminación</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro que deseas eliminar la Catgeoría <br><strong>{{ $categoria->tipo_categoria }}</strong>?</p>
      </div>

      <div class="modal-footer">
        <form action="{{ route('eliminar_categoria', $categoria->id_categoria) }}" method="POST" style="display:inline-block;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>

    </div>
  </div>
</div>