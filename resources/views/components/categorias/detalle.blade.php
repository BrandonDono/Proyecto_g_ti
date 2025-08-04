
<div class="modal fade text-start" id="detalleUsuarioModal{{ $categoria->id_categoria }}" tabindex="-1" aria-labelledby="detalleUsuarioLabel{{ $categoria->id_categoria }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" style="color: #0133de;" id="detalleUsuarioLabel{{ $categoria->id_categoria }}">Detalles de Categoría</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p><strong>ID:</strong> {{ $categoria->id_categoria }}</p> 
        <p><strong>Nombre de Categoría:</strong> {{ $categoria->tipo_categoria }}</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>