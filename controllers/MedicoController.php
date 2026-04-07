<?php
class MedicoController {

    public function __construct() {
        require_once 'helpers/permisos.php';
        verificarSesion();
    }

    public function index() {
        require_once 'models/Medico.php';
        $medicos = (new Medico())->obtenerTodos();
        require_once 'views/medicos/index.php';
    }

    public function crear() {
        soloAdmin();
        require_once 'models/Medico.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosDelPost();
            if ((new Medico())->crear($datos)) {
                header('Location: index.php?action=medicos&mensaje=creado');
                exit;
            }
            $error = "Error al crear el médico";
        }
        require_once 'views/medicos/form.php';
    }

    public function editar($id) {
        soloAdmin();
        require_once 'models/Medico.php';
        $medicoModel = new Medico();
        $medico = $medicoModel->obtenerPorId($id);

        if (!$medico) {
            header('Location: index.php?action=medicos&error=no_encontrado');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosDelPost();
            if ($medicoModel->actualizar($id, $datos)) {
                header('Location: index.php?action=medicos&mensaje=actualizado');
                exit;
            }
            $error = "Error al actualizar el médico";
        }
        require_once 'views/medicos/form.php';
    }

    public function eliminar($id) {
        soloAdmin();
        require_once 'models/Medico.php';
        (new Medico())->eliminar($id);
        header('Location: index.php?action=medicos&mensaje=eliminado');
        exit;
    }

    private function datosDelPost() {
        return [
            'nombre'           => $_POST['nombre']           ?? '',
            'especialidad'     => $_POST['especialidad']     ?? '',
            'telefono'         => $_POST['telefono']         ?? '',
            'email'            => $_POST['email']            ?? '',
            'numero_licencia'  => $_POST['numero_licencia']  ?? '',
            'horario_atencion' => $_POST['horario_atencion'] ?? '',
            'activo'           => isset($_POST['activo']) ? 1 : 0,
        ];
    }
}
?>
