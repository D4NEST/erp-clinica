<?php
// controllers/DashboardController.php
class DashboardController {
    
    public function __construct() {
        // Verificar que el usuario está logueado
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function index() {
        require_once 'models/Paciente.php';
        require_once 'models/Cita.php';
        require_once 'models/Medico.php';
        
        $pacienteModel = new Paciente();
        $citaModel = new Cita();
        $medicoModel = new Medico();
        
        // Obtener estadísticas
        $totalPacientes = $pacienteModel->contarTodos();
        $totalCitas = $citaModel->contarTodos();
        $totalMedicos = $medicoModel->contarTodos();
        $citasHoy = $citaModel->contarHoy();
        $ultimosPacientes = $pacienteModel->obtenerUltimos(5);
        $proximasCitas = $citaModel->obtenerProximas(5);
        
        require_once 'views/dashboard/index.php';
    }
}
?>