<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">

        <!-- Izquierda: imagen (se oculta en celular) -->
        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-end">>
            <img src="<?= base_url('assets/img/login_imagen.webp') ?>" alt="Mostrador de un comercio" class="login-imagen">
        </div>

        <!-- Derecha: login -->
        <div class="col-md-6 d-flex align-items-center justify-content-start p-3">
            <div class="card o-hidden border-0 shadow-lg login-card w-100">
                <div class="card-body p-5">
                    <h1 class="h4 text-gray-900 mb-4 text-center">
                        Gestiona tu Comercio
                    </h1>
                    <form id="formularioIngreso" autocomplete="off">
                        <div class="mb-3">
                            <label for="denominacion" class="form-label">Usuario</label>
                            <input type="text" class="form-control" id="denominacion" name="denominacion" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" required>
                                <button class="btn btn-outline-secondary" type="button" data-mostrar-contrasena
                                        aria-controls="password" aria-label="Mostrar contraseña"
                                        aria-pressed="false" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<div id="toats"></div>