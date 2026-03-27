<?php
// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?action=login');
    exit;
}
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
        <!-- Header -->
        <div class="dashboard-header">
            <div class="header-logo">
                <div class="header-titles">
                    <h1>ERP Clínica Salud</h1>
                </div>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user_nombre'] ?? 'U', 0, 1)); ?>
                </div>
                <span><?php echo $_SESSION['user_nombre'] ?? 'Usuario'; ?> (<?php echo $_SESSION['user_rol'] ?? ''; ?>)</span>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="dashboard-main">
            <div class="container">
                <!-- Page Title -->
                <div class="page-title">
                    <h1>Gestión de Citas</h1>
                    <a href="index.php?action=dashboard" class="btn btn-secondary">← Volver al Dashboard</a>
                </div>

                <!-- Tabla de Citas -->
                <div class="card">
                    <div class="card-header">
                        <h2>Lista de Citas</h2>
                        <a href="index.php?action=cita_crear" class="btn btn-primary">+ Nueva Cita</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($citas)): ?>
                            <p style="text-align: center; padding: 20px; color: #666;">No hay citas registradas</p>
                        <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Paciente</th>
                                        <th>Médico</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($citas as $cita): ?>
                                        <tr>
                                            <td><?php echo $cita['id']; ?></td>
                                            <td><?php echo htmlspecialchars($cita['paciente_nombre'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($cita['medico_nombre'] ?? 'N/A'); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($cita['fecha_cita'])); ?></td>
                                            <td><?php echo date('H:i', strtotime($cita['hora_cita'])); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $cita['estado']; ?>">
                                                    <?php echo ucfirst($cita['estado']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="index.php?action=cita_editar&id=<?php echo $cita['id']; ?>" class="btn btn-sm btn-primary">Editar</a>
                                                <a href="index.php?action=cita_eliminar&id=<?php echo $cita['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta cita?')">Eliminar</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
