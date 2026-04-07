<?php
require_once 'models/Database.php';

class Medico {
    private $conn;
    private $table = 'medicos';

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

    public function obtenerTodos() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nombre ASC";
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
        $query = "INSERT INTO " . $this->table . "
                  (nombre, especialidad, telefono, email, numero_licencia, horario_atencion, activo)
                  VALUES (:nombre, :especialidad, :telefono, :email, :numero_licencia, :horario_atencion, :activo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre',           $datos['nombre']);
        $stmt->bindParam(':especialidad',     $datos['especialidad']);
        $stmt->bindParam(':telefono',         $datos['telefono']);
        $stmt->bindParam(':email',            $datos['email']);
        $stmt->bindParam(':numero_licencia',  $datos['numero_licencia']);
        $stmt->bindParam(':horario_atencion', $datos['horario_atencion']);
        $stmt->bindParam(':activo',           $datos['activo']);
        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE " . $this->table . "
                  SET nombre = :nombre, especialidad = :especialidad, telefono = :telefono,
                      email = :email, numero_licencia = :numero_licencia,
                      horario_atencion = :horario_atencion, activo = :activo
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id',               $id);
        $stmt->bindParam(':nombre',           $datos['nombre']);
        $stmt->bindParam(':especialidad',     $datos['especialidad']);
        $stmt->bindParam(':telefono',         $datos['telefono']);
        $stmt->bindParam(':email',            $datos['email']);
        $stmt->bindParam(':numero_licencia',  $datos['numero_licencia']);
        $stmt->bindParam(':horario_atencion', $datos['horario_atencion']);
        $stmt->bindParam(':activo',           $datos['activo']);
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