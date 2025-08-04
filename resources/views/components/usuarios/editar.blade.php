<div class="modal fade text-start" id="editarUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="editarUsuarioLabel{{ $usuario->id_usuario }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title text-center w-100" style="color: #e6ea00  ;" id="editarUsuarioLabel{{ $usuario->id_usuario }}">Editar Usuario</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('actualizar_usuario', $usuario->id_usuario) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="nombre{{ $usuario->id_usuario }}" class="form-label">Nombre</label>
                                        <input type="text" class="form-control" id="nombre{{ $usuario->id_usuario }}" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required />
                                    </div>

                                    <div class="mb-3">
                                        <label for="departamento{{ $usuario->id_usuario }}" class="form-label">Departamento</label>
                                        <input type="text" class="form-control" id="departamento{{ $usuario->id_usuario }}" name="departamento" value="{{ old('departamento', $usuario->departamento) }}" required />
                                    </div>

                                    <div class="mb-3">
                                        <label for="correo{{ $usuario->id_usuario }}" class="form-label">Correo</label>
                                        <input type="email" class="form-control" id="correo{{ $usuario->id_usuario }}" name="correo" value="{{ old('correo', $usuario->correo) }}" required />
                                    </div>

                                    <div class="mb-3">
                                        <label for="contraseña{{ $usuario->id_usuario }}" class="form-label">Contraseña</label>
                                        <input type="password" class="form-control" id="contraseña{{ $usuario->id_usuario }}" name="contraseña" />
                                    </div>

                                    <div class="mb-3">
                                        <label for="contraseña_confirmation{{ $usuario->id_usuario }}" class="form-label">Confirmar Contraseña</label>
                                        <input type="password" class="form-control" id="contraseña_confirmation{{ $usuario->id_usuario }}" name="contraseña_confirmation" />
                                    </div>

                                    <div class="mb-3">
                                        <label for="id_rol{{ $usuario->id_usuario }}" class="form-label">Rol</label>
                                        <select name="id_rol" id="id_rol{{ $usuario->id_usuario }}" class="form-select" required>
                                            @foreach($rolusuario as $roles)
                                                <option value="{{ $roles->id_rol }}" {{ $usuario->id_rol == $roles->id_rol ? 'selected' : '' }}>
                                                    {{ $roles->tipo_rol }}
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