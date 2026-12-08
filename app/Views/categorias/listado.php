<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col text-left"><h2><?= esc($titulo) ?></h2></div>
        <div class="col text-right">
            <a class="btn btn-outline-success" href="<?= base_url('categorias/nuevo') ?>">
                Nueva categoría <i class="bi bi-tags-fill"></i>
            </a>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-md-4">
            <input type="search" id="buscador" class="form-control" placeholder="Buscar categoría...">
        </div>
    </div>
    <div class="row justify-content-center">
        <table class="table-primary table-striped" id="tablaCAT">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Denominación</th>
                    <th class="text-center">Fecha alta</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody id="bodyTablaCAT"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalBorradoCAT" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="tituloBorradoCAT" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="tituloBorradoCAT">Confirmación de borrado</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">¿Seguro que desea borrar esta categoría?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-danger" id="btnBorrarCAT">Borrar</button>
            </div>
        </div>
    </div>
</div>
<div id="toats"></div>