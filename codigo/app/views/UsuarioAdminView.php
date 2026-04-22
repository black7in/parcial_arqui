<?php
class UsuarioAdminView {

    public function mostrarListado(array $usuarios): void {
        $pageTitle = 'Gestión de Usuarios';
        include BASE_PATH . '/app/views/usuario_admin/listado.php';
    }

    public function mostrarDetalleUsuario(array $usuario): void {
        $pageTitle = 'Detalle de Usuario';
        include BASE_PATH . '/app/views/usuario_admin/detalle.php';
    }

    public function mostrarMensaje(string $msg): void {
        setFlash('success', $msg);
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
