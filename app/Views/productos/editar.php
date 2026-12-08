<div class="container-fluid">
    <div class="row align-items-center mb-3">
        <div class="col text-left">
            <h2><?= esc($titulo) ?></h2>
        </div>
        <div class="col text-right">
            <a class="btn btn-success" href="<?= base_url('productos') ?>">
                Productos <i class="bi bi-box"></i>
            </a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form id="actualizarPRD" method="post" data-id="<?= esc($producto['id'], 'attr') ?>">
                        <?= view('productos/_campos', [
                            'categorias' => $categorias,
                            'producto'   => $producto,
                            'conStock'   => false,
                        ]) ?>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success" type="submit">Actualizar</button>
                            <a href="<?= base_url('productos') ?>" class="btn btn-outline-danger">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="toast"></div>