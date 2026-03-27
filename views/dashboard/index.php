<?php
// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?action=login');
    exit;
}

// Cargar modelos para estadísticas
require_once 'models/Paciente.php';
require_once 'models/Cita.php';
require_once 'models/Medico.php';

$pacienteModel = new Paciente();
$citaModel = new Cita();
$medicoModel = new Medico();

$totalPacientes = $pacienteModel->contarTodos();
$totalCitas = $citaModel->contarTodos();
$totalMedicos = $medicoModel->contarTodos();
$citasHoy = $citaModel->contarHoy();
$proximasCitas = $citaModel->obtenerProximas(5);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ERP Clínica</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div id="dashboardScreen" class="screen active">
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
                    <h1>Dashboard</h1>
                </div>

                <!-- Stats Cards -->
                <div class="stats">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $totalPacientes; ?></div>
                        <div class="stat-label">Total Pacientes</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $totalMedicos; ?></div>
                        <div class="stat-label">Médicos</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $totalCitas; ?></div>
                        <div class="stat-label">Citas Totales</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $citasHoy; ?></div>
                        <div class="stat-label">Citas Hoy</div>
                    </div>
                </div>

                <!-- Navigation Cards -->
                <div class="stats" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                    <a href="index.php?action=pacientes" style="text-decoration: none;">
                        <div class="stat-card" style="cursor: pointer;">
                            <div class="stat-label" style="font-size: 18px;">👥 Pacientes</div>
                        </div>
                    </a>
                    <a href="index.php?action=citas" style="text-decoration: none;">
                        <div class="stat-card" style="cursor: pointer;">
                            <div class="stat-label" style="font-size: 18px;">📅 Citas</div>
                        </div>
                    </a>
                    <a href="index.php?action=medicos" style="text-decoration: none;">
                        <div class="stat-card" style="cursor: pointer;">
                            <div class="stat-label" style="font-size: 18px;">👨‍⚕️ Médicos</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>