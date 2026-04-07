<?php
require_once 'models/Database.php';

class Cita {
    private $conn;
    private $table = 'citas';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function contarTodos() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function contarHoy() {
        $hoy = date('Y-m-d');
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE fecha_cita = :hoy";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':hoy', $hoy);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function obtenerProximas($limite = 5) {
        $hoy = date('Y-m-d');
        $query = "SELECT c.*, p.nombre_completo as paciente_nombre, m.nombre as medico_nombre 
                  FROM " . $this->table . " c
                  JOIN pacientes p ON c.paciente_id = p.id
                  JOIN medicos m ON c.medico_id = m.id
                  WHERE c.fecha_cita >= :hoy
                  ORDER BY c.fecha_cita ASC, c.hora_cita ASC
                  LIMIT :limite";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':hoy', $hoy);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTodas() {
        $query = "SELECT c.*, p.nombre_completo as paciente_nombre, m.nombre as medico_nombre 
                  FROM " . $this->table . " c
                  LEFT JOIN pacientes p ON c.paciente_id = p.id
                  LEFT JOIN medicos m ON c.medico_id = m.id
                  ORDER BY c.fecha_cita DESC, c.hora_cita DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($datos) {
        $query = "INSERT INTO " . $this->table . " (paciente_id, medico_id, fecha_cita, hora_cita, motivo, estado)
                  VALUES (:paciente_id, :medico_id, :fecha_cita, :hora_cita, :motivo, :estado)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':paciente_id', $datos['paciente_id']);
        $stmt->bindParam(':medico_id',   $datos['medico_id']);
        $stmt->bindParam(':fecha_cita',  $datos['fecha_cita']);
        $stmt->bindParam(':hora_cita',   $datos['hora_cita']);
        $stmt->bindParam(':motivo',      $datos['motivo']);
        $stmt->bindParam(':estado',      $datos['estado']);
        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE " . $this->table . " 
                  SET paciente_id = :paciente_id, medico_id = :medico_id,
                      fecha_cita = :fecha_cita, hora_cita = :hora_cita,
                      motivo = :motivo, estado = :estado
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id',          $id);
        $stmt->bindParam(':paciente_id', $datos['paciente_id']);
        $stmt->bindParam(':medico_id',   $datos['medico_id']);
        $stmt->bindParam(':fecha_cita',  $datos['fecha_cita']);
        $stmt->bindParam(':hora_cita',   $datos['hora_cita']);
        $stmt->bindParam(':motivo',      $datos['motivo']);
        $stmt->bindParam(':estado',      $datos['estado']);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>