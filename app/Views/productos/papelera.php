<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col text-left">
            <h2><?= esc($titulo) ?></h2>
        </div>
        <div class="col text-right">
            <a class="btn btn-success" href="<?= base_url('productos') ?>">
                Productos <i class="bi bi-box"></i>
            </a>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-md-4">
            <input type="search" id="buscador" class="form-control" placeholder="Buscar producto...">
        </div>
    </div>
    <div class="row justify-content-center">
        <table class="table table-primary table-striped" id="tablaPRDBr">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Código</th>
                    <th class="text-center">Denominación</th>
                    <th class="text-center">Categoría</th>
                    <th class="text-center">Fecha de baja</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody id="bodyTablaPRDBr"></tbody>
        </table>
    </div>
</div>
<div id="toast"></div>