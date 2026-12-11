$(document).ready(function () {

    $('#formularioUSR').on('submit', function (e) {
        e.preventDefault();
        const formulario = this;
        const boton = $(formulario).find('button[type="submit"]').prop('disabled', true);   // evita doble envío
        $.ajax({
            url: BASE + 'usuarios/insertar',
            method: 'POST',
            data: $(formulario).serialize(),
            dataType: 'json',
            success: function (response) {
                if (response.exito) {
                    mensajes(response.mensaje);
                    formulario.reset();                       // queda listo para cargar otro usuario
                    $('#denominacion').trigger('focus');
                } else {
                    mensajes(response.mensaje, 'error');
                }
            },
            error: errorAjax,
            complete: function () { boton.prop('disabled', false); }
        });
    });
});