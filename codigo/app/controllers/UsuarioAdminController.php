<?php
class UsuarioAdminController {
    private UsuarioModel      $usuarioModel;
    private UsuarioAdminView  $usuarioAdminView;

    public function __construct() {
        $this->usuarioModel     = new UsuarioModel();
        $this->usuarioAdminView = new UsuarioAdminView();
    }

    public function listarUsuarios(): void {
        requireAdmin();
        $usuarios = $this->usuarioModel->obtenerTodos();
        $this->usuarioAdminView->mostrarListado($usuarios);
    }

    public function verDetalleUsuario(int $id): void {
        requireAdmin();
        $usuario = $this->usuarioModel->buscarPorId($id);
        if (!$usuario) {
            $this->usuarioAdminView->mostrarError('Usuario no encontrado.');
            redirect('usuario_admin', 'listarUsuarios');
        }
        $this->usuarioAdminView->mostrarDetalleUsuario($usuario);
    }

    public function desactivarUsuario(int $id): void {
        requireAdmin();
        if ($this->usuarioModel->cambiarEstado($id, 'inactivo')) {
            $this->usuarioAdminView->mostrarMensaje('Usuario desactivado.');
        } else {
            $this->usuarioAdminView->mostrarError('No se pudo desactivar el usuario.');
        }
        redirect('usuario_admin', 'listarUsuarios');
    }

    public function activarUsuario(int $id): void {
        requireAdmin();
        if ($this->usuarioModel->cambiarEstado($id, 'activo')) {
            $this->usuarioAdminView->mostrarMensaje('Usuario activado.');
        } else {
            $this->usuarioAdminView->mostrarError('No se pudo activar el usuario.');
        }
        redirect('usuario_admin', 'listarUsuarios');
    }
}
