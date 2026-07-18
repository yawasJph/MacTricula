<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-people-fill"></i> Estudiantes del Curso</h2>
        <h5 class="text-muted"><?= htmlspecialchars($curso['codigo']) ?> - <?= htmlspecialchars($curso['nombre']) ?></h5>
    </div>
    <div class="col text-end">
        <a href="index.php?controller=curso&action=index" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver a Mis Cursos
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-success">
                    <tr>
                        <th>Código Est.</th>
                        <th>DNI</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Correo</th>
                        <th>Código Mat.</th>
                        <th>Período</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($estudiantes as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['codigo_estudiante']) ?></td>
                        <td><?= htmlspecialchars($row['dni']) ?></td>
                        <td><?= htmlspecialchars($row['nombres']) ?></td>
                        <td><?= htmlspecialchars($row['apellidos']) ?></td>
                        <td><?= htmlspecialchars($row['correo']) ?></td>
                        <td><?= htmlspecialchars($row['codigo_matricula']) ?></td>
                        <td><?= htmlspecialchars($row['periodo_academico']) ?></td>
                        <td>
                            <?php
                            $badge = match($row['estado_matricula']) {
                                'Matriculado' => 'bg-success',
                                'Retirado' => 'bg-danger',
                                'Reserva' => 'bg-warning text-dark',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?= $badge ?>"><?= htmlspecialchars($row['estado_matricula']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($estudiantes)): ?>
                    <tr><td colspan="8" class="text-center text-muted">No hay estudiantes matriculados en este curso</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
