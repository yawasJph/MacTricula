<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-plus-circle"></i> Registrar Estudiante</h2>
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
                    <input type="text" class="form-control" name="codigo_estudiante" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">DNI *</label>
                    <input type="text" class="form-control" name="dni" maxlength="8" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sexo *</label>
                    <select class="form-select" name="sexo" required>
                        <option value="">Seleccione...</option>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombres *</label>
                    <input type="text" class="form-control" name="nombres" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Apellidos *</label>
                    <input type="text" class="form-control" name="apellidos" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha de Nacimiento *</label>
                    <input type="date" class="form-control" name="fecha_nacimiento" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" name="correo">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="telefono">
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
                    <label class="form-label">Turno *</label>
                    <select class="form-select" name="turno" required>
                        <option value="">Seleccione...</option>
                        <option value="Diurno">Diurno</option>
                        <option value="Nocturno">Nocturno</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                <a href="index.php?controller=estudiante&action=index" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
