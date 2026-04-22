<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-3">
            <a href="?c=usuario_admin&a=listarUsuarios" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Detalle de Usuario</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><?= htmlspecialchars($usuario['nombre']) ?></span>
                <?php if ($usuario['estado'] === 'activo'): ?>
                    <span class="badge bg-success">Activo</span>
                <?php else: ?>
                    <span class="badge bg-danger">Inactivo</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-4 text-muted fw-semibold">ID</div>
                    <div class="col-sm-8"><?= $usuario['id'] ?></div>

                    <div class="col-sm-4 text-muted fw-semibold">Email</div>
                    <div class="col-sm-8"><?= htmlspecialchars($usuario['email']) ?></div>

                    <div class="col-sm-4 text-muted fw-semibold">Rol</div>
                    <div class="col-sm-8">
                        <span class="badge bg-dark"><?= htmlspecialchars($usuario['rol']) ?></span>
                    </div>

                    <div class="col-sm-4 text-muted fw-semibold">WhatsApp</div>
                    <div class="col-sm-8">
                        <?= !empty($usuario['contacto']) ? htmlspecialchars($usuario['contacto']) : '<span class="text-muted">No registrado</span>' ?>
                    </div>

                    <div class="col-sm-4 text-muted fw-semibold">Fecha registro</div>
                    <div class="col-sm-8"><?= date('d/m/Y H:i', strtotime($usuario['fechaRegistro'])) ?></div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <?php if ($usuario['estado'] === 'activo'): ?>
                    <button class="btn btn-outline-danger btn-sm"
                            onclick="cambiarEstado(<?= $usuario['id'] ?>, 'desactivar')">
                        <i class="bi bi-person-x me-1"></i>Desactivar
                    </button>
                <?php else: ?>
                    <button class="btn btn-outline-success btn-sm"
                            onclick="cambiarEstado(<?= $usuario['id'] ?>, 'activar')">
                        <i class="bi bi-person-check me-1"></i>Activar
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function cambiarEstado(id, accion) {
    Swal.fire({
        title: accion === 'desactivar' ? '¿Desactivar usuario?' : '¿Activar usuario?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#212529',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Confirmar',
        cancelButtonText: 'Cancelar'
    }).then((r) => {
        if (r.isConfirmed) {
            const a = accion === 'desactivar' ? 'desactivarUsuario' : 'activarUsuario';
            window.location.href = `?c=usuario_admin&a=${a}&id=${id}`;
        }
    });
}
</script>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
