<div class="modal fade text-start" id="detalleUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="detalleUsuarioLabel{{ $usuario->id_usuario }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title text-center w-100" style="color: #0133de;" id="detalleUsuarioLabel{{ $usuario->id_usuario }}">Detalles del Usuario</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>ID:</strong> {{ $usuario->id_usuario }}</p>
                                <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
                                <p><strong>Departamento:</strong> {{ $usuario->departamento }}</p>
                                <p><strong>Correo:</strong> {{ $usuario->correo }}</p>
                                <p><strong>Rol:</strong> {{ $usuario->rolusuario->tipo_rol ?? 'Sin rol' }}</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>