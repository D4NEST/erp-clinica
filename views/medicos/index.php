<?php
if (!isset($_SESSION['user_id'])) { header('Location: index.php?action=login'); exit; }
require_once 'helpers/permisos.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médicos - ERP Clínica</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="screen active">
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
                <h1>Gestión de Médicos</h1>
                <div class="header-buttons">
                    <?php if (esAdmin()): ?>
                    <a href="index.php?action=medico_crear" class="btn btn-sm">+ Nuevo Médico</a>
                    <?php endif; ?>
                    <a href="index.php?action=dashboard" class="btn btn-sm">← Volver</a>
                </div>
            </div>

            <?php if (isset($_GET['mensaje'])): ?>
                <div class="alert alert-success" style="display:block;margin-bottom:20px;">
                    <?php
                    $msgs = ['creado'=>'Médico creado','actualizado'=>'Médico actualizado','eliminado'=>'Médico eliminado'];
                    echo $msgs[$_GET['mensaje']] ?? 'Operación exitosa';
                    ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger" style="display:block;margin-bottom:20px;">
                    Médico no encontrado.
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Especialidad</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Horario</th>
                                <th>Estado</th>
                                <?php if (esAdmin()): ?><th>Acciones</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($medicos)): ?>
                            <tr><td colspan="7" style="text-align:center;padding:20px;color:#666;">No hay médicos registrados</td></tr>
                        <?php else: ?>
                            <?php foreach ($medicos as $m): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($m['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($m['especialidad']); ?></td>
                                <td><?php echo htmlspecialchars($m['telefono'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($m['email'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($m['horario_atencion'] ?? '—'); ?></td>
                                <td>
                                    <?php if ($m['activo']): ?>
                                        <span style="color:#27ae60;font-weight:bold;">● Activo</span>
                                    <?php else: ?>
                                        <span style="color:#e74c3c;font-weight:bold;">● Ausente</span>
                                    <?php endif; ?>
                                </td>
                                <?php if (esAdmin()): ?>
                                <td>
                                    <a href="index.php?action=medico_editar&id=<?php echo $m['id']; ?>" class="action-btn">✏️</a>
                                    <a href="index.php?action=medico_eliminar&id=<?php echo $m['id']; ?>" class="action-btn"
                                       onclick="return confirm('¿Eliminar este médico?')">🗑️</a>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
