<?php
class CitaController {
    public function index() {
        // Verificar sesión
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        require_once 'models/Cita.php';
        $citaModel = new Cita();
        $citas = $citaModel->obtenerTodas();
        
        require_once 'views/citas/index.php';
    }

    public function crear() {
        echo "Formulario para crear cita";
    }

    public function editar($id) {
        echo "Editando cita: " . $id;
    }

    public function eliminar($id) {
        echo "Eliminando cita: " . $id;
    }
}
?>