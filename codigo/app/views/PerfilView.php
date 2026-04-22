<?php
class PerfilView {

    public function mostrarPerfil(array $usuario, float $promedio): void {
        $pageTitle = 'Mi Perfil';
        include BASE_PATH . '/app/views/perfil/ver.php';
    }

    public function mostrarFormEditar(array $usuario): void {
        $pageTitle = 'Editar Perfil';
        include BASE_PATH . '/app/views/perfil/editar.php';
    }

    public function mostrarMensaje(string $msg): void {
        setFlash('success', $msg);
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
