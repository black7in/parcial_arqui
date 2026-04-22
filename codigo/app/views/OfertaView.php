<?php
class OfertaView {

    public function mostrarMisOfertas(array $ofertas): void {
        $pageTitle = 'Mis Ofertas';
        include BASE_PATH . '/app/views/oferta/mis_ofertas.php';
    }

    public function mostrarFormNueva(array $materias): void {
        $pageTitle = 'Nueva Oferta';
        include BASE_PATH . '/app/views/oferta/nueva.php';
    }

    public function mostrarFormEditar(array $oferta, array $materias): void {
        $pageTitle = 'Editar Oferta';
        include BASE_PATH . '/app/views/oferta/editar.php';
    }

    public function mostrarMensaje(string $msg): void {
        setFlash('success', $msg);
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
