<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<h3 class="fw-bold mb-4">Gestión de Denuncias</h3>

<?php
$colores = ['pendiente' => 'warning', 'desestimada' => 'secondary', 'sancionada' => 'danger'];
?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Denunciante</th>
                    <th>Denunciado</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($denuncias)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-check-circle me-1"></i>No hay denuncias.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($denuncias as $d): ?>
                        <tr>
                            <td class="text-muted small"><?= $d['id'] ?></td>
                            <td><?= htmlspecialchars($d['denunciante_nombre']) ?></td>
                            <td><?= htmlspecialchars($d['denunciado_nombre']) ?></td>
                            <td class="small"><?= htmlspecialchars($d['motivo']) ?></td>
                            <td>
                                <span class="badge bg-<?= $colores[$d['estado']] ?? 'secondary' ?>">
                                    <?= $d['estado'] ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= date('d/m/Y', strtotime($d['fecha'])) ?></td>
                            <td class="text-end">
                                <a href="?c=gestion_denuncias&a=verDetalleDenuncia&id=<?= $d['id'] ?>"
                                   class="btn btn-sm btn-dark">
                                    <i class="bi bi-eye me-1"></i>Ver
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
