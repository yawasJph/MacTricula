<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-pencil"></i> Editar Matrícula</h2>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Código de Matrícula *</label>
                    <input type="text" class="form-control" name="codigo_matricula" value="<?= htmlspecialchars($data['codigo_matricula']) ?>" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estudiante *</label>
                    <select class="form-select" name="id_estudiante" required>
                        <?php foreach ($estudiantes as $e): ?>
                        <option value="<?= $e['id'] ?>" <?= $data['id_estudiante'] == $e['id'] ? 'selected' : '' ?>><?= htmlspecialchars($e['codigo_estudiante'] . ' - ' . $e['nombres'] . ' ' . $e['apellidos']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Curso *</label>
                    <select class="form-select" name="id_curso" required>
                        <?php foreach ($cursos as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $data['id_curso'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['codigo'] . ' - ' . $c['nombre']) ?> (<?= (int)$c['vacantes'] ?> vac.)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Período Académico *</label>
                    <input type="text" class="form-control" name="periodo_academico" value="<?= htmlspecialchars($data['periodo_academico']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha de Matrícula *</label>
                    <input type="date" class="form-control" name="fecha_matricula" value="<?= htmlspecialchars($data['fecha_matricula']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estado *</label>
                    <select class="form-select" name="estado" required>
                        <option value="Matriculado" <?= $data['estado'] == 'Matriculado' ? 'selected' : '' ?>>Matriculado</option>
                        <option value="Retirado" <?= $data['estado'] == 'Retirado' ? 'selected' : '' ?>>Retirado</option>
                        <option value="Reserva" <?= $data['estado'] == 'Reserva' ? 'selected' : '' ?>>Reserva de Matrícula</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Observaciones</label>
                    <textarea class="form-control" name="observaciones" rows="3"><?= htmlspecialchars($data['observaciones']) ?></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios</button>
                <a href="index.php?controller=matricula&action=index" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
