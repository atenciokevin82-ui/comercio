<div class="container-fluid">
    <div class="row align-items-center mb-3">
        <div class="col text-left"><h2><?= esc($titulo) ?></h2></div>
    </div>

    <div class="row">
        <!-- Izquierda: código y carrito -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <form id="formCodigo" autocomplete="off">
                        <label for="codigoProducto" class="form-label fw-bold">Código del producto</label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" id="codigoProducto" maxlength="30"
                                   placeholder="Escaneá o escribí el código y presioná Enter" autofocus>
                            <button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg"></i> Agregar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th class="text-end">Precio</th>
                                    <th class="text-center" style="width: 140px;">Cantidad</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="bodyCarrito"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Derecha: totales y cobro -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span><strong id="vSubtotal">$ 0,00</strong>
                    </div>
                    <div class="mb-2">
                        <label for="descuento" class="form-label mb-1">Descuento (%)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="descuento" min="0" max="100" step="0.01" value="0">
                            <span class="input-group-text">%</span>
                        </div>
                        <div class="text-end text-muted small" id="vDescuento">- $ 0,00</div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="h5 mb-0">TOTAL</span><span class="h4 mb-0 text-primary" id="vTotal">$ 0,00</span>
                    </div>
                    <div class="mb-2">
                        <label for="pagaCon" class="form-label mb-1">Paga con</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="pagaCon" min="0" step="0.01">
                            <button type="button" class="btn btn-outline-secondary" id="btnExacto">Exacto</button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span id="lblVuelto">Vuelto</span><strong id="vVuelto">$ 0,00</strong>
                    </div>
                    <button type="button" class="btn btn-success btn-lg w-100" id="btnConfirmar" disabled>
                        <i class="bi bi-check-circle"></i> Confirmar venta
                    </button>
                    <button type="button" class="btn btn-outline-danger w-100 mt-2" id="btnVaciar">
                        Vaciar carrito
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resultado de la venta -->
<div class="modal fade" id="modalVentaOk" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="tituloVentaOk" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="tituloVentaOk">Venta registrada</h1>
            </div>
            <div class="modal-body text-center">
                <p class="mb-1">Venta N.° <strong id="okNumero"></strong></p>
                <p class="mb-1">Total: <strong id="okTotal"></strong></p>
                <p class="h4 mb-0">Vuelto: <strong class="text-success" id="okVuelto"></strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Nueva venta</button>
            </div>
        </div>
    </div>
</div>
<div id="toats"></div>