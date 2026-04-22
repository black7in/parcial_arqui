<?php
class CalificacionView {

    public function mostrarLinkGenerado(?string $link): void {
        $pageTitle = 'Generar Link de Calificación';
        include BASE_PATH . '/app/views/calificacion/link.php';
    }

    public function mostrarFormCalificacion(array $aux): void {
        $expirado  = false;
        $pageTitle = 'Calificar Auxiliar';
        include BASE_PATH . '/app/views/calificacion/form.php';
    }

    public function mostrarLinkExpirado(): void {
        $expirado  = true;
        $aux       = [];
        $pageTitle = 'Link Inválido';
        include BASE_PATH . '/app/views/calificacion/form.php';
    }

    public function mostrarLinkUsado(): void {
        $this->mostrarLinkExpirado();
    }

    public function mostrarMensaje(string $msg): void {
        setFlash('success', $msg);
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
