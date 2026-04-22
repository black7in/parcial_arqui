<?php
class DenunciaView {

    public function mostrarFormDenuncia(array $denunciado): void {
        $pageTitle = 'Reportar Usuario';
        include BASE_PATH . '/app/views/denuncia/form.php';
    }

    public function mostrarMensaje(string $msg): void {
        setFlash('success', $msg);
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
