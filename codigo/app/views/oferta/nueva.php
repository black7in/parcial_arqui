<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-3">
            <a href="?c=oferta&a=misOfertas" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Nueva Oferta de Auxiliatura</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="?c=oferta&a=guardarOferta">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Materia <span class="text-danger">*</span></label>
                        <select name="materia_id" class="form-select" required>
                            <option value="">Selecciona una materia</option>
                            <?php foreach ($materias as $m): ?>
                                <option value="<?= $m['id'] ?>">
                                    <?= htmlspecialchars($m['sigla'] . ' – ' . $m['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
                        <textarea name="descripcion" class="form-control" rows="4"
                                  placeholder="Describe tu metodología, disponibilidad, materiales, etc."
                                  required></textarea>
                    </div>
                    <hr>
                    <p class="text-muted small mb-3">Debes indicar al menos un tipo de precio.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Precio Individual (Bs.)</label>
                            <input type="number" name="precioPersonal" class="form-control"
                                   min="0" step="0.50" placeholder="Ej: 50.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Precio Grupal/pers (Bs.)</label>
                            <input type="number" name="precioGrupal" class="form-control"
                                   min="0" step="0.50" placeholder="Ej: 30.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Máx. personas grupo</label>
                            <input type="number" name="maxPersonas" class="form-control"
                                   min="2" placeholder="Ej: 5">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-send me-1"></i>Publicar Oferta
                        </button>
                        <a href="?c=oferta&a=misOfertas" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
