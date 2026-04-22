<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="d-flex align-items-center mb-3">
            <a href="?c=materia&a=listarMaterias" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Nueva Materia</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="?c=materia&a=guardarMateria">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sigla <span class="text-danger">*</span></label>
                        <input type="text" name="sigla" class="form-control"
                               placeholder="Ej: INF-101" maxlength="20" required>
                        <div class="form-text">La sigla se guardará en mayúsculas.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control"
                               placeholder="Ej: Programación I" maxlength="100" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-check-lg me-1"></i>Guardar
                        </button>
                        <a href="?c=materia&a=listarMaterias" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
