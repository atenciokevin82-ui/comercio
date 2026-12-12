<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col text-left"><h2><?= esc($titulo) ?></h2></div>
        <div class="col text-right">
            <a class="btn btn-outline-success" href="<?= base_url('productos/nuevo') ?>">
                Nuevo producto <i class="bi bi-box-seam-fill"></i>
            </a>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-md-4">
            <input type="search" id="buscador" class="form-control" placeholder="Buscar producto o código...">
        </div>
    </div>
    <div class="row justify-content-center">
        <table class="table-primary table-striped" id="tablaPRD">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Código</th>
                    <th class="text-center">Denominación</th>
                    <th class="text-center">Categoría</th>
                    <th class="text-center">Precio</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Stock mín.</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody id="bodyTablaPRD"></tbody>
        </table>
    </div>
</div>

<!-- Modal: ajustar stock -->
<div class="modal fade" id="modalAjusteStock" tabindex="-1" aria-labelledby="tituloAjuste" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="formAjusteStock">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="tituloAjuste">Ajustar stock</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p><strong id="ajusteNombre"></strong><br>Stock actual: <span id="ajusteActual"></span></p>
                <div class="mb-3">
                    <label for="ajusteNuevo" class="form-label">Stock nuevo</label>
                    <input type="number" class="form-control" id="ajusteNuevo" min="0" step="1" required>
                </div>
                <div class="mb-3">
                    <label for="ajusteMotivo" class="form-label">Motivo</label>
                    <input type="text" class="form-control" id="ajusteMotivo" maxlength="150"
                           placeholder="Ej: ingreso de mercadería, rotura, conteo" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar ajuste</button>
            </div>
        </form>
    </div>
</div>
<!-- Modal: registrar venta -->
<div class="modal fade" id="modalVentaPRD" tabindex="-1" aria-labelledby="tituloVentaPRD" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="formVentaPRD">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="tituloVentaPRD">Registrar venta</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p><strong id="ventaNombre"></strong><br>Stock actual: <span id="ventaStock"></span></p>
                <div class="mb-3">
                    <label for="ventaCantidad" class="form-label">Cantidad</label>
                    <input type="number" class="form-control" id="ventaCantidad" min="1" step="1" required>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Total</span><strong id="ventaTotal"></strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Registrar venta</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: borrar -->
<div class="modal fade" id="modalBorradoPRD" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="tituloBorradoPRD" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="tituloBorradoPRD">Confirmación de borrado</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">¿Seguro que desea borrar este producto?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-danger" id="btnBorrarPRD">Borrar</button>
            </div>
        </div>
    </div>
</div>
<div id="toats"></div>