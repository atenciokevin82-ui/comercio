<?php
$logueado = session()->has('id');                  // hay sesión iniciada
$segmentos = service('request')->getUri()->getSegments();   // arreglo con los segmentos de la URL (vacío en la raíz)
$seg1 = $segmentos[0] ?? '';                                // para marcar la opción activa del menú
$seg2 = $segmentos[1] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($titulo ?? 'Mi Comercio') ?></title>
    <link href="<?= base_url('vendor/css/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">
    <link href="<?= base_url('vendor/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('vendor/archivos_locales/DataTables/datatables.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('vendor/archivos_locales/bootstrap-5.3.9-dist/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('vendor/archivos_locales/bootstrap-icons-1.13.1/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/datatable-buttons.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/toast.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/login.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/barralateral.css') ?>" rel="stylesheet">
</head>
<body id="page-top" class="<?= $logueado ? '' : 'bg-gradient-primary' ?>">

<?php if ($logueado): ?>
<div id="wrapper">

    <!-- Barra lateral -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url() ?>">
            <div class="sidebar-brand-icon"><i class="fas fa-store"></i></div>
            <div class="sidebar-brand-text mx-3">Comercio</div>
        </a>
        <hr class="sidebar-divider my-0">

        <li class="nav-item <?= $seg1 === 'categorias' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('categorias') ?>">
                <i class="fas fa-fw fa-tags"></i><span>Categorías</span>
            </a>
        </li>
        <li class="nav-item <?= $seg1 === 'productos' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('productos') ?>">
                <i class="fas fa-fw fa-box"></i><span>Productos</span>
            </a>
        </li>
        <li class="nav-item <?= $seg1 === 'ventas' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('ventas') ?>">
                <i class="fas fa-fw fa-cash-register"></i><span>Venta</span>
            </a>
        </li>
        <li class="nav-item <?= $seg1 === 'movimientos' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('movimientos') ?>">
                <i class="fas fa-fw fa-exchange-alt"></i><span>Movimientos de stock</span>
            </a>
        </li>
        <li class="nav-item <?= $seg1 === 'usuarios' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('usuarios/nuevo') ?>">
                <i class="fas fa-fw fa-user-plus"></i><span>Nuevo usuario</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Reportes</div>

        <li class="nav-item <?= ($seg1 === 'reportes' && $seg2 === 'stock-bajo') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('reportes/stock-bajo') ?>">
                <i class="fas fa-fw fa-exclamation-triangle"></i><span>Stock bajo</span>
            </a>
        </li>
        
        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Barra superior -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item mr-3">
                        <span class="text-gray-600 small">
                            <i class="fas fa-user-circle"></i> <?= esc(session()->get('denominacion')) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                        </button>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid"> <!-- acá entra el contenido de cada vista -->
<?php endif; ?>