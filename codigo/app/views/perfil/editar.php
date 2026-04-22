<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="d-flex align-items-center mb-3">
            <a href="?c=perfil&a=verPerfil" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Editar Perfil</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="?c=perfil&a=actualizarPerfil">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control"
                               value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($usuario['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">WhatsApp</label>
                        <input type="tel" name="contacto" class="form-control"
                               value="<?= htmlspecialchars($usuario['contacto'] ?? '') ?>"
                               placeholder="Ej: +591 70000000">
                    </div>
                    <hr>
                    <p class="text-muted small mb-2">Dejar en blanco para no cambiar la contraseña</p>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nueva contraseña</label>
                        <input type="password" name="nueva_password" class="form-control"
                               placeholder="Mínimo 6 caracteres">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-check-lg me-1"></i>Guardar cambios
                        </button>
                        <a href="?c=perfil&a=verPerfil" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
