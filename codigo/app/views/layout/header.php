<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?? 'UAGRM' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .nav-link.active { font-weight: 600; }
        .card { border: 1px solid #dee2e6; }
        .table thead th { background: #212529; color: #fff; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="?c=busqueda&a=mostrarBuscador">
            UAGRM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="?c=busqueda&a=mostrarBuscador">
                        Buscar Ofertas
                    </a>
                </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?c=oferta&a=misOfertas">
                            Mis Ofertas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?c=calificacion&a=generarLink">
                            Calificaciones
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?c=denuncia&a=mostrarFormReporte">
                            Reportar Usuario
                        </a>
                    </li>
                    <?php if (($_SESSION['rol'] ?? '') === 'administrador'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                Administrar
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li>
                                    <a class="dropdown-item" href="?c=materia&a=listarMaterias">
                                        Materias
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="?c=usuario_admin&a=listarUsuarios">
                                        Usuarios
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="?c=gestion_denuncias&a=listarDenuncias">
                                        Denuncias
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="?c=perfil&a=verPerfil">
                            <?= htmlspecialchars($_SESSION['nombre'] ?? 'Perfil') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?c=auth&a=logout">
                            Salir
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light px-3 ms-2" href="?c=auth&a=login">
                            Iniciar Sesión
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4 flex-grow-1">
