<?php
require_once 'models/Database.php';

class HistorialMedico {
    private $conn;
    private $table = 'historial_medico';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function obtenerPorPaciente($paciente_id) {
        $query = "SELECT h.*, c.fecha_cita, m.nombre as medico_nombre 
                  FROM " . $this->table . " h
                  JOIN citas c ON h.cita_id = c.id
                  JOIN medicos m ON c.medico_id = m.id
                  WHERE h.paciente_id = :paciente_id
                  ORDER BY h.fecha_consulta DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':paciente_id', $paciente_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>