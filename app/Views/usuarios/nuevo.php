<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col text-left"><h2><?= esc($titulo) ?></h2></div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form id="formularioUSR" method="post" autocomplete="off">
                        <div class="mb-3">
                            <label for="denominacion" class="form-label fw-bold">Usuario</label>
                            <input class="form-control" type="text" id="denominacion" name="denominacion"
                                   maxlength="50" required autofocus>
                            <small class="text-muted">Letras sin tildes, números, punto, guion o guion bajo.</small>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input class="form-control" type="email" id="email" name="email" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Contraseña</label>
                            <div class="input-group">
                                <input class="form-control" type="password" id="password" name="password"
                                       autocomplete="new-password" required>
                                <button class="btn btn-outline-secondary" type="button" data-mostrar-contrasena
                                        aria-controls="password" aria-label="Mostrar contraseña"
                                        aria-pressed="false" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Mínimo 8 caracteres y un carácter especial.</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-success" type="submit">Guardar</button>
                            <a href="<?= base_url('ventas') ?>" class="btn btn-outline-danger">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="toats"></div>