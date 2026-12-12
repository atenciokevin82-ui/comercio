//---------------IA------------------------------------------------------
$(document).ready(function () {

    if (!$('#formCodigo').length) return;

    const moneda = new Intl.NumberFormat('es-AR', {style: 'currency', currency: 'ARS'});
    let carrito = [];       // [{id, codigo, denominacion, precioCent, stock, cantidad}]
    let enviando = false;   // true mientras viaja la confirmación (evita doble clic)

    const aCent = valor => Math.round(Number(valor) * 100);
    const dinero = cent => moneda.format(cent / 100);
    const foco = () => $('#codigoProducto').val('').trigger('focus');   // listo para el próximo escaneo

    renderCarrito();

//------------------------------------------------------------------------------------------------//
    // Agregar productos: el lector "tipea" el código y manda Enter, igual que si lo escribieras
    $('#formCodigo').on('submit', function (e) {
        e.preventDefault();
        const codigo = $('#codigoProducto').val().trim();
        if (codigo !== '') agregarPorCodigo(codigo);
    });

    function agregarPorCodigo(codigo) {
        // Si ya está en el carrito, sumamos uno sin ir al servidor
        const enCarrito = carrito.find(i => i.codigo.toLowerCase() === codigo.toLowerCase());
        if (enCarrito) {
            sumarUno(enCarrito);
            foco();
            return;
        }
        $.ajax({
            url: BASE + 'ventas/producto/' + encodeURIComponent(codigo),
            method: 'GET',
            dataType: 'json',
            success: function (r) {
                if (!r.exito) {
                    mensajes(r.mensaje, 'warning');
                } else {
                    const p = r.producto;
                    const existente = carrito.find(i => i.id === Number(p.id));   // por si el lector escaneó dos veces seguidas
                    if (existente) {
                        sumarUno(existente);
                    } else if (Number(p.stock) <= 0) {
                        mensajes('"' + p.denominacion + '" no tiene stock', 'warning');
                    } else {
                        carrito.push({
                            id: Number(p.id), codigo: p.codigo_barras, denominacion: p.denominacion,
                            precioCent: aCent(p.precio), stock: Number(p.stock), cantidad: 1
                        });
                        renderCarrito();
                    }
                }
                foco();
            },
            error: function (xhr) { errorAjax(xhr); foco(); }
        });
    }

    function sumarUno(item) {
        if (item.cantidad >= item.stock) {
            mensajes('Stock máximo de "' + item.denominacion + '": ' + item.stock, 'warning');
            return;
        }
        item.cantidad++;
        renderCarrito();
    }

//------------------------------------------------------------------------------------------------//
    // Carrito
    function renderCarrito() {
        let filas = '';
        if (carrito.length === 0) {
            filas = '<tr><td colspan="6" class="text-center text-muted py-4">Escaneá o escribí un código para empezar</td></tr>';
        }
        carrito.forEach(i => {
            filas += `<tr>
                <td>${escapar(i.codigo)}</td>
                <td>${escapar(i.denominacion)}</td>
                <td class="text-end">${dinero(i.precioCent)}</td>
                <td class="text-center">
                    <input type="number" class="form-control form-control-sm text-center cantidad-item"
                           data-id="${i.id}" min="1" max="${i.stock}" step="1" value="${i.cantidad}">
                </td>
                <td class="text-end fw-bold">${dinero(i.precioCent * i.cantidad)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-quitar" data-id="${i.id}" title="Quitar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </td>
            </tr>`;
        });
        $('#bodyCarrito').html(filas);
        recalcular();
    }

    $(document).on('change', '.cantidad-item', function () {
        const item = carrito.find(i => i.id === Number($(this).data('id')));
        if (!item) return;
        let cantidad = parseInt($(this).val(), 10);
        if (!Number.isInteger(cantidad) || cantidad < 1) cantidad = 1;
        if (cantidad > item.stock) {
            mensajes('Stock máximo de "' + item.denominacion + '": ' + item.stock, 'warning');
            cantidad = item.stock;
        }
        item.cantidad = cantidad;
        renderCarrito();
        foco();
    });

    $(document).on('click', '.btn-quitar', function () {
        carrito = carrito.filter(i => i.id !== Number($(this).data('id')));
        renderCarrito();
        foco();
    });

    $('#btnVaciar').on('click', function () {
        if (carrito.length === 0) return;
        carrito = [];
        renderCarrito();
        foco();
    });

//------------------------------------------------------------------------------------------------//
    // Totales (vista previa: el que manda es el cálculo del servidor al confirmar)
    function calcularTotales() {
        const subtotal = carrito.reduce((suma, i) => suma + i.precioCent * i.cantidad, 0);
        let pct = Number($('#descuento').val() || 0);
        const pctValido = Number.isFinite(pct) && pct >= 0 && pct <= 100;
        if (!pctValido) pct = 0;
        const descuento = Math.round(subtotal * pct / 100);
        return {subtotal, descuento, total: subtotal - descuento, pctValido};
    }

    function recalcular() {
        const t = calcularTotales();
        const pagaTexto = $('#pagaCon').val();
        const paga = pagaTexto === '' ? null : aCent(pagaTexto);

        $('#vSubtotal').text(dinero(t.subtotal));
        $('#vDescuento').text('- ' + dinero(t.descuento));
        $('#vTotal').text(dinero(t.total));
        $('#descuento').toggleClass('is-invalid', !t.pctValido);

        let alcanza = false;
        if (paga === null) {
            $('#lblVuelto').text('Vuelto');
            $('#vVuelto').text(dinero(0)).removeClass('text-danger');
        } else if (paga >= t.total) {
            alcanza = true;
            $('#lblVuelto').text('Vuelto');
            $('#vVuelto').text(dinero(paga - t.total)).removeClass('text-danger');
        } else {
            $('#lblVuelto').text('Falta');
            $('#vVuelto').text(dinero(t.total - paga)).addClass('text-danger');
        }
        $('#btnConfirmar').prop('disabled', enviando || carrito.length === 0 || !t.pctValido || !alcanza);
    }

    $('#descuento, #pagaCon').on('input', recalcular);

    $('#btnExacto').on('click', function () {
        $('#pagaCon').val((calcularTotales().total / 100).toFixed(2));
        recalcular();
    });

//------------------------------------------------------------------------------------------------//
    // Confirmar la venta
    $('#btnConfirmar').on('click', function () {
        if (enviando || carrito.length === 0) return;
        enviando = true;
        recalcular();
        $.ajax({
            url: BASE + 'ventas/confirmar',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                items: carrito.map(i => ({id_producto: i.id, cantidad: i.cantidad})),   // solo ids y cantidades
                descuento: $('#descuento').val() || '0',
                paga_con: $('#pagaCon').val()
            }),
            dataType: 'json',
            success: function (r) {
                if (!r.exito) {
                    mensajes(r.mensaje, 'error');
                    return;
                }
                $('#okNumero').text(r.id_venta);
                $('#okTotal').text(moneda.format(Number(r.total)));
                $('#okVuelto').text(moneda.format(Number(r.vuelto)));
                carrito = [];
                $('#descuento').val('0');
                $('#pagaCon').val('');
                renderCarrito();
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalVentaOk')).show();
            },
            error: errorAjax,
            complete: function () {
                enviando = false;
                recalcular();
            }
        });
    });

    $('#modalVentaOk').on('hidden.bs.modal', foco);
});