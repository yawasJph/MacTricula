<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-speedometer2"></i> Panel del Docente</h2>
        <p class="text-muted">Bienvenido, <?= htmlspecialchars($_SESSION['nombres']) ?>. Estos son tus cursos.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body text-center py-4">
                <h1 class="mb-0"><?= count($cursos) ?></h1>
                <small>Cursos Asignados</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body text-center py-4">
                <h1 class="mb-0"><?= $totalEstudiantes ?></h1>
                <small>Estudiantes Matriculados</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-book-fill"></i> Mis Cursos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-success">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Programa</th>
                        <th>Ciclo</th>
                        <th>Horario</th>
                        <th>Estudiantes</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cursos as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['codigo']) ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= htmlspecialchars($row['programa_nombre']) ?></td>
                        <td><?= htmlspecialchars($row['ciclo']) ?></td>
                        <td><small><?= htmlspecialchars($row['horario'] ?? '') ?></small></td>
                        <td><span class="badge bg-info"><?= $row['total_estudiantes'] ?></span></td>
                        <td>
                            <a href="index.php?controller=curso&action=verEstudiantes&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-people"></i> Ver Estudiantes
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($cursos)): ?>
                    <tr><td colspan="7" class="text-center text-muted">No tienes cursos asignados</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
