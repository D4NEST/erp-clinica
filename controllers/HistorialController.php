<?php
class HistorialController {
    public function index($paciente_id = null) {
        echo "Historial del paciente: " . $paciente_id;
    }
}
?>