<?php $p = $producto ?? []; ?>
<?php if (empty($categorias)): ?>
    <div class="alert alert-warning">
        Todavía no hay categorías. <a href="<?= base_url('categorias/nuevo') ?>">Crea una primero</a>.
    </div>
<?php endif; ?>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="codigo_barras" class="form-label fw-bold">Código de barras</label>
        <input class="form-control" type="text" id="codigo_barras" name="codigo_barras" maxlength="30"
               value="<?= esc($p['codigo_barras'] ?? '', 'attr') ?>" required autofocus>
        <small class="text-muted">Escanea el código o escribelo.</small>
    </div>
    <div class="col-md-6 mb-3">
        <label for="denominacion" class="form-label fw-bold">Denominación</label>
        <input class="form-control" type="text" id="denominacion" name="denominacion" maxlength="100"
               value="<?= esc($p['denominacion'] ?? '', 'attr') ?>" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="id_categoria" class="form-label fw-bold">Categoría</label>
        <select class="form-select" id="id_categoria" name="id_categoria" required>
            <option value="">Elige una categoría</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= esc($c['id'], 'attr') ?>" <?= ($p['id_categoria'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                    <?= esc($c['denominacion']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="precio" class="form-label fw-bold">Precio</label>
        <input class="form-control" type="number" id="precio" name="precio" min="0.01" step="0.01"
               value="<?= esc($p['precio'] ?? '', 'attr') ?>" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="stock_minimo" class="form-label fw-bold">Stock mínimo</label>
        <input class="form-control" type="number" id="stock_minimo" name="stock_minimo" min="0" step="1"
               value="<?= esc($p['stock_minimo'] ?? '0', 'attr') ?>" required>
        <small class="text-muted">Con este stock o menos aparece en el reporte de stock bajo.</small>
    </div>
    <div class="col-md-6 mb-3">
        <?php if ($conStock): ?>
            <label for="stock" class="form-label fw-bold">Stock inicial</label>
            <input class="form-control" type="number" id="stock" name="stock" min="0" step="1" value="0" required>
        <?php else: ?>
            <label class="form-label fw-bold">Stock actual</label>
            <input class="form-control" type="text" value="<?= esc($p['stock'] ?? 0, 'attr') ?>" disabled>
            <small class="text-muted">Se cambia desde "Ajustar stock" en el listado.</small>
        <?php endif; ?>
    </div>
</div>