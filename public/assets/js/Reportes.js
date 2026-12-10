$(document).ready(function () {

    if (!$('#tablaSTB').length) return;

    $.ajax({
        url: BASE + 'reportes/api-stock-bajo',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            let filas = '';
            response.productos.forEach(p => {
                const sinStock = Number(p.stock) === 0;
                const estado = sinStock
                    ? '<span class="badge bg-danger">Sin stock</span>'
                    : '<span class="badge bg-warning text-dark">Stock bajo</span>';
                filas += `<tr>
                    <td class="text-center">${escapar(p.codigo_barras)}</td>
                    <td class="text-center">${escapar(p.denominacion)}</td>
                    <td class="text-center">${escapar(p.categoria)}</td>
                    <td class="text-center fw-bold">${p.stock}</td>
                    <td class="text-center">${p.stock_minimo}</td>
                    <td class="text-center">${estado}</td>
                </tr>`;
            });
            // Orden: primero el de menos stock, y a igual stock, por nombre
            pintarTabla('#tablaSTB', '#bodyTablaSTB', filas, [], [[3, 'asc'], [1, 'asc']]);
        },
        error: errorAjax
    });
});