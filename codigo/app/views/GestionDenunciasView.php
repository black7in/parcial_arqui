<?php
class GestionDenunciasView {

    public function mostrarListado(array $denuncias): void {
        $pageTitle = 'Gestión de Denuncias';
        include BASE_PATH . '/app/views/gestion_denuncias/listado.php';
    }

    public function mostrarDetalle(array $denuncia, array $denunciante, array $denunciado): void {
        $pageTitle = 'Detalle de Denuncia';
        include BASE_PATH . '/app/views/gestion_denuncias/detalle.php';
    }

    public function mostrarMensaje(string $msg): void {
        setFlash('success', $msg);
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
