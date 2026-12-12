$(document).ready(function () {

    let idABorrar = null;
    let idAjuste = null;
    const moneda = new Intl.NumberFormat('es-AR', {style: 'currency', currency: 'ARS'});

    if ($('#tablaPRD').length) rellenarTabla();
    if ($('#tablaPRDBr').length) rellenarPapelera();
    mensajePendiente('mensajePRD');

//------------------------------------------------------------------------------------------------//
    function rellenarTabla() {
        $.ajax({
            url: BASE + 'productos/api',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                let filas = '';
                response.productos.forEach(p => {
                    const bajo = Number(p.stock) <= Number(p.stock_minimo);
                    filas += `<tr>
                        <td class="text-center">${p.id}</td>
                        <td class="text-center">${escapar(p.codigo_barras)}</td>
                        <td class="text-center">${escapar(p.denominacion)}</td>
                        <td class="text-center">${escapar(p.categoria)}</td>
                        <td class="text-center" data-order="${p.precio}">${moneda.format(p.precio)}</td>
                        <td class="text-center" data-order="${p.stock}">
                            <span class="badge ${bajo ? 'bg-danger' : 'bg-success'}">${p.stock}</span>
                        </td>
                        <td class="text-center">${p.stock_minimo}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-success btn-vender-prd"
                                    data-id="${p.id}" data-stock="${p.stock}" data-precio="${p.precio}" data-nombre="${escapar(p.denominacion)}"
                                    title="Registrar venta"><i class="bi bi-cart-check"></i></button>
                            <button type="button" class="btn btn-warning btn-ajustar-prd"
                                    data-id="${p.id}" data-stock="${p.stock}" data-nombre="${escapar(p.denominacion)}"
                                    title="Ajustar stock"><i class="bi bi-arrow-down-up"></i></button>
                            <a class="btn btn-primary" href="${BASE}productos/editar/${p.id}" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-borrar-prd" data-id="${p.id}" title="Borrar">
                                <i class="bi bi-trash2-fill"></i>
                            </button>
                        </td>
                    </tr>`;
                });
                pintarTabla('#tablaPRD', '#bodyTablaPRD', filas, [{
                    text: 'Papelera <i class="bi bi-trash2-fill"></i>',
                    titleAttr: 'Papelera',
                    className: 'btn btn-outline-secondary',
                    action: function () { window.location.href = BASE + 'productos/papelera'; }
                }]);
            },
            error: errorAjax
        });
    }

//------------------------------------------------------------------------------------------------//
    function rellenarPapelera() {
        $.ajax({
            url: BASE + 'productos/api2',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                let filas = '';
                response.productos.forEach(p => {
                    filas += `<tr>
                        <td class="text-center">${p.id}</td>
                        <td class="text-center">${escapar(p.codigo_barras)}</td>
                        <td class="text-center">${escapar(p.denominacion)}</td>
                        <td class="text-center">${escapar(p.categoria)}</td>
                        <td class="text-center">${p.fecha_baja}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-info btn-recuperar-prd" data-id="${p.id}">
                                Recuperar <i class="bi bi-recycle"></i>
                            </button>
                        </td>
                    </tr>`;
                });
                pintarTabla('#tablaPRDBr', '#bodyTablaPRDBr', filas);
            },
            error: errorAjax
        });
    }

//------------------------------------------------------------------------------------------------//
    // Alta
    $('#formularioPRD').on('submit', function (e) {
        e.preventDefault();
        const boton = $(this).find('button[type="submit"]').prop('disabled', true);
        $.ajax({
            url: BASE + 'productos/insertar',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (response) {
                if (response.exito) {
                    sessionStorage.setItem('mensajePRD', response.mensaje + ' (ID ' + response.id + ')');
                    window.location.href = BASE + 'productos';
                } else {
                    mensajes(response.mensaje, response.papelera ? 'warning' : 'error');
                }
            },
            error: errorAjax,
            complete: function () { boton.prop('disabled', false); }
        });
    });

    // Edición (no incluye el stock)
    $('#actualizarPRD').on('submit', function (e) {
        e.preventDefault();
        const boton = $(this).find('button[type="submit"]').prop('disabled', true);
        $.ajax({
            url: BASE + 'productos/actualizar/' + $(this).data('id'),
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (response) {
                if (response.exito) {
                    sessionStorage.setItem('mensajePRD', response.mensaje);
                    window.location.href = BASE + 'productos';
                } else {
                    mensajes(response.mensaje, response.papelera ? 'warning' : 'error');
                }
            },
            error: errorAjax,
            complete: function () { boton.prop('disabled', false); }
        });
    });

