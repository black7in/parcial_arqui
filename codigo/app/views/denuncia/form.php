<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="d-flex align-items-center mb-3">
            <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Reportar Usuario</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Estás reportando a <strong class="ms-1"><?= htmlspecialchars($denunciado['nombre']) ?></strong>.
                    Usa esta función responsablemente.
                </div>

                <form method="POST" action="?c=denuncia&a=guardarDenuncia">
                    <input type="hidden" name="denunciado_id" value="<?= $denunciado['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motivo <span class="text-danger">*</span></label>
                        <select name="motivo" class="form-select" required>
                            <option value="">Selecciona el motivo</option>
                            <option value="Comportamiento inapropiado">Comportamiento inapropiado</option>
                            <option value="Información falsa en la oferta">Información falsa en la oferta</option>
                            <option value="No cumplió el servicio">No cumplió el servicio</option>
                            <option value="Acoso o hostigamiento">Acoso o hostigamiento</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Descripción detallada <span class="text-danger">*</span></label>
                        <textarea name="descripcion" class="form-control" rows="5"
                                  placeholder="Describe detalladamente lo ocurrido..." required></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-flag-fill me-1"></i>Enviar Reporte
                        </button>
                        <a href="javascript:history.back()" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
