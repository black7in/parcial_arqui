<?php
class CalificacionController {
    private LinkCalificacionModel $linkModel;
    private CalificacionModel     $calificacionModel;
    private UsuarioModel          $usuarioModel;
    private CalificacionView      $calificacionView;

    public function __construct() {
        $this->linkModel         = new LinkCalificacionModel();
        $this->calificacionModel = new CalificacionModel();
        $this->usuarioModel      = new UsuarioModel();
        $this->calificacionView  = new CalificacionView();
    }

    public function generarLink(): void {
        requireAuth();
        $link = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $this->linkModel->generarLink($_SESSION['usuario_id']);
            $link  = (isset($_SERVER['HTTPS']) ? 'https' : 'http')
                     . '://' . $_SERVER['HTTP_HOST']
                     . dirname($_SERVER['SCRIPT_NAME'])
                     . '/index.php?c=calificacion&a=mostrarFormCalificacion&token=' . $token;
        }

        $this->calificacionView->mostrarLinkGenerado($link);
    }

    public function mostrarFormCalificacion(string $token): void {
        if (!$this->linkModel->validarToken($token)) {
            $this->calificacionView->mostrarLinkExpirado();
            return;
        }

        $linkData = $this->linkModel->buscarPorToken($token);
        $aux      = $this->usuarioModel->buscarPorId($linkData['usuario_id']);
        $this->calificacionView->mostrarFormCalificacion($aux);
    }

    public function guardarCalificacion(): void {
        $token      = trim($_POST['token']      ?? '');
        $puntaje    = (int)($_POST['puntaje']   ?? 0);
        $comentario = trim($_POST['comentario'] ?? '');

        if (!$this->linkModel->validarToken($token)) {
            $this->calificacionView->mostrarError('El link ya no es válido.');
            redirect('busqueda', 'mostrarBuscador');
        }

        if (!$this->calificacionModel->validarPuntaje($puntaje)) {
            $this->calificacionView->mostrarError('Puntaje inválido. Debe ser entre 1 y 5.');
            header("Location: ?c=calificacion&a=mostrarFormCalificacion&token={$token}");
            exit;
        }

        $linkData = $this->linkModel->buscarPorToken($token);

        if ($this->calificacionModel->registrar($linkData['id'], $puntaje, $comentario)) {
            $this->linkModel->marcarComoUsado($linkData['id']);
            $this->calificacionView->mostrarMensaje('¡Calificación enviada! Gracias por tu valoración.');
        } else {
            $this->calificacionView->mostrarError('No se pudo registrar la calificación.');
        }
        redirect('busqueda', 'mostrarBuscador');
    }
}
