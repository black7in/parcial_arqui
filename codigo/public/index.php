<?php
session_start();

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/app/config/Database.php';
require_once BASE_PATH . '/app/models/UsuarioModel.php';
require_once BASE_PATH . '/app/models/OfertaModel.php';
require_once BASE_PATH . '/app/models/MateriaModel.php';
require_once BASE_PATH . '/app/models/CalificacionModel.php';
require_once BASE_PATH . '/app/models/LinkCalificacionModel.php';
require_once BASE_PATH . '/app/models/DenunciaModel.php';
require_once BASE_PATH . '/app/views/BusquedaView.php';
require_once BASE_PATH . '/app/views/PerfilView.php';
require_once BASE_PATH . '/app/views/OfertaView.php';
require_once BASE_PATH . '/app/views/CalificacionView.php';
require_once BASE_PATH . '/app/views/DenunciaView.php';
require_once BASE_PATH . '/app/views/MateriaView.php';
require_once BASE_PATH . '/app/views/UsuarioAdminView.php';
require_once BASE_PATH . '/app/views/GestionDenunciasView.php';
require_once BASE_PATH . '/app/controllers/AuthController.php';
require_once BASE_PATH . '/app/controllers/PerfilController.php';
require_once BASE_PATH . '/app/controllers/OfertaController.php';
require_once BASE_PATH . '/app/controllers/BusquedaController.php';
require_once BASE_PATH . '/app/controllers/CalificacionController.php';
require_once BASE_PATH . '/app/controllers/DenunciaController.php';
require_once BASE_PATH . '/app/controllers/MateriaController.php';
require_once BASE_PATH . '/app/controllers/UsuarioAdminController.php';
require_once BASE_PATH . '/app/controllers/GestionDenunciasController.php';

// ── Helpers globales ─────────────────────────────────────────────────────────

function requireAuth(): void {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ?c=auth&a=login');
        exit;
    }
}

function requireAdmin(): void {
    requireAuth();
    if (($_SESSION['rol'] ?? '') !== 'administrador') {
        header('Location: ?c=busqueda&a=mostrarBuscador');
        exit;
    }
}

function redirect(string $c, string $a, ?int $id = null): void {
    $url = "?c={$c}&a={$a}";
    if ($id !== null) $url .= "&id={$id}";
    header("Location: {$url}");
    exit;
}

function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

// ── Router ───────────────────────────────────────────────────────────────────

$c = trim($_GET['c'] ?? 'busqueda');
$a = trim($_GET['a'] ?? 'mostrarBuscador');

// Rutas públicas que NO requieren sesión
$rutasPublicas = [
    'auth'        => ['login', 'logout', 'registro', 'guardarRegistro'],
    'calificacion' => ['mostrarFormCalificacion', 'guardarCalificacion'],
];
$esPublica = isset($rutasPublicas[$c]) && in_array($a, $rutasPublicas[$c]);
if (!$esPublica) {
    requireAuth();
}

$controllerMap = [
    'auth'              => 'AuthController',
    'perfil'            => 'PerfilController',
    'oferta'            => 'OfertaController',
    'busqueda'          => 'BusquedaController',
    'calificacion'      => 'CalificacionController',
    'denuncia'          => 'DenunciaController',
    'materia'           => 'MateriaController',
    'usuario_admin'     => 'UsuarioAdminController',
    'gestion_denuncias' => 'GestionDenunciasController',
];

$controllerClass = $controllerMap[$c] ?? null;
if (!$controllerClass || !class_exists($controllerClass)) {
    http_response_code(404);
    echo '<h1>404 – Página no encontrada</h1>';
    exit;
}

$controller = new $controllerClass();
if (!method_exists($controller, $a)) {
    http_response_code(404);
    echo '<h1>404 – Acción no encontrada</h1>';
    exit;
}

// Métodos que reciben ?id=
$methodsWithId = [
    'editarOferta', 'eliminarOferta', 'verDetalleOferta',
    'editarMateria',
    'verDetalleUsuario', 'desactivarUsuario', 'activarUsuario',
    'verDetalleDenuncia', 'desestimar', 'sancionar',
    'mostrarFormDenuncia',
];

$id    = isset($_GET['id'])    ? (int)trim($_GET['id'])    : null;
$token = isset($_GET['token']) ? trim($_GET['token'])       : null;

if (in_array($a, $methodsWithId) && $id !== null) {
    $controller->$a($id);
} elseif ($a === 'mostrarFormCalificacion' && $token !== null) {
    $controller->$a($token);
} else {
    $controller->$a();
}
