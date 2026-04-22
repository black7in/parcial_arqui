<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-3">
            <a href="?c=gestion_denuncias&a=listarDenuncias" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0">Detalle de Denuncia #<?= $denuncia['id'] ?></h3>
        </div>

        <?php
        $badgeMap = ['pendiente' => 'warning text-dark', 'desestimada' => 'secondary', 'sancionada' => 'danger'];
        $badge = $badgeMap[$denuncia['estado']] ?? 'secondary';
        ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><?= htmlspecialchars($denuncia['motivo']) ?></span>
                <span class="badge bg-<?= $badge ?>"><?= $denuncia['estado'] ?></span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light p-3">
                            <div class="text-muted small fw-semibold mb-1">Denunciante</div>
                            <div class="fw-bold"><?= htmlspecialchars($denunciante['nombre']) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($denunciante['email']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light p-3">
                            <div class="text-muted small fw-semibold mb-1">Denunciado</div>
                            <div class="fw-bold"><?= htmlspecialchars($denunciado['nombre']) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($denunciado['email']) ?></div>
                            <span class="badge <?= $denunciado['estado'] === 'activo' ? 'bg-success' : 'bg-danger' ?> mt-1">
                                <?= $denunciado['estado'] ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted fw-semibold small mb-1">Descripción</div>
                    <p class="border rounded p-3 bg-light"><?= nl2br(htmlspecialchars($denuncia['descripcion'])) ?></p>
                </div>

                <div class="text-muted small">
                    <i class="bi bi-calendar me-1"></i>Fecha: <?= date('d/m/Y H:i', strtotime($denuncia['fecha'])) ?>
                </div>
            </div>

            <?php if ($denuncia['estado'] === 'pendiente'): ?>
                <div class="card-footer bg-white d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm"
                            onclick="accion(<?= $denuncia['id'] ?>, 'desestimar')">
                        <i class="bi bi-x-circle me-1"></i>Desestimar
                    </button>
                    <button class="btn btn-danger btn-sm"
                            onclick="accion(<?= $denuncia['id'] ?>, 'sancionar')">
                        <i class="bi bi-person-x me-1"></i>Sancionar (desactivar usuario)
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function accion(id, tipo) {
    const cfg = {
        desestimar: { title: '¿Desestimar denuncia?', text: 'Se marcará como desestimada.', btn: 'Desestimar' },
        sancionar:  { title: '¿Sancionar al denunciado?', text: 'Su cuenta será desactivada.', btn: 'Sancionar', danger: true }
    };
    const c = cfg[tipo];
    Swal.fire({
        title: c.title,
        text: c.text,
        icon: tipo === 'sancionar' ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: tipo === 'sancionar' ? '#dc3545' : '#212529',
        cancelButtonColor: '#6c757d',
        confirmButtonText: c.btn,
        cancelButtonText: 'Cancelar'
    }).then((r) => {
        if (r.isConfirmed) {
            window.location.href = `?c=gestion_denuncias&a=${tipo}&id=${id}`;
        }
    });
}
</script>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
