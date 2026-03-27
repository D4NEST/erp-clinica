<?php
class MedicoController {
    public function index() {
        // Verificar sesión
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        require_once 'models/Medico.php';
        $medicoModel = new Medico();
        $medicos = $medicoModel->obtenerTodos();
        
        require_once 'views/medicos/index.php';
    }
}
?>