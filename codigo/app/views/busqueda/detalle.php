<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-3">
            <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Detalle de Oferta</h3>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <span class="badge bg-secondary me-1"><?= htmlspecialchars($oferta['sigla']) ?></span>
                <strong><?= htmlspecialchars($oferta['materia_nombre']) ?></strong>
            </div>
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Descripción</h5>
                <p class="text-muted"><?= nl2br(htmlspecialchars($oferta['descripcion'])) ?></p>
                <hr>
                <div class="row g-3 mt-1">
                    <?php if ($oferta['precioPersonal']): ?>
                        <div class="col-md-4">
                            <div class="card border-0 bg-light text-center p-3">
                                <i class="bi bi-person-circle fs-3 mb-1"></i>
                                <div class="fw-bold">Sesión Individual</div>
                                <div class="fs-5">Bs. <?= number_format($oferta['precioPersonal'], 2) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($oferta['precioGrupal']): ?>
                        <div class="col-md-4">
                            <div class="card border-0 bg-light text-center p-3">
                                <i class="bi bi-people-fill fs-3 mb-1"></i>
                                <div class="fw-bold">Sesión Grupal</div>
                                <div class="fs-5">Bs. <?= number_format($oferta['precioGrupal'], 2) ?>/pers.</div>
                                <?php if ($oferta['maxPersonas']): ?>
                                    <small class="text-muted">Máx. <?= $oferta['maxPersonas'] ?> personas</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Auxiliar</h6>
                <p class="mb-1"><strong><?= htmlspecialchars($aux['nombre']) ?></strong></p>
                <p class="text-muted mb-2"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($aux['email']) ?></p>
                <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] != $oferta['usuario_id']): ?>
                    <a href="?c=denuncia&a=mostrarFormDenuncia&id=<?= $aux['id'] ?>"
                       class="btn btn-outline-danger btn-sm mt-1">
                        <i class="bi bi-flag me-1"></i>Reportar este auxiliar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
