$(document).ready(function () {

    if (!$('#tablaMOV').length) return;

    const tipos = {
        alta:   ['Alta',   'bg-info'],
        venta:  ['Venta',  'bg-primary'],
        ajuste: ['Ajuste', 'bg-warning text-dark']
    };

    $.ajax({
        url: BASE + 'movimientos/api',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            let filas = '';
            response.movimientos.forEach(m => {
                const cantidad = Number(m.cantidad);
                const tipo = tipos[m.tipo] || [m.tipo, 'bg-secondary'];
                filas += `<tr>
                    <td class="text-center" data-order="${escapar(m.fecha_iso)}">${m.fecha}</td>
                    <td class="text-center">${escapar(m.usuario)}</td>
                    <td class="text-center">${escapar(m.producto)}</td>
                    <td class="text-center">${escapar(m.codigo_barras)}</td>
                    <td class="text-center"><span class="badge ${tipo[1]}">${tipo[0]}</span></td>
                    <td class="text-center fw-bold ${cantidad > 0 ? 'text-success' : 'text-danger'}" data-order="${cantidad}">
                        ${cantidad > 0 ? '+' : ''}${cantidad}
                    </td>
                    <td class="text-center">${m.stock_anterior}</td>
                    <td class="text-center">${m.stock_nuevo}</td>
                    <td class="text-center">${escapar(m.motivo)}</td>
                    <td class="text-center">${m.id_venta ? '#' + m.id_venta : ''}</td>
                </tr>`;
            });
            pintarTabla('#tablaMOV', '#bodyTablaMOV', filas);
        },
        error: errorAjax
    });
});