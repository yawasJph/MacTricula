<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Matrícula Académica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?controller=dashboard&action=index">
                <i class="bi bi-mortarboard-fill"></i> Matrícula Académica
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=dashboard&action=index">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <?php if (AuthHelper::isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=estudiante&action=index">
                            <i class="bi bi-people-fill"></i> Estudiantes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=curso&action=index">
                            <i class="bi bi-book-fill"></i> Cursos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=matricula&action=index">
                            <i class="bi bi-pencil-square"></i> Matrículas
                        </a>
                    </li>
                    <?php elseif (AuthHelper::isDocente()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=curso&action=index">
                            <i class="bi bi-book-fill"></i> Mis Cursos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=estudiante&action=index">
                            <i class="bi bi-people-fill"></i> Estudiantes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=matricula&action=index">
                            <i class="bi bi-pencil-square"></i> Matrículas
                        </a>
                    </li>
                    <?php elseif (AuthHelper::isEstudiante()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=dashboard&action=index">
                            <i class="bi bi-file-text"></i> Mi Matrícula
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=reporte&action=index">
                            <i class="bi bi-bar-chart-fill"></i> Reportes
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted">
                                Rol: <?= ucfirst($_SESSION['rol']) ?>
                            </span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?controller=auth&action=logout"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid px-4">
