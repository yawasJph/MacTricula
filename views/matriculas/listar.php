<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-pencil-square"></i> <?= AuthHelper::isDocente() ? 'Matrículas de Mis Cursos' : 'Gestión de Matrículas' ?></h2>
    </div>
    <?php if (AuthHelper::isAdmin()): ?>
    <div class="col text-end">
        <a href="index.php?controller=matricula&action=registrar" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Matrícula
        </a>
    </div>
    <?php endif; ?>
</div>

<?php if (isset($_GET['mensaje'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        $mensajes = ['registrado' => 'Matrícula registrada exitosamente', 'modificado' => 'Matrícula modificada exitosamente', 'eliminado' => 'Matrícula eliminada exitosamente'];
        echo $mensajes[$_GET['mensaje']] ?? '';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-2 g-md-3 mb-3">
            <input type="hidden" name="controller" value="matricula">
            <input type="hidden" name="action" value="index">
            <div class="col-12 col-md-3">
                <input type="text" class="form-control" name="busqueda" placeholder="Buscar código, estudiante..." value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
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
                <select class="form-select" name="estado">
                    <option value="">Estado</option>
                    <option value="Matriculado" <?= ($_GET['estado'] ?? '') == 'Matriculado' ? 'selected' : '' ?>>Matriculado</option>
                    <option value="Retirado" <?= ($_GET['estado'] ?? '') == 'Retirado' ? 'selected' : '' ?>>Retirado</option>
                    <option value="Reserva" <?= ($_GET['estado'] ?? '') == 'Reserva' ? 'selected' : '' ?>>Reserva</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
            <div class="col-6 col-md-1">
                <a href="index.php?controller=matricula&action=index" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i></a>
            </div>
        </form>

        <?php if (empty($matriculas)): ?>
        <div class="text-center text-muted py-4">No hay matrículas registradas</div>
        <?php else: ?>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <small class="text-muted">Mostrando <?= count($matriculas) ?> de <?= $total ?></small>
        </div>

        <!-- TABLA: visible desde md en adelante -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Código Mat.</th>
                        <th>Estudiante</th>
                        <th>Ciclo</th>
                        <th>Curso</th>
                        <th>Período</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <?php if (AuthHelper::isAdmin()): ?><th>Acciones</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matriculas as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['codigo_matricula']) ?></td>
                        <td><?= htmlspecialchars($row['estudiante_nombre']) ?><br><small class="text-muted"><?= htmlspecialchars($row['estudiante_codigo']) ?></small></td>
                        <td><?= htmlspecialchars($row['estudiante_ciclo']) ?></td>
                        <td><?= htmlspecialchars($row['curso_nombre']) ?></td>
                        <td><?= htmlspecialchars($row['periodo_academico']) ?></td>
                        <td><?= htmlspecialchars($row['fecha_matricula']) ?></td>
                        <td>
                            <?php
                            $badge = match($row['estado']) {
                                'Matriculado' => 'bg-success',
                                'Retirado' => 'bg-danger',
                                'Reserva' => 'bg-warning text-dark',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?= $badge ?>"><?= htmlspecialchars($row['estado']) ?></span>
                        </td>
                        <?php if (AuthHelper::isAdmin()): ?>
                        <td>
                            <a href="index.php?controller=matricula&action=editar&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Editar"><i class="bi bi-pencil"></i></a>
                            <a href="index.php?controller=matricula&action=eliminar&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Eliminar matrícula?')"><i class="bi bi-trash"></i></a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- CARDS: visible solo en móvil (< md) -->
        <div class="d-md-none row g-2">
            <?php foreach ($matriculas as $row): ?>
            <div class="col-12 col-sm-6">
                <div class="card border mb-2">
                    <div class="card-body py-2 px-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="text-primary"><?= htmlspecialchars($row['codigo_matricula']) ?></strong>
                            <?php
                            $badge = match($row['estado']) {
                                'Matriculado' => 'bg-success',
                                'Retirado' => 'bg-danger',
                                'Reserva' => 'bg-warning text-dark',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?= $badge ?>"><?= htmlspecialchars($row['estado']) ?></span>
                        </div>
                        <div class="mt-1 fw-semibold small"><?= htmlspecialchars($row['estudiante_nombre']) ?></div>
                        <small class="text-muted d-block"><?= htmlspecialchars($row['estudiante_codigo']) ?></small>
                        <small class="text-muted d-block">Curso: <?= htmlspecialchars($row['curso_nombre']) ?></small>
                        <small class="text-muted d-block">Ciclo: <?= htmlspecialchars($row['estudiante_ciclo']) ?> | <?= htmlspecialchars($row['periodo_academico']) ?> | <?= htmlspecialchars($row['fecha_matricula']) ?></small>
                        <?php if (AuthHelper::isAdmin()): ?>
                        <div class="mt-2">
                            <a href="index.php?controller=matricula&action=editar&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <a href="index.php?controller=matricula&action=eliminar&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar matrícula?')"><i class="bi bi-trash"></i></a>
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
