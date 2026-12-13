$(document).ready(function(){

//------------------------------------------------------------------------------------------------//
    //funcion para poder ingresar en la pagina de logueo
    $('#formularioIngreso').on('submit',function(e){
        e.preventDefault();//accionamos un evento por defecto el cual detiene las acciones del formulario
        const dato = {
            denominacion : $('#denominacion').val(),
            password : $('#password').val(),
        }
       $.ajax({
            url: BASE + 'login/validacion',   // ruta del controlador que valida el login
            method: 'POST',
            data: dato,
            dataType: 'json',                 // esperamos una respuesta en formato JSON

            // Se ejecuta cuando el servidor responde
            success: function(response) {
                if (response.exito){
                    // Guardamos el mensaje para mostrarlo en la página siguiente
                    sessionStorage.setItem('mensajeLogin', response.mensaje);
                    // Login correcto: ahora sí limpiamos el formulario
                    $('#formularioIngreso')[0].reset();
                    // Redirigimos a la página que indica el servidor
                    window.location.href = (response.redirigir);
                }else{
                    mensajes('Error: ' + response.mensaje, 'error');
                }
            },

            // Se ejecuta solo si falla la comunicación con el servidor
            error: function(){
                mensajes('Error en el servidor','error'); 
            }
        });
    });

//------------------------------------------------------------------------------------------------//
    function mensajes2(mensaje, tipo = 'success'){
        const toast = document.getElementById('toats');
        toast.innerHTML = `${mensaje}`;
        // limpiamos clases de tipo anteriores
        toast.classList.remove('success', 'error', 'warning');
        // agregamos la clase según el tipo
        toast.classList.add(tipo);
        toast.classList.add('show');
        setTimeout(() => {
          toast.classList.remove('show');
        }, 2000);}

//------------------------------------------------------------------------------------------------//
    function mensajes(mensaje, tipo = 'success'){
        const toast = document.getElementById('toats');
        toast.innerHTML = `${mensaje}`;
        // limpiamos clases de tipo anteriores
        toast.classList.remove('success', 'error', 'warning');
        // agregamos la clase según el tipo
        toast.classList.add(tipo);
        toast.classList.add('show');
        setTimeout(() => {
          toast.classList.remove('show');
        }, 3000);}
});