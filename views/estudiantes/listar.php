<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-people-fill"></i> <?= AuthHelper::isDocente() ? 'Estudiantes de Mis Cursos' : 'Gestión de Estudiantes' ?></h2>
    </div>
    <?php if (AuthHelper::isAdmin()): ?>
    <div class="col text-end">
        <a href="index.php?controller=estudiante&action=registrar" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Estudiante
        </a>
    </div>
    <?php endif; ?>
</div>

<?php if (isset($_GET['mensaje'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        $mensajes = ['registrado' => 'Estudiante registrado exitosamente', 'modificado' => 'Estudiante modificado exitosamente', 'eliminado' => 'Estudiante eliminado exitosamente'];
        echo $mensajes[$_GET['mensaje']] ?? '';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-2 g-md-3 mb-3">
            <input type="hidden" name="controller" value="estudiante">
            <input type="hidden" name="action" value="index">
            <div class="col-12 col-md-4">
                <input type="text" class="form-control" name="busqueda" placeholder="Buscar por código, DNI, nombres..." value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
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
                <select class="form-select" name="turno">
                    <option value="">Turno</option>
                    <option value="Diurno" <?= ($_GET['turno'] ?? '') == 'Diurno' ? 'selected' : '' ?>>Diurno</option>
                    <option value="Nocturno" <?= ($_GET['turno'] ?? '') == 'Nocturno' ? 'selected' : '' ?>>Nocturno</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="index.php?controller=estudiante&action=index" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> Limpiar</a>
            </div>
        </form>

        <?php if (empty($estudiantes)): ?>
        <div class="text-center text-muted py-4">No hay estudiantes registrados</div>
        <?php else: ?>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <small class="text-muted">Mostrando <?= count($estudiantes) ?> de <?= $total ?></small>
        </div>

        <!-- TABLA: visible desde md en adelante -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Código</th>
                        <th>DNI</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Programa</th>
                        <th>Ciclo</th>
                        <th>Turno</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($estudiantes as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['codigo_estudiante']) ?></td>
                        <td><?= htmlspecialchars($row['dni']) ?></td>
                        <td><?= htmlspecialchars($row['nombres']) ?></td>
                        <td><?= htmlspecialchars($row['apellidos']) ?></td>
                        <td><?= htmlspecialchars($row['programa_nombre']) ?></td>
                        <td><?= htmlspecialchars($row['ciclo']) ?></td>
                        <td>
                            <?php $turnoBadge = $row['turno'] == 'Nocturno' ? 'bg-dark' : 'bg-success'; ?>
                            <span class="badge <?= $turnoBadge ?>"><?= htmlspecialchars($row['turno']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['correo']) ?></td>
                        <td>
                            <?php if (AuthHelper::isAdmin()): ?>
                            <a href="index.php?controller=estudiante&action=editar&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Editar"><i class="bi bi-pencil"></i></a>
                            <a href="index.php?controller=estudiante&action=eliminar&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Eliminar estudiante?')"><i class="bi bi-trash"></i></a>
                            <?php else: ?>
                            <span class="text-muted">Solo lectura</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- CARDS: visible solo en móvil (< md) -->
        <div class="d-md-none row g-2">
            <?php foreach ($estudiantes as $row): ?>
            <div class="col-12 col-sm-6">
                <div class="card border mb-2">
                    <div class="card-body py-2 px-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="text-primary"><?= htmlspecialchars($row['codigo_estudiante']) ?></strong>
                            <span class="badge bg-info"><?= htmlspecialchars($row['ciclo']) ?> Ciclo</span>
                        </div>
                        <div class="mt-1 fw-semibold"><?= htmlspecialchars($row['nombres'] . ' ' . $row['apellidos']) ?></div>
                        <?php $turnoBadge = $row['turno'] == 'Nocturno' ? 'bg-dark' : 'bg-success'; ?>
                        <small class="d-block mt-1"><span class="badge <?= $turnoBadge ?>"><?= htmlspecialchars($row['turno']) ?></span></small>
                        <small class="text-muted d-block">DNI: <?= htmlspecialchars($row['dni']) ?></small>
                        <small class="text-muted d-block"><?= htmlspecialchars($row['programa_nombre']) ?></small>
                        <small class="text-muted"><?= htmlspecialchars($row['correo']) ?></small>
                        <?php if (AuthHelper::isAdmin()): ?>
                        <div class="mt-2">
                            <a href="index.php?controller=estudiante&action=editar&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <a href="index.php?controller=estudiante&action=eliminar&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar estudiante?')"><i class="bi bi-trash"></i></a>
                        </div>
                        <?php endif; ?>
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