//------------------------------------------------------------------------------------------------//
    // Ajuste de stock
    $(document).on('click', '.btn-ajustar-prd', function () {
        idAjuste = $(this).data('id');
        $('#ajusteNombre').text($(this).data('nombre'));
        $('#ajusteActual').text($(this).data('stock'));
        $('#ajusteNuevo').val($(this).data('stock'));
        $('#ajusteMotivo').val('');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAjusteStock')).show();
    });

    $('#modalAjusteStock').on('shown.bs.modal', function () {
        $('#ajusteNuevo').trigger('select');
    });

    $('#formAjusteStock').on('submit', function (e) {
        e.preventDefault();
        const boton = $(this).find('button[type="submit"]').prop('disabled', true);
        $.ajax({
            url: BASE + 'productos/ajustar-stock/' + idAjuste,
            method: 'POST',
            data: {stock_nuevo: $('#ajusteNuevo').val(), motivo: $('#ajusteMotivo').val()},
            dataType: 'json',
            success: function (response) {
                if (response.exito) {
                    bootstrap.Modal.getInstance(document.getElementById('modalAjusteStock')).hide();
                    mensajes(response.mensaje);
                    rellenarTabla();
                } else {
                    mensajes(response.mensaje, 'warning');
                }
            },
            error: errorAjax,
            complete: function () { boton.prop('disabled', false); }
        });
    });

//---------------------------IA---------------------------------------------------------------------//
    // Registrar venta (salida de stock)
    let idVenta = null;
    let precioCent = 0;   // en centavos enteros, para no arrastrar errores de decimales

    function actualizarTotalVenta() {
        const cantidad = parseInt($('#ventaCantidad').val(), 10) || 0;
        $('#ventaTotal').text(moneda.format(precioCent * cantidad / 100));
    }

    $(document).on('click', '.btn-vender-prd', function () {
        idVenta = $(this).data('id');
        precioCent = Math.round(Number($(this).data('precio')) * 100);
        $('#ventaNombre').text($(this).data('nombre'));
        $('#ventaStock').text($(this).data('stock'));
        $('#ventaCantidad').val(1).attr('max', $(this).data('stock'));
        actualizarTotalVenta();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalVentaPRD')).show();
    });

    $('#ventaCantidad').on('input', actualizarTotalVenta);

    $('#modalVentaPRD').on('shown.bs.modal', function () {
        $('#ventaCantidad').trigger('select');
    });

    $('#formVentaPRD').on('submit', function (e) {
        e.preventDefault();
        const boton = $(this).find('button[type="submit"]').prop('disabled', true);   // evita doble envío
        $.ajax({
            url: BASE + 'productos/registrar-venta/' + idVenta,
            method: 'POST',
            data: {cantidad: $('#ventaCantidad').val()},
            dataType: 'json',
            success: function (response) {
                if (response.exito) {
                    bootstrap.Modal.getInstance(document.getElementById('modalVentaPRD')).hide();
                    mensajes(response.mensaje);
                    rellenarTabla();
                } else {
                    mensajes(response.mensaje, 'warning');
                }
            },
            error: errorAjax,
            complete: function () { boton.prop('disabled', false); }
        });
    });

//------------------------------------------------------------------------------------------------//
    // Borrado
    $(document).on('click', '.btn-borrar-prd', function () {
        idABorrar = $(this).data('id');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBorradoPRD')).show();
    });

    $('#btnBorrarPRD').on('click', function () {
        $.ajax({
            url: BASE + 'productos/borrar/' + idABorrar,
            method: 'POST',
            dataType: 'json',
            success: function (response) {
                bootstrap.Modal.getInstance(document.getElementById('modalBorradoPRD')).hide();
                mensajes(response.mensaje, response.exito ? 'success' : 'warning');
                rellenarTabla();
            },
            error: function (xhr) {
                bootstrap.Modal.getInstance(document.getElementById('modalBorradoPRD')).hide();
                errorAjax(xhr);
            }
        });
    });

    // Recuperación
    $(document).on('click', '.btn-recuperar-prd', function () {
        $.ajax({
            url: BASE + 'productos/recuperacion/' + $(this).data('id'),
            method: 'POST',
            dataType: 'json',
            success: function (response) {
                mensajes(response.mensaje, response.exito ? 'success' : 'warning');
                rellenarPapelera();
            },
            error: errorAjax
        });
    });
});