<?php
class DenunciaController {
    private DenunciaModel $denunciaModel;
    private UsuarioModel  $usuarioModel;
    private DenunciaView  $denunciaView;

    public function __construct() {
        $this->denunciaModel = new DenunciaModel();
        $this->usuarioModel  = new UsuarioModel();
        $this->denunciaView  = new DenunciaView();
    }

    public function mostrarFormReporte(): void {
        requireAuth();
        $todos    = $this->usuarioModel->obtenerTodos();
        $usuarios = array_filter($todos, fn($u) =>
            $u['id'] !== $_SESSION['usuario_id'] && $u['estado'] === 'activo'
        );
        include BASE_PATH . '/app/views/denuncia/reporte.php';
    }

    public function mostrarFormDenuncia(int $denunciadoId): void {
        requireAuth();
        if ($denunciadoId === $_SESSION['usuario_id']) {
            $this->denunciaView->mostrarError('No puedes denunciarte a ti mismo.');
            redirect('busqueda', 'mostrarBuscador');
        }
        $denunciado = $this->usuarioModel->buscarPorId($denunciadoId);
        if (!$denunciado) {
            $this->denunciaView->mostrarError('Usuario no encontrado.');
            redirect('busqueda', 'mostrarBuscador');
        }
        $this->denunciaView->mostrarFormDenuncia($denunciado);
    }

    public function guardarDenuncia(): void {
        requireAuth();
        $datos = [
            'denunciante_id' => $_SESSION['usuario_id'],
            'denunciado_id'  => (int)($_POST['denunciado_id'] ?? 0),
            'motivo'         => trim($_POST['motivo']      ?? ''),
            'descripcion'    => trim($_POST['descripcion'] ?? ''),
        ];

        if (!$this->denunciaModel->validarDatos($datos)) {
            $this->denunciaView->mostrarError('Datos inválidos. Completa todos los campos.');
            redirect('denuncia', 'mostrarFormDenuncia', $datos['denunciado_id']);
        }

        if ($this->denunciaModel->registrar($datos)) {
            $this->denunciaView->mostrarMensaje('Denuncia enviada. El administrador la revisará.');
        } else {
            $this->denunciaView->mostrarError('No se pudo enviar la denuncia.');
        }
        redirect('busqueda', 'mostrarBuscador');
    }
}
