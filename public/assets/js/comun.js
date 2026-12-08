// Cartel (toast) de aviso
function mensajes(mensaje, tipo = 'success') {
    const toast = document.getElementById('toats');
    if (!toast) return;
    toast.textContent = mensaje;               // textContent: no interpreta HTML
    toast.classList.remove('success', 'error', 'warning');
    toast.classList.add(tipo, 'show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

// Escapa texto que viene de la base antes de meterlo en un innerHTML
function escapar(texto) {
    return String(texto ?? '').replace(/[&<>"']/g, c => (
        {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]
    ));
}

// Muestra y borra un mensaje que quedó guardado antes de redirigir
function mensajePendiente(clave, tipo = 'success') {
    const guardado = sessionStorage.getItem(clave);
    if (guardado !== null) {
        sessionStorage.removeItem(clave);
        mensajes(guardado, tipo);
    }
}

// Manejo común del error de cualquier $.ajax
function errorAjax(xhr) {
    if (xhr.status === 401) {                   // sesión vencida (lo devuelve AuthFilter)
        window.location.href = BASE + 'registro';
        return;
    }
    const mensaje = xhr.responseJSON && xhr.responseJSON.mensaje
        ? xhr.responseJSON.mensaje
        : 'Error en el servidor';
    mensajes(mensaje, 'error');
}

// Arma (o rearma) una tabla DataTable con el layout y los botones de exportación de siempre
function pintarTabla(selector, bodySelector, filasHtml, botonesExtra = [], orden = [[0, 'desc']]) {
    if ($.fn.DataTable.isDataTable(selector)) {
        $(selector).DataTable().destroy();
    }
    $(bodySelector).html(filasHtml);
    return $(selector).DataTable({
        language: {url: 'https://cdn.datatables.net/plug-ins/2.1.7/i18n/es-ES.json'},
        layout: {
            topStart: null,
            topEnd: null,
            bottomStart: 'info',
            bottomEnd: 'paging',
            bottom1Start: {
                buttons: [
                    {extend: 'excelHtml5', text: 'Excel', titleAttr: 'Formato Excel'},
                    {extend: 'pdfHtml5', text: 'PDF', titleAttr: 'Formato PDF'},
                    {extend: 'copyHtml5', text: 'Copiar', titleAttr: 'Formato texto plano'},
                    {extend: 'csvHtml5', text: 'CSV', titleAttr: 'Formato planilla'},
                    {extend: 'print', text: 'Imprimir <i class="bi bi-printer-fill"></i>', titleAttr: 'Imprimir tabla'},
                    ...botonesExtra
                ]
            }
        },
        order: orden
    });
}

$(document).ready(function () {
    // Buscador: se registra UNA sola vez
    $(document).on('keyup', '#buscador', function () {
        $.fn.dataTable.tables({api: true}).search(this.value).draw();
    });
    mensajePendiente('mensajeLogin');
});