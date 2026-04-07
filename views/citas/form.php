<?php
$esEdicion = isset($cita) && $cita !== null;
$titulo    = $esEdicion ? 'Editar Cita' : 'Nueva Cita';
$action    = $esEdicion ? 'cita_editar&id=' . $cita['id'] : 'cita_crear';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> - ERP Clínica</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div id="dashboardScreen" class="screen active">
    <div class="dashboard-header">
        <div class="header-logo">
            <div class="header-titles"><h1>ERP Clínica Salud</h1></div>
        </div>
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_nombre'], 0, 1)); ?></div>
            <span><?php echo htmlspecialchars($_SESSION['user_nombre']); ?></span>
            <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="dashboard-main">
        <div class="container">
            <div class="page-title">
                <h1><?php echo $titulo; ?></h1>
                <a href="index.php?action=citas" class="btn btn-sm">← Volver</a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger" style="display:block;margin-bottom:20px;"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="POST" action="index.php?action=<?php echo $action; ?>">

                    <div class="form-group">
                        <label for="paciente_id">Paciente *</label>
                        <select class="form-control" id="paciente_id" name="paciente_id" required>
                            <option value="">Seleccione un paciente...</option>
                            <?php foreach ($pacientes as $p): ?>
                            <option value="<?php echo $p['id']; ?>"
                                <?php echo ($esEdicion && $cita['paciente_id'] == $p['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['nombre_completo']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="medico_id">Médico *</label>
                        <select class="form-control" id="medico_id" name="medico_id" required>
                            <option value="">Seleccione un médico...</option>
                            <?php foreach ($medicos as $m): ?>
                            <option value="<?php echo $m['id']; ?>"
                                <?php echo ($esEdicion && $cita['medico_id'] == $m['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['nombre']); ?> — <?php echo htmlspecialchars($m['especialidad']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fecha_cita">Fecha *</label>
                        <input type="date" class="form-control" id="fecha_cita" name="fecha_cita"
                               value="<?php echo $esEdicion ? $cita['fecha_cita'] : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="hora_cita">Hora *</label>
                        <input type="time" class="form-control" id="hora_cita" name="hora_cita"
                               value="<?php echo $esEdicion ? substr($cita['hora_cita'], 0, 5) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="motivo">Motivo</label>
                        <textarea class="form-control" id="motivo" name="motivo" rows="3"><?php echo $esEdicion ? htmlspecialchars($cita['motivo']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select class="form-control" id="estado" name="estado">
                            <?php foreach (['pendiente','confirmada','completada','cancelada'] as $e): ?>
                            <option value="<?php echo $e; ?>"
                                <?php echo ($esEdicion && $cita['estado'] == $e) ? 'selected' : ''; ?>>
                                <?php echo ucfirst($e); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-block">
                        <?php echo $esEdicion ? 'Actualizar Cita' : 'Guardar Cita'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
