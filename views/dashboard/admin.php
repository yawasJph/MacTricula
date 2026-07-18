<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Estudiantes</h6>
                        <h2 class="mb-0"><?= $totalEstudiantes ?></h2>
                    </div>
                    <i class="bi bi-people-fill fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?controller=estudiante&action=index" class="text-white text-decoration-none small">Ver detalles <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Cursos</h6>
                        <h2 class="mb-0"><?= $totalCursos ?></h2>
                    </div>
                    <i class="bi bi-book-fill fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?controller=curso&action=index" class="text-white text-decoration-none small">Ver detalles <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Matrículas</h6>
                        <h2 class="mb-0"><?= $totalMatriculas ?></h2>
                    </div>
                    <i class="bi bi-pencil-square fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?controller=matricula&action=index" class="text-white text-decoration-none small">Ver detalles <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Matrículas por Período</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Período</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matriculasPorPeriodo as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['periodo_academico']) ?></td>
                                <td><span class="badge bg-primary"><?= $row['total'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($matriculasPorPeriodo)): ?>
                            <tr><td colspan="2" class="text-muted">Sin datos</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Cursos con Más Estudiantes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Estudiantes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cursosMasEstudiantes as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nombre']) ?></td>
                                <td><span class="badge bg-success"><?= $row['total'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($cursosMasEstudiantes)): ?>
                            <tr><td colspan="2" class="text-muted">Sin datos</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
