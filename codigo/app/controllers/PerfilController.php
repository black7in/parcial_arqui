<?php
class PerfilController {
    private UsuarioModel      $usuarioModel;
    private CalificacionModel $calificacionModel;
    private PerfilView        $perfilView;

    public function __construct() {
        $this->usuarioModel      = new UsuarioModel();
        $this->calificacionModel = new CalificacionModel();
        $this->perfilView        = new PerfilView();
    }

    public function verPerfil(): void {
        requireAuth();
        $usuario  = $this->usuarioModel->buscarPorId($_SESSION['usuario_id']);
        $promedio = $this->calificacionModel->obtenerPromedio($_SESSION['usuario_id']);
        $this->perfilView->mostrarPerfil($usuario, $promedio);
    }

    public function editarPerfil(): void {
        requireAuth();
        $usuario = $this->usuarioModel->buscarPorId($_SESSION['usuario_id']);
        $this->perfilView->mostrarFormEditar($usuario);
    }

    public function actualizarPerfil(): void {
        requireAuth();
        $datos = [
            'id'       => $_SESSION['usuario_id'],
            'nombre'   => trim($_POST['nombre']   ?? ''),
            'email'    => trim($_POST['email']     ?? ''),
            'contacto' => trim($_POST['contacto']  ?? '') ?: null,
        ];

        if (!$this->usuarioModel->validarDatos($datos)) {
            $this->perfilView->mostrarError('Datos inválidos. Revisa nombre y email.');
            redirect('perfil', 'editarPerfil');
        }

        if ($this->usuarioModel->actualizar($datos)) {
            $_SESSION['nombre'] = $datos['nombre'];

            $nuevaPass = trim($_POST['nueva_password'] ?? '');
            if (!empty($nuevaPass)) {
                if (strlen($nuevaPass) < 6) {
                    $this->perfilView->mostrarMensaje('Perfil actualizado, pero la contraseña debe tener al menos 6 caracteres.');
                    redirect('perfil', 'verPerfil');
                }
                $hash = password_hash($nuevaPass, PASSWORD_DEFAULT);
                $this->usuarioModel->actualizarPassword($_SESSION['usuario_id'], $hash);
            }

            $this->perfilView->mostrarMensaje('Perfil actualizado correctamente.');
        } else {
            $this->perfilView->mostrarError('No se pudo actualizar el perfil.');
        }
        redirect('perfil', 'verPerfil');
    }
}
