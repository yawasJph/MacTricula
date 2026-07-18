<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-pencil"></i> Editar Estudiante</h2>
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
                    <label class="form-label">Código del Estudiante *</label>
                    <input type="text" class="form-control" name="codigo_estudiante" value="<?= htmlspecialchars($data['codigo_estudiante']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">DNI *</label>
                    <input type="text" class="form-control" name="dni" maxlength="8" value="<?= htmlspecialchars($data['dni']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sexo *</label>
                    <select class="form-select" name="sexo" required>
                        <option value="M" <?= $data['sexo'] == 'M' ? 'selected' : '' ?>>Masculino</option>
                        <option value="F" <?= $data['sexo'] == 'F' ? 'selected' : '' ?>>Femenino</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombres *</label>
                    <input type="text" class="form-control" name="nombres" value="<?= htmlspecialchars($data['nombres']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Apellidos *</label>
                    <input type="text" class="form-control" name="apellidos" value="<?= htmlspecialchars($data['apellidos']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha de Nacimiento *</label>
                    <input type="date" class="form-control" name="fecha_nacimiento" value="<?= htmlspecialchars($data['fecha_nacimiento']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" name="correo" value="<?= htmlspecialchars($data['correo']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="telefono" value="<?= htmlspecialchars($data['telefono']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Programa de Estudios *</label>
                    <select class="form-select" name="id_programa" required>
                        <?php foreach ($programas as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $data['id_programa'] == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ciclo *</label>
                    <select class="form-select" name="ciclo" required>
                        <?php $romanos = ['I', 'II', 'III', 'IV', 'V', 'VI']; ?>
                        <?php foreach ($romanos as $r): ?>
                        <option value="<?= $r ?>" <?= $data['ciclo'] == $r ? 'selected' : '' ?>><?= $r ?> Ciclo</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Turno *</label>
                    <select class="form-select" name="turno" required>
                        <option value="Diurno" <?= $data['turno'] == 'Diurno' ? 'selected' : '' ?>>Diurno</option>
                        <option value="Nocturno" <?= $data['turno'] == 'Nocturno' ? 'selected' : '' ?>>Nocturno</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios</button>
                <a href="index.php?controller=estudiante&action=index" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
