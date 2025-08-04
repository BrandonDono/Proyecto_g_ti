<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Administrador</title>
    <script src="https://kit.fontawesome.com/106dbebdec.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow p-4" style="border-radius: 20px;">
                    <form method="POST" action="{{ route('validacion_usuario') }}">
                        @csrf
                        <h2 class="text-danger fw-bold text-center mb-4 mt-3">Iniciar Sesión</h2>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
                        @endif

                        <div class="mb-4 mt-5 text-center text-strong">
                            <label class="form-label fw-bold" for="correo">Usuario</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user fa-lg"></i></span>
                                <input type="email" class="form-control" name="correo" id="correo" placeholder="Ingrese su correo" required />
                            </div>
                        </div>

                        <div class="mb-4 mt-5 text-center text-strong">
                            <label class="form-label fw-bold" for="contraseña">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-key fa-lg"></i></span>
                                <input type="password" class="form-control" name="contraseña" id="contraseña" placeholder="Ingrese su contraseña" required />
                            </div>
                        </div>

                        <div class="mb-2 mt-5">
                            <button type="submit" class="btn btn-outline-success w-100">
                                Ingresar <i class="fa-solid fa-right-to-bracket"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
