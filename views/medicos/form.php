<?php
$esEdicion = isset($medico) && $medico !== null;
$titulo    = $esEdicion ? 'Editar Médico' : 'Nuevo Médico';
$action    = $esEdicion ? 'medico_editar&id=' . $medico['id'] : 'medico_crear';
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
                <a href="index.php?action=medicos" class="btn btn-sm">← Volver</a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger" style="display:block;margin-bottom:20px;"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="POST" action="index.php?action=<?php echo $action; ?>">

                    <div class="form-group">
                        <label for="nombre">Nombre completo *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required
                               value="<?php echo $esEdicion ? htmlspecialchars($medico['nombre']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="especialidad">Especialidad *</label>
                        <input type="text" class="form-control" id="especialidad" name="especialidad" required
                               value="<?php echo $esEdicion ? htmlspecialchars($medico['especialidad']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono"
                               value="<?php echo $esEdicion ? htmlspecialchars($medico['telefono']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?php echo $esEdicion ? htmlspecialchars($medico['email']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="numero_licencia">Número de licencia</label>
                        <input type="text" class="form-control" id="numero_licencia" name="numero_licencia"
                               value="<?php echo $esEdicion ? htmlspecialchars($medico['numero_licencia']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="horario_atencion">Horario de atención</label>
                        <input type="text" class="form-control" id="horario_atencion" name="horario_atencion"
                               placeholder="Ej: Lunes a Viernes 8:00-16:00"
                               value="<?php echo $esEdicion ? htmlspecialchars($medico['horario_atencion']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Estado</label>
                        <div style="margin-top:8px;">
                            <label style="font-weight:normal;cursor:pointer;">
                                <input type="checkbox" name="activo" value="1"
                                    <?php echo (!$esEdicion || $medico['activo']) ? 'checked' : ''; ?>>
                                &nbsp;Médico activo (desmarcar si está ausente)
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-block">
                        <?php echo $esEdicion ? 'Actualizar Médico' : 'Guardar Médico'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
