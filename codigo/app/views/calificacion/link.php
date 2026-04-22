<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h3 class="fw-bold mb-4">Generar Link de Calificación</h3>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <p class="text-muted">
                    Genera un enlace único para compartir con tus estudiantes.
                    Ellos podrán usarlo para calificarte. El link expira en <strong>7 días</strong>
                    y solo puede usarse <strong>una vez</strong>.
                </p>
                <form method="POST" action="?c=calificacion&a=generarLink">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-plus-circle me-1"></i>Generar nuevo link
                    </button>
                </form>
            </div>
        </div>

        <?php if (!empty($link)): ?>
            <div class="card border-success shadow-sm">
                <div class="card-header bg-success text-white fw-semibold">
                    <i class="bi bi-check-circle me-1"></i>Link generado correctamente
                </div>
                <div class="card-body p-4">
                    <label class="form-label fw-semibold">Tu link de calificación:</label>
                    <div class="input-group mb-3">
                        <input type="text" id="linkInput" class="form-control"
                               value="<?= htmlspecialchars($link) ?>" readonly>
                        <button class="btn btn-dark" type="button" onclick="copiarLink()">
                            <i class="bi bi-clipboard me-1"></i>Copiar
                        </button>
                    </div>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Comparte este link con el estudiante que deseas que te califique.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function copiarLink() {
    const input = document.getElementById('linkInput');
    input.select();
    navigator.clipboard.writeText(input.value).then(() => {
        Swal.fire({
            icon: 'success',
            title: '¡Copiado!',
            text: 'Link copiado al portapapeles.',
            timer: 2000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });
}
</script>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
