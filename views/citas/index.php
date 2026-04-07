<?php
if (!isset($_SESSION['user_id'])) { header('Location: index.php?action=login'); exit; }
require_once 'helpers/permisos.php';
$rol = $_SESSION['user_rol'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas - ERP Clínica</title>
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
                <h1>Gestión de Citas</h1>
                <div class="header-buttons">
                    <?php if (puedeEditar()): ?>
                    <a href="index.php?action=cita_crear" class="btn btn-sm">+ Nueva Cita</a>
                    <?php endif; ?>
                    <a href="index.php?action=dashboard" class="btn btn-sm">← Volver</a>
                </div>
            </div>

            <?php if (isset($_GET['mensaje'])): ?>
                <div class="alert alert-success" style="display:block;margin-bottom:20px;">
                    <?php
                    $msgs = ['creada'=>'Cita creada','actualizada'=>'Cita actualizada','eliminada'=>'Cita eliminada'];
                    echo $msgs[$_GET['mensaje']] ?? 'Operación exitosa';
                    ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Estado</th>
                                <?php if (puedeEditar()): ?><th>Acciones</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($citas)): ?>
                            <tr><td colspan="7" style="text-align:center;padding:20px;color:#666;">No hay citas registradas</td></tr>
                        <?php else: ?>
                            <?php foreach ($citas as $c): ?>
                            <tr>
                                <td><?php echo $c['id']; ?></td>
                                <td><?php echo htmlspecialchars($c['paciente_nombre'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($c['medico_nombre'] ?? 'N/A'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($c['fecha_cita'])); ?></td>
                                <td><?php echo substr($c['hora_cita'], 0, 5); ?></td>
                                <td><?php echo ucfirst($c['estado']); ?></td>
                                <?php if (puedeEditar()): ?>
                                <td>
                                    <a href="index.php?action=cita_editar&id=<?php echo $c['id']; ?>" class="action-btn">✏️</a>
                                    <?php if (esAdmin()): ?>
                                    <a href="index.php?action=cita_eliminar&id=<?php echo $c['id']; ?>" class="action-btn"
                                       onclick="return confirm('¿Eliminar esta cita?')">🗑️</a>
                                    <?php endif; ?>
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
