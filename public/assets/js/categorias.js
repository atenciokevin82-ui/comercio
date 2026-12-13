$(document).ready(function () {

    let idABorrar = null;

    if ($('#tablaCAT').length) rellenarTabla();
    if ($('#tablaCATBr').length) rellenarPapelera();
    mensajePendiente('mensajeCAT');

//------------------------------------------------------------------------------------------------//
    // Listado de categorías activas
    function rellenarTabla() {
        $.ajax({
            url: BASE + 'categorias/api',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                let filas = '';
                response.categorias.forEach(cat => {
////traer datos
                    filas += `<tr>
                        <td class="text-center">${cat.id}</td>
                        <td class="text-center">${escapar(cat.denominacion)}</td>
                        <td class="text-center">${cat.fecha_alta}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-borrar-cat" data-id="${cat.id}">
                                <i class="bi bi-trash2-fill"></i>
                            </button>
                            <a class="btn btn-primary" href="${BASE}categorias/editar/${cat.id}">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                    </tr>`;
                });
                pintarTabla('#tablaCAT', '#bodyTablaCAT', filas, [{
                    text: 'Papelera <i class="bi bi-trash2-fill"></i>',
                    titleAttr: 'Papelera',
                    className: 'btn btn-outline-secondary',
                    action: function () { window.location.href = BASE + 'categorias/papelera'; }
                }]);
            },
            error: errorAjax
        });
    }

//------------------------------------------------------------------------------------------------//
    // Listado de la papelera
    function rellenarPapelera() {
        $.ajax({
            url: BASE + 'categorias/api2',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                let filas = '';
                response.categorias.forEach(cat => {
                    filas += `<tr>
                        <td class="text-center">${cat.id}</td>
                        <td class="text-center">${escapar(cat.denominacion)}</td>
                        <td class="text-center">${cat.fecha_baja}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-info btn-recuperar-cat" data-id="${cat.id}">
                                Recuperar <i class="bi bi-recycle"></i>
                            </button>
                        </td>
                    </tr>`;
                });
                pintarTabla('#tablaCATBr', '#bodyTablaCATBr', filas);
            },
            error: errorAjax
        });
    }

//------------------------------------------------------------------------------------------------//
    // Alta
    $('#formularioCAT').on('submit', function (e) {
        e.preventDefault();
        const boton = $(this).find('button[type="submit"]').prop('disabled', true);   // evita doble envío
        $.ajax({
            url: BASE + 'categorias/insertar',
            method: 'POST',
/////datos
            data: {denominacion: $('#denominacion').val()},
            dataType: 'json',
            success: function (response) {
                if (response.exito) {
                    sessionStorage.setItem('mensajeCAT', response.mensaje + ' (ID ' + response.id + ')');
                    window.location.href = BASE + 'categorias';
                } else {
                    mensajes(response.mensaje, response.papelera ? 'warning' : 'error');
                }
            },
            error: errorAjax,
            complete: function () { boton.prop('disabled', false); }
        });
    });

//------------------------------------------------------------------------------------------------//
    // Edición
    $('#actualizarCAT').on('submit', function (e) {
        e.preventDefault();
        const boton = $(this).find('button[type="submit"]').prop('disabled', true);
        $.ajax({
            url: BASE + 'categorias/actualizar/' + $(this).data('id'),
            method: 'POST',
////datos
            data: {denominacion: $('#denominacion').val()},
            dataType: 'json',
            success: function (response) {
                if (response.exito) {
                    sessionStorage.setItem('mensajeCAT', response.mensaje);
                    window.location.href = BASE + 'categorias';
                } else {
                    mensajes(response.mensaje, response.papelera ? 'warning' : 'error');
                }
            },
            error: errorAjax,
            complete: function () { boton.prop('disabled', false); }
        });
    });

//------------------------------------------------------------------------------------------------//
    // Borrado (con modal de confirmación). Los botones se buscan por CLASE: los ids repetidos
    // por fila (como btnETBorrar en el coloquio) no son HTML válido.
    $(document).on('click', '.btn-borrar-cat', function () {
        idABorrar = $(this).data('id');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBorradoCAT')).show();
    });

    $('#modalBorradoCAT').on('shown.bs.modal', function () {
        $('#btnBorrarCAT').trigger('focus');
    });

    $('#btnBorrarCAT').on('click', function () {
        $.ajax({
            url: BASE + 'categorias/borrar/' + idABorrar,
            method: 'POST',
            dataType: 'json',
            success: function (response) {
                bootstrap.Modal.getInstance(document.getElementById('modalBorradoCAT')).hide();
                mensajes(response.mensaje, response.exito ? 'success' : 'warning');
                rellenarTabla();
            },
            error: function (xhr) {
                bootstrap.Modal.getInstance(document.getElementById('modalBorradoCAT')).hide();
                errorAjax(xhr);
            }
        });
    });

//------------------------------------------------------------------------------------------------//
    // Recuperación desde la papelera
    $(document).on('click', '.btn-recuperar-cat', function () {
        $.ajax({
            url: BASE + 'categorias/recuperacion/' + $(this).data('id'),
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