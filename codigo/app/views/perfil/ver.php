<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Mi Perfil</h3>
            <a href="?c=perfil&a=editarPerfil" class="btn btn-dark btn-sm">
                <i class="bi bi-pencil me-1"></i>Editar
            </a>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-4 text-muted fw-semibold">Nombre</div>
                    <div class="col-sm-8"><?= htmlspecialchars($usuario['nombre']) ?></div>

                    <div class="col-sm-4 text-muted fw-semibold">Email</div>
                    <div class="col-sm-8"><?= htmlspecialchars($usuario['email']) ?></div>

                    <div class="col-sm-4 text-muted fw-semibold">Rol</div>
                    <div class="col-sm-8">
                        <span class="badge bg-dark"><?= htmlspecialchars($usuario['rol']) ?></span>
                    </div>

                    <div class="col-sm-4 text-muted fw-semibold">Estado</div>
                    <div class="col-sm-8">
                        <?php if ($usuario['estado'] === 'activo'): ?>
                            <span class="badge bg-success">Activo</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Inactivo</span>
                        <?php endif; ?>
                    </div>

                    <div class="col-sm-4 text-muted fw-semibold">WhatsApp</div>
                    <div class="col-sm-8">
                        <?= !empty($usuario['contacto']) ? htmlspecialchars($usuario['contacto']) : '<span class="text-muted">No registrado</span>' ?>
                    </div>

                    <div class="col-sm-4 text-muted fw-semibold">Miembro desde</div>
                    <div class="col-sm-8"><?= date('d/m/Y', strtotime($usuario['fechaRegistro'])) ?></div>

                    <div class="col-sm-4 text-muted fw-semibold">Calificación promedio</div>
                    <div class="col-sm-8">
                        <?php if ($promedio > 0): ?>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?= $i <= $promedio ? '-fill' : '' ?> text-warning"></i>
                            <?php endfor; ?>
                            <span class="ms-1 text-muted">(<?= $promedio ?>)</span>
                        <?php else: ?>
                            <span class="text-muted">Sin calificaciones aún</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="?c=oferta&a=misOfertas" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-journal-text me-1"></i>Ver mis ofertas
            </a>
            <a href="?c=calificacion&a=generarLink" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-link-45deg me-1"></i>Generar link de calificación
            </a>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
