<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Catálogo de Materias</h3>
    <a href="?c=materia&a=nuevaMateria" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>Nueva Materia
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Sigla</th>
                    <th>Nombre</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($materias)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            No hay materias registradas.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($materias as $m): ?>
                        <tr>
                            <td><span class="badge bg-dark"><?= htmlspecialchars($m['sigla']) ?></span></td>
                            <td><?= htmlspecialchars($m['nombre']) ?></td>
                            <td class="text-end">
                                <a href="?c=materia&a=editarMateria&id=<?= $m['id'] ?>"
                                   class="btn btn-sm btn-dark">
                                    <i class="bi bi-pencil"></i> Editar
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
