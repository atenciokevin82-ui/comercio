<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Públicas
$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index'); 
$routes->get('registro', 'Login::index');
$routes->post('login/validacion', 'Login::validacion');
$routes->get('login/salir', 'Login::salir');

// Protegidas por sesión
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Categorías (molde: Etiquetas)
    $routes->get('categorias', 'Categorias::index');
    $routes->get('categorias/nuevo', 'Categorias::nuevo');
    $routes->post('categorias/insertar', 'Categorias::insertar');
    $routes->get('categorias/editar/(:num)', 'Categorias::editar/$1');
    $routes->post('categorias/actualizar/(:num)', 'Categorias::actualizar/$1');
    $routes->post('categorias/borrar/(:num)', 'Categorias::borrar/$1');
    $routes->get('categorias/papelera', 'Categorias::papelera');
    $routes->post('categorias/recuperacion/(:num)', 'Categorias::recuperacion/$1');
    $routes->get('categorias/api', 'Categorias::api_categorias');
    $routes->get('categorias/api2', 'Categorias::api_categorias_borradas');

    // Productos
    $routes->get('productos', 'Productos::index');
    $routes->get('productos/nuevo', 'Productos::nuevo');
    $routes->post('productos/insertar', 'Productos::insertar');
    $routes->get('productos/editar/(:num)', 'Productos::editar/$1');
    $routes->post('productos/actualizar/(:num)', 'Productos::actualizar/$1');
    $routes->post('productos/ajustar-stock/(:num)', 'Productos::ajustarStock/$1');
    $routes->post('productos/borrar/(:num)', 'Productos::borrar/$1');
    $routes->get('productos/papelera', 'Productos::papelera');
    $routes->post('productos/recuperacion/(:num)', 'Productos::recuperacion/$1');
    $routes->get('productos/api', 'Productos::api_productos');
    $routes->get('productos/api2', 'Productos::api_productos_borrados');

    // Venta
    $routes->get('ventas', 'Ventas::index');
    $routes->get('ventas/producto/(:segment)', 'Ventas::buscarProducto/$1');  // por código de barras
    $routes->post('ventas/confirmar', 'Ventas::confirmar');

    // Historial de movimientos de stock (molde: Actividad)
    $routes->get('movimientos', 'Movimientos::index');
    $routes->get('movimientos/api', 'Movimientos::api_movimientos');

    // Reportes
    $routes->get('reportes/ventas-por-dia', 'Reportes::ventasPorDia');
    $routes->get('reportes/api-ventas-por-dia', 'Reportes::api_ventasPorDia');
    $routes->get('reportes/stock-bajo', 'Reportes::stockBajo');
    $routes->get('reportes/api-stock-bajo', 'Reportes::api_stockBajo');
});