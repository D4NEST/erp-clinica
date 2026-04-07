<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?action=login');
    exit;
}

require_once 'models/Paciente.php';
require_once 'models/Cita.php';
require_once 'models/Medico.php';

$pacienteModel = new Paciente();
$citaModel     = new Cita();
$medicoModel   = new Medico();

$totalPacientes = $pacienteModel->contarTodos();
$totalCitas     = $citaModel->contarTodos();
$totalMedicos   = $medicoModel->contarTodos();
$citasHoy       = $citaModel->contarHoy();

$rol = $_SESSION['user_rol'] ?? '';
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

    <div class="dashboard-header">
        <div class="header-logo">
            <div class="header-titles"><h1>ERP Clínica Salud</h1></div>
        </div>
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_nombre'], 0, 1)); ?></div>
            <span>
                <?php echo htmlspecialchars($_SESSION['user_nombre']); ?>
                <small style="opacity:.7">(<?php echo $rol; ?>)</small>
            </span>
            <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="dashboard-main">
        <div class="container">

            <?php if (isset($_GET['error']) && $_GET['error'] === 'sin_permiso'): ?>
                <div class="alert alert-danger" style="display:block;margin-bottom:20px;">
                    No tienes permiso para realizar esa acción.
                </div>
            <?php endif; ?>

            <div class="page-title"><h1>Dashboard</h1></div>

            <!-- Estadísticas -->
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

            <!-- Menú de navegación según rol -->
            <div class="stats" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-top:20px;">

                <!-- Todos pueden ver pacientes -->
                <a href="index.php?action=pacientes" style="text-decoration:none;">
                    <div class="stat-card" style="cursor:pointer;">
                        <div style="font-size:28px;">👥</div>
                        <div class="stat-label" style="font-size:16px;">Pacientes</div>
                        <small style="opacity:.6">
                            <?php echo ($rol === 'visualizador') ? 'Solo lectura' : 'Ver / Gestionar'; ?>
                        </small>
                    </div>
                </a>

                <!-- Todos pueden ver citas -->
                <a href="index.php?action=citas" style="text-decoration:none;">
                    <div class="stat-card" style="cursor:pointer;">
                        <div style="font-size:28px;">📅</div>
                        <div class="stat-label" style="font-size:16px;">Citas</div>
                        <small style="opacity:.6">
                            <?php echo ($rol === 'visualizador') ? 'Solo lectura' : 'Ver / Gestionar'; ?>
                        </small>
                    </div>
                </a>

                <!-- Todos pueden ver médicos -->
                <a href="index.php?action=medicos" style="text-decoration:none;">
                    <div class="stat-card" style="cursor:pointer;">
                        <div style="font-size:28px;">👨‍⚕️</div>
                        <div class="stat-label" style="font-size:16px;">Médicos</div>
                        <small style="opacity:.6">
                            <?php echo ($rol === 'admin') ? 'Ver / Gestionar' : 'Solo lectura'; ?>
                        </small>
                    </div>
                </a>

                <!-- Solo admin ve backups y usuarios -->
                <?php if ($rol === 'admin'): ?>
                <a href="index.php?action=backups" style="text-decoration:none;">
                    <div class="stat-card" style="cursor:pointer;">
                        <div style="font-size:28px;">💾</div>
                        <div class="stat-label" style="font-size:16px;">Backups</div>
                        <small style="opacity:.6">Solo Admin</small>
                    </div>
                </a>
                <a href="index.php?action=usuarios" style="text-decoration:none;">
                    <div class="stat-card" style="cursor:pointer;">
                        <div style="font-size:28px;">🔑</div>
                        <div class="stat-label" style="font-size:16px;">Usuarios</div>
                        <small style="opacity:.6">Solo Admin</small>
                    </div>
                </a>
                <?php endif; ?>

            </div>

            <!-- Leyenda de permisos -->
            <div class="card" style="margin-top:30px; padding:15px;">
                <strong>Tu rol: <?php echo strtoupper($rol); ?></strong> &nbsp;—&nbsp;
                <?php if ($rol === 'admin'): ?>
                    Acceso total: puedes ver, crear, editar y eliminar todo.
                <?php elseif ($rol === 'recepcionista'): ?>
                    Puedes crear y editar pacientes y citas. No puedes eliminar ni acceder a backups/usuarios.
                <?php else: ?>
                    Solo puedes visualizar información. No puedes crear, editar ni eliminar.
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
</body>
</html>
