<?php
class AuthController {
    private UsuarioModel $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
    }

    public function login(): void {
        if (isset($_SESSION['usuario_id'])) {
            redirect('busqueda', 'mostrarBuscador');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($email) || empty($password)) {
                $error = 'Ingrese email y contraseña.';
            } else {
                $usuario = $this->usuarioModel->buscarPorEmail($email);
                if ($usuario && password_verify($password, $usuario['password'])) {
                    if ($usuario['estado'] === 'inactivo') {
                        $error = 'Tu cuenta está desactivada. Contacta al administrador.';
                    } else {
                        $_SESSION['usuario_id'] = $usuario['id'];
                        $_SESSION['nombre']     = $usuario['nombre'];
                        $_SESSION['rol']        = $usuario['rol'];
                        setFlash('success', '¡Bienvenido, ' . $usuario['nombre'] . '!');
                        redirect('busqueda', 'mostrarBuscador');
                    }
                } else {
                    $error = 'Email o contraseña incorrectos.';
                }
            }
        }

        include BASE_PATH . '/app/views/auth/login.php';
    }

    public function registro(): void {
        if (isset($_SESSION['usuario_id'])) redirect('busqueda', 'mostrarBuscador');
        $error = '';
        include BASE_PATH . '/app/views/auth/registro.php';
    }

    public function guardarRegistro(): void {
        if (isset($_SESSION['usuario_id'])) redirect('busqueda', 'mostrarBuscador');

        $nombre   = trim($_POST['nombre']            ?? '');
        $email    = trim($_POST['email']             ?? '');
        $password = trim($_POST['password']          ?? '');
        $confirmar = trim($_POST['confirmar_password'] ?? '');
        $error = '';

        if (empty($nombre) || empty($email) || empty($password)) {
            $error = 'Todos los campos son obligatorios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'El email no es válido.';
        } elseif (strlen($password) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } elseif ($password !== $confirmar) {
            $error = 'Las contraseñas no coinciden.';
        } elseif ($this->usuarioModel->buscarPorEmail($email)) {
            $error = 'Ese email ya está registrado.';
        }

        if ($error) {
            include BASE_PATH . '/app/views/auth/registro.php';
            return;
        }

        $datos = [
            'nombre'   => $nombre,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        if ($this->usuarioModel->crear($datos)) {
            setFlash('success', '¡Cuenta creada! Inicia sesión.');
            redirect('auth', 'login');
        } else {
            $error = 'Error al crear la cuenta. Intenta de nuevo.';
            include BASE_PATH . '/app/views/auth/registro.php';
        }
    }

    public function logout(): void {
        session_destroy();
        header('Location: ?c=auth&a=login');
        exit;
    }
}
