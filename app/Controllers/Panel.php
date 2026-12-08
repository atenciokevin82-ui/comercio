<?php

namespace App\Controllers; // espacio de nombres de los controladores

class Panel extends BaseController
{
    public function __construct()
    {
        helper('url'); // carga base_url() y url_is() que usan las vistas
    }

    // Pantalla de inicio después del login
    public function inicio()
    {
        if (! session()->get('idUsuario')) {          // [IA] si no hay sesión iniciada
            return redirect()->to(base_url('login')); // lo manda al login
        }

        return view('panel/inicio', [ // renderiza la vista con estos datos
            'titulo'        => 'Inicio',                        // título de la pestaña
            'nombreUsuario' => session()->get('nombreUsuario'), // nombre para el saludo
        ]);
    }
}