<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<h3 class="fw-bold mb-4">Buscar Auxiliaturas</h3>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="?c=busqueda&a=buscarOfertas" class="row g-3 align-items-end">
            <input type="hidden" name="c" value="busqueda">
            <input type="hidden" name="a" value="buscarOfertas">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Filtrar por materia</label>
                <select name="materia_id" class="form-select">
                    <option value="">— Todas las materias —</option>
                    <?php foreach ($materias as $m): ?>
                        <option value="<?= $m['id'] ?>"
                            <?= (isset($_GET['materia_id']) && $_GET['materia_id'] == $m['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['sigla'] . ' – ' . $m['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
                <a href="?c=busqueda&a=mostrarBuscador" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<?php if ($buscado): ?>
    <?php if (empty($ofertas)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p>No se encontraron ofertas con esos filtros.</p>
            <a href="?c=busqueda&a=mostrarBuscador" class="btn btn-outline-dark btn-sm">Ver todas</a>
        </div>
    <?php else: ?>
        <p class="text-muted mb-3"><?= count($ofertas) ?> oferta(s) encontrada(s)</p>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($ofertas as $o): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-dark text-white py-2">
                            <span class="badge bg-secondary me-1"><?= htmlspecialchars($o['sigla']) ?></span>
                            <strong><?= htmlspecialchars($o['materia_nombre']) ?></strong>
                        </div>
                        <div class="card-body">
                            <p class="card-text text-muted small">
                                <?= nl2br(htmlspecialchars(substr($o['descripcion'], 0, 120))) ?>
                                <?= strlen($o['descripcion']) > 120 ? '…' : '' ?>
                            </p>
                            <div class="small">
                                <?php if ($o['precioPersonal']): ?>
                                    <span class="badge bg-light text-dark border me-1">
                                        <i class="bi bi-person me-1"></i>Bs. <?= number_format($o['precioPersonal'], 2) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($o['precioGrupal']): ?>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-people me-1"></i>Bs. <?= number_format($o['precioGrupal'], 2) ?>/pers.
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center bg-white">
                            <small class="text-muted">
                                <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($o['aux_nombre']) ?>
                            </small>
                            <a href="?c=busqueda&a=verDetalleOferta&id=<?= $o['id'] ?>" class="btn btn-dark btn-sm">
                                Ver detalle
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-mortarboard fs-1 d-block mb-2"></i>
        <p>Busca auxiliaturas por materia o explora todas.</p>
        <a href="?c=busqueda&a=buscarOfertas" class="btn btn-dark">
            <i class="bi bi-collection me-1"></i>Ver todas las ofertas
        </a>
    </div>
<?php endif; ?>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
