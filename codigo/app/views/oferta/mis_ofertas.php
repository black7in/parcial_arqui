<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Mis Ofertas</h3>
    <a href="?c=oferta&a=nuevaOferta" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>Nueva Oferta
    </a>
</div>

<?php if (empty($ofertas)): ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        <p>Aún no tienes ofertas publicadas.</p>
        <a href="?c=oferta&a=nuevaOferta" class="btn btn-dark">
            <i class="bi bi-plus-lg me-1"></i>Publicar mi primera oferta
        </a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php foreach ($ofertas as $o): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2">
                        <span>
                            <span class="badge bg-secondary me-1"><?= htmlspecialchars($o['sigla']) ?></span>
                            <?= htmlspecialchars($o['materia_nombre']) ?>
                        </span>
                        <?php if ($o['estado'] === 'activo'): ?>
                            <span class="badge bg-success">Activa</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Inactiva</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-muted small">
                            <?= nl2br(htmlspecialchars(substr($o['descripcion'], 0, 150))) ?>
                            <?= strlen($o['descripcion']) > 150 ? '…' : '' ?>
                        </p>
                        <div class="small">
                            <?php if ($o['precioPersonal']): ?>
                                <span class="badge bg-light text-dark border me-1">
                                    <i class="bi bi-person me-1"></i>Bs. <?= number_format($o['precioPersonal'], 2) ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($o['precioGrupal']): ?>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-people me-1"></i>Bs. <?= number_format($o['precioGrupal'], 2) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex gap-2">
                        <a href="?c=oferta&a=editarOferta&id=<?= $o['id'] ?>" class="btn btn-dark btn-sm">
                            <i class="bi bi-pencil me-1"></i>Editar
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm"
                                onclick="confirmarEliminar(<?= $o['id'] ?>)">
                            <i class="bi bi-trash me-1"></i>Eliminar
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
function confirmarEliminar(id) {
    Swal.fire({
        title: '¿Eliminar oferta?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#212529',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?c=oferta&a=eliminarOferta&id=' + id;
        }
    });
}
</script>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
