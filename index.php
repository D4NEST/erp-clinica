<?php
// index.php - Punto de entrada principal
session_start();

// Autocarga básica de clases (simplificada)
spl_autoload_register(function ($class) {
    // Buscar en controllers
    if (file_exists("controllers/{$class}.php")) {
        require_once "controllers/{$class}.php";
    }
    // Buscar en models
    elseif (file_exists("models/{$class}.php")) {
        require_once "models/{$class}.php";
    }
});

// Obtener la acción de la URL
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Rutas básicas
switch ($action) {
    case 'login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
        
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
        
    // Pacientes
    case 'pacientes':
        require_once 'controllers/PacienteController.php';
        $controller = new PacienteController();
        $controller->index();
        break;
        
    case 'paciente_crear':
        require_once 'controllers/PacienteController.php';
        $controller = new PacienteController();
        $controller->crear();
        break;
        
    case 'paciente_editar':
        require_once 'controllers/PacienteController.php';
        $controller = new PacienteController();
        $controller->editar($_GET['id'] ?? null);
        break;
        
    case 'paciente_eliminar':
        require_once 'controllers/PacienteController.php';
        $controller = new PacienteController();
        $controller->eliminar($_GET['id'] ?? null);
        break;
        
    case 'paciente_ver':
        require_once 'controllers/PacienteController.php';
        $controller = new PacienteController();
        $controller->ver($_GET['id'] ?? null);
        break;
        
    // Citas
    case 'citas':
        require_once 'controllers/CitaController.php';
        $controller = new CitaController();
        $controller->index();
        break;
        
    case 'cita_crear':
        require_once 'controllers/CitaController.php';
        $controller = new CitaController();
        $controller->crear();
        break;
        
    case 'cita_editar':
        require_once 'controllers/CitaController.php';
        $controller = new CitaController();
        $controller->editar($_GET['id'] ?? null);
        break;
        
    case 'cita_eliminar':
        require_once 'controllers/CitaController.php';
        $controller = new CitaController();
        $controller->eliminar($_GET['id'] ?? null);
        break;
        
    // Médicos
    case 'medicos':
        require_once 'controllers/MedicoController.php';
        $controller = new MedicoController();
        $controller->index();
        break;

    case 'medico_crear':
        require_once 'controllers/MedicoController.php';
        $controller = new MedicoController();
        $controller->crear();
        break;

    case 'medico_editar':
        require_once 'controllers/MedicoController.php';
        $controller = new MedicoController();
        $controller->editar($_GET['id'] ?? null);
        break;

    case 'medico_eliminar':
        require_once 'controllers/MedicoController.php';
        $controller = new MedicoController();
        $controller->eliminar($_GET['id'] ?? null);
        break;
        
    // Historial
    case 'historial':
        require_once 'controllers/HistorialController.php';
        $controller = new HistorialController();
        $controller->index($_GET['paciente_id'] ?? null);
        break;
        
    // Backups
    case 'backups':
        require_once 'controllers/BackupController.php';
        $controller = new BackupController();
        $controller->index();
        break;
        
    case 'backup_crear':
        require_once 'controllers/BackupController.php';
        $controller = new BackupController();
        $controller->crear();
        break;
        
    case 'backup_descargar':
        require_once 'controllers/BackupController.php';
        $controller = new BackupController();
        $controller->descargar($_GET['archivo'] ?? null);
        break;
        
    default:
        // Si no hay acción válida, redirigir al login
        header('Location: index.php?action=login');
        break;
}
?>