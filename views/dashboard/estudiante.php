<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-file-text"></i> Mi Ficha de Matrícula</h2>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-person-vcard"></i> Datos del Estudiante</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <small class="text-muted d-block">Código</small>
                <strong><?= htmlspecialchars($estudiante['codigo_estudiante']) ?></strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">DNI</small>
                <strong><?= htmlspecialchars($estudiante['dni']) ?></strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">Nombres</small>
                <strong><?= htmlspecialchars($estudiante['nombres']) ?></strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">Apellidos</small>
                <strong><?= htmlspecialchars($estudiante['apellidos']) ?></strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">Programa de Estudios</small>
                <strong><?= htmlspecialchars($estudiante['programa_nombre']) ?></strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">Ciclo</small>
                <strong><?= htmlspecialchars($estudiante['ciclo']) ?>° Ciclo</strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">Turno</small>
                <strong><?= htmlspecialchars($estudiante['turno']) ?></strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">Correo</small>
                <strong><?= htmlspecialchars($estudiante['correo']) ?></strong>
            </div>
            <div class="col-md-3">
                <small class="text-muted d-block">Teléfono</small>
                <strong><?= htmlspecialchars($estudiante['telefono']) ?></strong>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-journal-text"></i> Historial de Matrículas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>Código Mat.</th>
                        <th>Curso</th>
                        <th>Período</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matriculas as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['codigo_matricula']) ?></td>
                        <td><?= htmlspecialchars($row['curso_codigo']) ?> - <?= htmlspecialchars($row['curso_nombre']) ?></td>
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
                        <td><?= htmlspecialchars($row['observaciones'] ?? '') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($matriculas)): ?>
                    <tr><td colspan="6" class="text-center text-muted">No tienes matrículas registradas</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
