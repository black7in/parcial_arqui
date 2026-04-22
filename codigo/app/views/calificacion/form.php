<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">

        <?php if ($expirado ?? false): ?>
            <div class="text-center py-5">
                <i class="bi bi-clock-history fs-1 text-muted d-block mb-3"></i>
                <h4 class="fw-bold">Link inválido o expirado</h4>
                <p class="text-muted">Este enlace ya fue usado o ha expirado (7 días).</p>
                <a href="?c=busqueda&a=mostrarBuscador" class="btn btn-dark">Ir al inicio</a>
            </div>
        <?php else: ?>
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0">Calificar Auxiliar</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted mb-4">
                        Estás calificando a <strong><?= htmlspecialchars($aux['nombre']) ?></strong>.
                        Tu valoración es anónima.
                    </p>
                    <form method="POST" action="?c=calificacion&a=guardarCalificacion">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Puntaje <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="puntaje" id="p<?= $i ?>" value="<?= $i ?>" required>
                                        <label class="form-check-label" for="p<?= $i ?>">
                                            <?= str_repeat('★', $i) ?>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Comentario (opcional)</label>
                            <textarea name="comentario" class="form-control" rows="4"
                                      placeholder="Describe tu experiencia con este auxiliar..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-send me-1"></i>Enviar Calificación
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
