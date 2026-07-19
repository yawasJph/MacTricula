<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-book-fill"></i> <?= AuthHelper::isDocente() ? 'Mis Cursos' : 'Gestión de Cursos' ?></h2>
    </div>
    <?php if (AuthHelper::isAdmin()): ?>
    <div class="col text-end">
        <a href="index.php?controller=curso&action=registrar" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Curso
        </a>
    </div>
    <?php endif; ?>
</div>

<?php if (isset($_GET['mensaje'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        $mensajes = ['registrado' => 'Curso registrado exitosamente', 'modificado' => 'Curso modificado exitosamente', 'eliminado' => 'Curso eliminado exitosamente'];
        echo $mensajes[$_GET['mensaje']] ?? '';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-2 g-md-3 mb-3">
            <input type="hidden" name="controller" value="curso">
            <input type="hidden" name="action" value="index">
            <div class="col-12 col-md-4">
                <input type="text" class="form-control" name="busqueda" placeholder="Buscar por código o nombre..." value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select" name="programa">
                    <option value="">Programa</option>
                    <?php foreach ($programas as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($_GET['programa'] ?? '') == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select" name="ciclo">
                    <option value="">Ciclo</option>
                    <?php foreach (['I', 'II', 'III', 'IV', 'V', 'VI'] as $r): ?>
                    <option value="<?= $r ?>" <?= ($_GET['ciclo'] ?? '') == $r ? 'selected' : '' ?>><?= $r ?> Ciclo</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="index.php?controller=curso&action=index" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> Limpiar</a>
            </div>
        </form>

        <?php if (empty($cursos)): ?>
        <div class="text-center text-muted py-4">No hay cursos registrados</div>
        <?php else: ?>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <small class="text-muted">Mostrando <?= count($cursos) ?> de <?= $total ?></small>
        </div>

        <!-- TABLA: visible desde md en adelante -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Créd./Hrs</th>
                        <th>Ciclo</th>
                        <th>Programa</th>
                        <th>Docente</th>
                        <th>Vacantes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cursos as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['codigo']) ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= $row['creditos'] ?> / <?= $row['horas_semanales'] ?></td>
                        <td><?= htmlspecialchars($row['ciclo']) ?></td>
                        <td><?= htmlspecialchars($row['programa_nombre']) ?></td>
                        <td><?= htmlspecialchars($row['docente_nombre'] ?? 'Sin asignar') ?></td>
                        <td><span class="badge bg-info"><?= $row['vacantes'] ?></span></td>
                        <td>
                            <?php if (AuthHelper::isAdmin()): ?>
                            <a href="index.php?controller=curso&action=editar&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Editar"><i class="bi bi-pencil"></i></a>
                            <a href="index.php?controller=curso&action=eliminar&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Eliminar curso?')"><i class="bi bi-trash"></i></a>
                            <?php elseif (AuthHelper::isDocente()): ?>
                            <a href="index.php?controller=curso&action=verEstudiantes&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary" title="Ver Estudiantes"><i class="bi bi-people"></i> Estudiantes</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- CARDS: visible solo en móvil (< md) -->
        <div class="d-md-none row g-2">
            <?php foreach ($cursos as $row): ?>
            <div class="col-12 col-sm-6">
                <div class="card border mb-2">
                    <div class="card-body py-2 px-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="text-primary"><?= htmlspecialchars($row['codigo']) ?></strong>
                            <span class="badge bg-info"><?= htmlspecialchars($row['ciclo']) ?> Ciclo</span>
                        </div>
                        <div class="mt-1 fw-semibold"><?= htmlspecialchars($row['nombre']) ?></div>
                        <small class="text-muted d-block"><?= htmlspecialchars($row['programa_nombre']) ?></small>
                        <small class="text-muted d-block">Créd./Hrs: <?= $row['creditos'] ?> / <?= $row['horas_semanales'] ?></small>
                        <small class="text-muted d-block">Docente: <?= htmlspecialchars($row['docente_nombre'] ?? 'Sin asignar') ?></small>
                        <small class="text-muted">Vacantes: <span class="badge bg-info"><?= $row['vacantes'] ?></span></small>
                        <div class="mt-2">
                            <?php if (AuthHelper::isAdmin()): ?>
                            <a href="index.php?controller=curso&action=editar&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <a href="index.php?controller=curso&action=eliminar&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar curso?')"><i class="bi bi-trash"></i></a>
                            <?php elseif (AuthHelper::isDocente()): ?>
                            <a href="index.php?controller=curso&action=verEstudiantes&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-people"></i> Estudiantes</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- PAGINACIÓN -->
        <?php if ($totalPages > 1): ?>
        <?php
        $queryParams = $_GET;
        unset($queryParams['page']);
        $baseUrl = 'index.php?' . http_build_query($queryParams);
        ?>
        <nav class="mt-3">
            <ul class="pagination pagination-sm justify-content-center mb-0 flex-wrap">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $baseUrl ?>&page=<?= $page - 1 ?>">« Anterior</a>
                </li>
                <?php
                $start = max(1, $page - 2);
                $end = min($totalPages, $page + 2);
                if ($start > 1): ?>
                <li class="page-item"><a class="page-link" href="<?= $baseUrl ?>&page=1">1</a></li>
                <?php if ($start > 2): ?>
                <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; endif;
                for ($i = $start; $i <= $end; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $baseUrl ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor;
                if ($end < $totalPages):
                if ($end < $totalPages - 1): ?>
                <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
                <li class="page-item"><a class="page-link" href="<?= $baseUrl ?>&page=<?= $totalPages ?>"><?= $totalPages ?></a></li>
                <?php endif; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $baseUrl ?>&page=<?= $page + 1 ?>">Siguiente »</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
