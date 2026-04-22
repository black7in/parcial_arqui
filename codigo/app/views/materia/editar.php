<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="d-flex align-items-center mb-3">
            <a href="?c=materia&a=listarMaterias" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Editar Materia</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="?c=materia&a=actualizarMateria">
                    <input type="hidden" name="id" value="<?= $materia['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sigla <span class="text-danger">*</span></label>
                        <input type="text" name="sigla" class="form-control"
                               value="<?= htmlspecialchars($materia['sigla']) ?>"
                               maxlength="20" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control"
                               value="<?= htmlspecialchars($materia['nombre']) ?>"
                               maxlength="100" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-check-lg me-1"></i>Guardar cambios
                        </button>
                        <a href="?c=materia&a=listarMaterias" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
