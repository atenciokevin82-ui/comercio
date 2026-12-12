<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col text-left"><h2><?= esc($titulo) ?></h2></div>
    </div>
    <div class="row my-3">
        <div class="col-md-4">
            <div class="input-group">
                <input type="search" id="buscador" class="form-control"
                       placeholder="Buscar por producto, código, usuario..." autocomplete="off">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <table class="table-primary table-striped" id="tablaMOV">
            <thead>
                <tr>
                    <th class="text-center">Fecha</th>
                    <th class="text-center">Usuario</th>
                    <th class="text-center">Producto</th>
                    <th class="text-center">Código</th>
                    <th class="text-center">Tipo</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-center">Stock anterior</th>
                    <th class="text-center">Stock nuevo</th>
                    <th class="text-center">Motivo</th>
                    <th class="text-center">Precio unit.</th>
                </tr>
            </thead>
            <tbody id="bodyTablaMOV"></tbody>
        </table>
    </div>
</div>
<div id="toats"></div>