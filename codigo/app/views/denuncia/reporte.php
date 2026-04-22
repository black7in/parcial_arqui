<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <h3 class="fw-bold mb-4">Reportar Usuario</h3>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <!-- Búsqueda de usuario -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Buscar usuario <span class="text-danger">*</span></label>
                    <input type="text" id="buscarUsuario" class="form-control mb-2"
                           placeholder="Escribe el nombre del usuario...">
                    <select id="selectUsuario" class="form-select" size="5" style="display:none;">
                        <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id'] ?>" data-nombre="<?= htmlspecialchars(strtolower($u['nombre'])) ?>">
                                <?= htmlspecialchars($u['nombre']) ?> — <?= htmlspecialchars($u['email']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Formulario de reporte (oculto hasta seleccionar usuario) -->
                <div id="formReporte" style="display:none;">
                    <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Estás reportando a <strong id="nombreSeleccionado" class="ms-1"></strong>.
                        Usa esta función responsablemente.
                    </div>

                    <form method="POST" action="?c=denuncia&a=guardarDenuncia">
                        <input type="hidden" id="denunciadoId" name="denunciado_id" value="">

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
                            <a href="?c=busqueda&a=mostrarBuscador" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
const input  = document.getElementById('buscarUsuario');
const select = document.getElementById('selectUsuario');
const form   = document.getElementById('formReporte');
const hidden = document.getElementById('denunciadoId');
const nombre = document.getElementById('nombreSeleccionado');

input.addEventListener('input', function () {
    const q = this.value.trim().toLowerCase();
    if (q.length === 0) {
        select.style.display = 'none';
        return;
    }
    let hay = false;
    Array.from(select.options).forEach(opt => {
        const match = opt.dataset.nombre.includes(q);
        opt.style.display = match ? '' : 'none';
        if (match) hay = true;
    });
    select.style.display = hay ? 'block' : 'none';
    select.selectedIndex = -1;
    form.style.display = 'none';
});

select.addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    hidden.value = opt.value;
    nombre.textContent = opt.text.split(' — ')[0];
    form.style.display = 'block';
    select.style.display = 'none';
    input.value = opt.text.split(' — ')[0];
});
</script>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
