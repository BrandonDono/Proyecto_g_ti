<div class="modal fade text-start" id="editarCategoriaModal{{ $categoria->id_categoria }}" tabindex="-1" aria-labelledby="editarCategoriaModal{{ $categoria->id_categoria }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title text-center w-100" style="color: #e6ea00  ;" id="editarCategoriaModal{{ $categoria->id_categoria }}">Editar Categoría</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('actualizar_categoria', $categoria->id_categoria) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="tipo_categoria" class="form-label">Nombre de Categoría</label>
                <input type="text" class="form-control" id="tipo_categoria" name="tipo_categoria" value="{{ $categoria->tipo_categoria }}" required>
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