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

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-3">
            <input type="hidden" name="controller" value="matricula">
            <input type="hidden" name="action" value="index">
            <div class="col-md-10">
                <input type="text" class="form-control" name="busqueda" placeholder="Buscar por código de matrícula, estudiante..." value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Buscar</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Código Mat.</th>
                        <th>Estudiante</th>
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
                        <td><?= htmlspecialchars($row['estudiante_nombre']) ?> (<?= htmlspecialchars($row['estudiante_codigo']) ?>)</td>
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
                    <?php if (empty($matriculas)): ?>
                    <tr><td colspan="<?= AuthHelper::isAdmin() ? 7 : 6 ?>" class="text-center text-muted">No hay matrículas registradas</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
