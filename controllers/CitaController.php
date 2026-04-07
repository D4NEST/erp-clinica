<?php
class CitaController {

    public function __construct() {
        require_once 'helpers/permisos.php';
        verificarSesion();
    }

    public function index() {
        require_once 'models/Cita.php';
        $citaModel = new Cita();
        $citas = $citaModel->obtenerTodas();
        require_once 'views/citas/index.php';
    }

    public function crear() {
        soloEdicion();
        require_once 'models/Cita.php';
        require_once 'models/Paciente.php';
        require_once 'models/Medico.php';

        $pacientes = (new Paciente())->obtenerTodos();
        $medicos   = (new Medico())->obtenerTodos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'paciente_id' => $_POST['paciente_id'] ?? '',
                'medico_id'   => $_POST['medico_id']   ?? '',
                'fecha_cita'  => $_POST['fecha_cita']  ?? '',
                'hora_cita'   => $_POST['hora_cita']   ?? '',
                'motivo'      => $_POST['motivo']      ?? '',
                'estado'      => $_POST['estado']      ?? 'pendiente',
            ];
            $cita = new Cita();
            if ($cita->crear($datos)) {
                header('Location: index.php?action=citas&mensaje=creada');
                exit;
            }
            $error = "Error al crear la cita";
        }
        require_once 'views/citas/form.php';
    }

    public function editar($id) {
        soloEdicion();
        require_once 'models/Cita.php';
        require_once 'models/Paciente.php';
        require_once 'models/Medico.php';

        $citaModel = new Cita();
        $pacientes = (new Paciente())->obtenerTodos();
        $medicos   = (new Medico())->obtenerTodos();
        $cita      = $citaModel->obtenerPorId($id);

        if (!$cita) {
            header('Location: index.php?action=citas&error=no_encontrada');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'paciente_id' => $_POST['paciente_id'] ?? '',
                'medico_id'   => $_POST['medico_id']   ?? '',
                'fecha_cita'  => $_POST['fecha_cita']  ?? '',
                'hora_cita'   => $_POST['hora_cita']   ?? '',
                'motivo'      => $_POST['motivo']      ?? '',
                'estado'      => $_POST['estado']      ?? 'pendiente',
            ];
            if ($citaModel->actualizar($id, $datos)) {
                header('Location: index.php?action=citas&mensaje=actualizada');
                exit;
            }
            $error = "Error al actualizar la cita";
        }
        require_once 'views/citas/form.php';
    }

    public function eliminar($id) {
        soloAdmin();
        require_once 'models/Cita.php';
        $cita = new Cita();
        $cita->eliminar($id);
        header('Location: index.php?action=citas&mensaje=eliminada');
        exit;
    }
}
?>
