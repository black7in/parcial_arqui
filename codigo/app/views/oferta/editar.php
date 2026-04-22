<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-3">
            <a href="?c=oferta&a=misOfertas" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Editar Oferta</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="?c=oferta&a=actualizarOferta">
                    <input type="hidden" name="id" value="<?= $oferta['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Materia <span class="text-danger">*</span></label>
                        <select name="materia_id" class="form-select" required>
                            <?php foreach ($materias as $m): ?>
                                <option value="<?= $m['id'] ?>"
                                    <?= $m['id'] == $oferta['materia_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['sigla'] . ' – ' . $m['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
                        <textarea name="descripcion" class="form-control" rows="4" required><?= htmlspecialchars($oferta['descripcion']) ?></textarea>
                    </div>
                    <hr>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Precio Individual (Bs.)</label>
                            <input type="number" name="precioPersonal" class="form-control"
                                   min="0" step="0.50"
                                   value="<?= htmlspecialchars($oferta['precioPersonal'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Precio Grupal/pers (Bs.)</label>
                            <input type="number" name="precioGrupal" class="form-control"
                                   min="0" step="0.50"
                                   value="<?= htmlspecialchars($oferta['precioGrupal'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Máx. personas grupo</label>
                            <input type="number" name="maxPersonas" class="form-control"
                                   min="2"
                                   value="<?= htmlspecialchars($oferta['maxPersonas'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-check-lg me-1"></i>Guardar cambios
                        </button>
                        <a href="?c=oferta&a=misOfertas" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
