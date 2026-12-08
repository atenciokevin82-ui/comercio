<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col text-left">
            <h2><?= esc($titulo) ?></h2>
        </div>
        <div class="col text-right">
            <a class="btn btn-success" href="<?= base_url('categorias') ?>">
                Categorías <i class="bi bi-tags"></i>
            </a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form id="actualizarCAT" method="post" data-id="<?= esc($categoria['id'], 'attr') ?>">
                        <div class="mb-3">
                            <label for="denominacion" class="form-label fw-bold">Denominación</label>
                            <input class="form-control" type="text" id="denominacion" name="denominacion"
                                   maxlength="50" value="<?= esc($categoria['denominacion'], 'attr') ?>" required autofocus>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-success" type="submit">Actualizar</button>
                            <a href="<?= base_url('categorias') ?>" class="btn btn-outline-danger">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="toats"></div>