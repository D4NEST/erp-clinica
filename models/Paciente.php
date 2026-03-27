<?php
// models/Paciente.php
require_once 'models/Database.php';

class Paciente {
    private $conn;
    private $table = 'pacientes';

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

    public function obtenerUltimos($limite) {
        $query = "SELECT p.*, u.nombre as usuario_registro 
                  FROM " . $this->table . " p
                  LEFT JOIN usuarios u ON p.usuario_registro_id = u.id
                  ORDER BY p.fecha_registro DESC 
                  LIMIT :limite";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTodos() {
        $query = "SELECT p.*, u.nombre as usuario_registro 
                  FROM " . $this->table . " p
                  LEFT JOIN usuarios u ON p.usuario_registro_id = u.id
                  ORDER BY p.nombre_completo ASC";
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
                  (nombre_completo, fecha_nacimiento, genero, direccion, telefono, email, alergias, usuario_registro_id) 
                  VALUES 
                  (:nombre_completo, :fecha_nacimiento, :genero, :direccion, :telefono, :email, :alergias, :usuario_registro_id)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre_completo', $datos['nombre_completo']);
        $stmt->bindParam(':fecha_nacimiento', $datos['fecha_nacimiento']);
        $stmt->bindParam(':genero', $datos['genero']);
        $stmt->bindParam(':direccion', $datos['direccion']);
        $stmt->bindParam(':telefono', $datos['telefono']);
        $stmt->bindParam(':email', $datos['email']);
        $stmt->bindParam(':alergias', $datos['alergias']);
        $stmt->bindParam(':usuario_registro_id', $datos['usuario_registro_id']);
        
        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE " . $this->table . " 
                  SET nombre_completo = :nombre_completo, 
                      fecha_nacimiento = :fecha_nacimiento, 
                      genero = :genero, 
                      direccion = :direccion, 
                      telefono = :telefono, 
                      email = :email, 
                      alergias = :alergias 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre_completo', $datos['nombre_completo']);
        $stmt->bindParam(':fecha_nacimiento', $datos['fecha_nacimiento']);
        $stmt->bindParam(':genero', $datos['genero']);
        $stmt->bindParam(':direccion', $datos['direccion']);
        $stmt->bindParam(':telefono', $datos['telefono']);
        $stmt->bindParam(':email', $datos['email']);
        $stmt->bindParam(':alergias', $datos['alergias']);
        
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