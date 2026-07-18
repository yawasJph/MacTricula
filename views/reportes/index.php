<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-bar-chart-fill"></i> Reportes y Consultas</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body text-center py-4">
                <h1 class="mb-0"><?= $totalEstudiantes ?></h1>
                <small>Total Estudiantes</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body text-center py-4">
                <h1 class="mb-0"><?= $totalCursos ?></h1>
                <small>Total Cursos</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body text-center py-4">
                <h1 class="mb-0"><?= $totalMatriculas ?></h1>
                <small>Total Matrículas</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-building"></i> Estudiantes por Programa</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr><th>Programa</th><th>Estudiantes</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matriculadosPorPrograma as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                            <td><span class="badge bg-primary"><?= $row['total'] ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($matriculadosPorPrograma)): ?>
                        <tr><td colspan="2" class="text-muted">Sin datos</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-layers"></i> Estudiantes por Ciclo</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr><th>Ciclo</th><th>Estudiantes</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matriculadosPorCiclo as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['ciclo']) ?>° Ciclo</td>
                            <td><span class="badge bg-info"><?= $row['total'] ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($matriculadosPorCiclo)): ?>
                        <tr><td colspan="2" class="text-muted">Sin datos</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Matrículas por Período</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr><th>Período</th><th>Matrículas</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matriculasPorPeriodo as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['periodo_academico']) ?></td>
                            <td><span class="badge bg-secondary"><?= $row['total'] ?></span></td>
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
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Cursos con Más Estudiantes</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr><th>Curso</th><th>Estudiantes</th></tr>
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
