<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-plus-circle"></i> Registrar Matrícula</h2>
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
                    <input type="text" class="form-control" name="codigo_matricula" value="<?= htmlspecialchars($nuevoCodigo) ?>" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estudiante *</label>
                    <select class="form-select" name="id_estudiante" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($estudiantes as $e): ?>
                        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['codigo_estudiante'] . ' - ' . $e['nombres'] . ' ' . $e['apellidos']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Curso *</label>
                    <select class="form-select" name="id_curso" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($cursos as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (isset($data) && $data['id_curso'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['codigo'] . ' - ' . $c['nombre']) ?> (<?= (int)$c['vacantes'] ?> vac.)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Período Académico *</label>
                    <input type="text" class="form-control" name="periodo_academico" placeholder="Ej: 2024-I" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha de Matrícula *</label>
                    <input type="date" class="form-control" name="fecha_matricula" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estado *</label>
                    <select class="form-select" name="estado" required>
                        <option value="Matriculado">Matriculado</option>
                        <option value="Retirado">Retirado</option>
                        <option value="Reserva">Reserva de Matrícula</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Observaciones</label>
                    <textarea class="form-control" name="observaciones" rows="3"></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                <a href="index.php?controller=matricula&action=index" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
