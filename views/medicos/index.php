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
    <title>Médicos - ERP Clínica</title>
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
                    <h1>Gestión de Médicos</h1>
                    <a href="index.php?action=dashboard" class="btn btn-secondary">← Volver al Dashboard</a>
                </div>

                <!-- Tabla de Médicos -->
                <div class="card">
                    <div class="card-header">
                        <h2>Lista de Médicos</h2>
                    </div>
                    <div class="card-body">
                        <?php if (empty($medicos)): ?>
                            <p style="text-align: center; padding: 20px; color: #666;">No hay médicos registrados</p>
                        <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Especialidad</th>
                                        <th>Teléfono</th>
                                        <th>Email</th>
                                        <th>Horario</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($medicos as $medico): ?>
                                        <tr>
                                            <td><?php echo $medico['id']; ?></td>
                                            <td><?php echo htmlspecialchars($medico['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($medico['especialidad']); ?></td>
                                            <td><?php echo htmlspecialchars($medico['telefono'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($medico['email'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($medico['horario_atencion'] ?? 'N/A'); ?></td>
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
