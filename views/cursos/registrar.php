<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-plus-circle"></i> Registrar Curso</h2>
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
                    <label class="form-label">Código del Curso *</label>
                    <input type="text" class="form-control" name="codigo" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre del Curso *</label>
                    <input type="text" class="form-control" name="nombre" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Créditos</label>
                    <input type="number" class="form-control" name="creditos" min="0" value="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Horas Semanales</label>
                    <input type="number" class="form-control" name="horas_semanales" min="0" value="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ciclo *</label>
                    <select class="form-select" name="ciclo" required>
                        <option value="">Seleccione...</option>
                        <?php $romanos = ['I', 'II', 'III', 'IV', 'V', 'VI']; ?>
                        <?php foreach ($romanos as $r): ?>
                        <option value="<?= $r ?>"><?= $r ?> Ciclo</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Programa de Estudios *</label>
                    <select class="form-select" name="id_programa" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($programas as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Docente</label>
                    <select class="form-select" name="id_docente">
                        <option value="">Sin asignar</option>
                        <?php foreach ($docentes as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Horario *</label>
                    <input type="text" class="form-control" name="horario" placeholder="Ej: Lun y Mié 8:00-10:00" required>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                <a href="index.php?controller=curso&action=index" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
