<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col text-left"><h2><?= esc($titulo) ?></h2></div>
        <div class="col text-right">
            <a class="btn btn-outline-primary" href="<?= base_url('productos') ?>">
                Ir a Productos <i class="bi bi-box"></i>
            </a>
        </div>
    </div>
    <p class="text-muted">Productos con stock igual o menor a su stock mínimo.</p>
    <div class="row my-3">
        <div class="col-md-4">
            <div class="input-group">
                <input type="search" id="buscador" class="form-control"
                       placeholder="Buscar por producto o código..." autocomplete="off">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <table class="table-primary table-striped" id="tablaSTB">
            <thead>
                <tr>
                    <th class="text-center">Código</th>
                    <th class="text-center">Producto</th>
                    <th class="text-center">Categoría</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Stock mínimo</th>
                    <th class="text-center">Estado</th>
                </tr>
            </thead>
            <tbody id="bodyTablaSTB"></tbody>
        </table>
    </div>
</div>
<div id="toats"></div>