<?php if (!isset($_SESSION['user_id'])) { header('Location: index.php?action=login'); exit; } ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backups - ERP Clínica</title>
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
                <h1>💾 Backups de Base de Datos</h1>
                <div class="header-buttons">
                    <a href="index.php?action=backup_crear" class="btn btn-sm"
                       onclick="return confirm('¿Generar un nuevo backup ahora?')">+ Generar Backup</a>
                    <a href="index.php?action=dashboard" class="btn btn-sm">← Volver</a>
                </div>
            </div>

            <?php if ($mensaje === 'creado'): ?>
                <div class="alert alert-success" style="display:block;margin-bottom:20px;">
                    Backup generado correctamente. Puedes descargarlo desde la lista.
                </div>
            <?php endif; ?>
            <?php if ($error === 'no_encontrado'): ?>
                <div class="alert alert-danger" style="display:block;margin-bottom:20px;">
                    Archivo no encontrado.
                </div>
            <?php endif; ?>

            <div class="card">
                <?php if (empty($backups)): ?>
                    <p style="text-align:center;padding:30px;color:#666;">
                        No hay backups generados aún. Haz clic en "Generar Backup" para crear uno.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Archivo</th>
                                    <th>Tamaño</th>
                                    <th>Fecha</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($backups as $b): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($b['nombre']); ?></td>
                                    <td><?php echo $b['tamaño']; ?></td>
                                    <td><?php echo $b['fecha']; ?></td>
                                    <td>
                                        <a href="index.php?action=backup_descargar&archivo=<?php echo urlencode($b['nombre']); ?>"
                                           class="btn btn-sm">⬇️ Descargar</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
