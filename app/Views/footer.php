<?php $logueado = session()->has('id'); ?>
<?php if ($logueado): ?>
            </div> 
        </div> 
    </div> 
</div>

<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="tituloLogout" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloLogout">¿Salir del sistema?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">Tu sesión se cerrará y vas a tener que volver a ingresar.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a class="btn btn-primary" href="<?= base_url('login/salir') ?>">Salir</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="<?= base_url('vendor/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('vendor/js/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('vendor/js/sb-admin-2.min.js') ?>"></script>
<script src="<?= base_url('vendor/archivos_locales/DataTables/datatables.min.js') ?>"></script>
<script src="<?= base_url('vendor/archivos_locales/bootstrap-5.3.9-dist/js/bootstrap.bundle.min.js') ?>"></script>

<script>const BASE = "<?= base_url() ?>";</script>

<?php
// Scripts propios: comun.js siempre primero; los demás se cargan solo si el archivo existe,
$scriptsPropios = ['comun.js', 'contrasenia.js', 'login.js', 'categorias.js',
                   'productos.js', 'ventas.js', 'movimientos.js', 'reportes.js','usuarios.js'];
foreach ($scriptsPropios as $archivo):
    $ruta = FCPATH . 'assets/js/' . $archivo;
    if (is_file($ruta)): ?>
<script src="<?= base_url('assets/js/' . $archivo) ?>?v=<?= filemtime($ruta) ?>"></script>
<?php endif; endforeach; ?>
</body>
</html>