<?php include BASE_PATH . '/app/views/layout/header.php'; ?>

<h3 class="fw-bold mb-4">Gestión de Usuarios</h3>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Registro</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($usuarios)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No hay usuarios.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['nombre']) ?></td>
                            <td class="text-muted small"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['rol'] === 'administrador' ? 'bg-dark' : 'bg-secondary' ?>">
                                    <?= $u['rol'] ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($u['estado'] === 'activo'): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?= date('d/m/Y', strtotime($u['fechaRegistro'])) ?></td>
                            <td class="text-end">
                                <a href="?c=usuario_admin&a=verDetalleUsuario&id=<?= $u['id'] ?>"
                                   class="btn btn-sm btn-dark me-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if ($u['estado'] === 'activo'): ?>
                                    <button class="btn btn-sm btn-outline-danger"
                                            onclick="cambiarEstado(<?= $u['id'] ?>, 'desactivar')">
                                        <i class="bi bi-person-x"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-success"
                                            onclick="cambiarEstado(<?= $u['id'] ?>, 'activar')">
                                        <i class="bi bi-person-check"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function cambiarEstado(id, accion) {
    const txt = accion === 'desactivar' ? 'desactivar' : 'activar';
    Swal.fire({
        title: `¿${txt.charAt(0).toUpperCase()+txt.slice(1)} usuario?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#212529',
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Sí, ${txt}`,
        cancelButtonText: 'Cancelar'
    }).then((r) => {
        if (r.isConfirmed) {
            const a = accion === 'desactivar' ? 'desactivarUsuario' : 'activarUsuario';
            window.location.href = `?c=usuario_admin&a=${a}&id=${id}`;
        }
    });
}
</script>

<?php include BASE_PATH . '/app/views/layout/footer.php'; ?>
