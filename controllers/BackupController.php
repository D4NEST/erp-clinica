<?php
class BackupController {

    public function __construct() {
        require_once 'helpers/permisos.php';
        verificarSesion();
        soloAdmin();
    }

    public function index() {
        $backups = $this->listarBackups();
        $mensaje = $_GET['mensaje'] ?? null;
        $error   = $_GET['error']   ?? null;
        require_once 'views/backups/index.php';
    }

    public function crear() {
        require_once 'models/Database.php';
        $database = new Database();
        $conn     = $database->getConnection();

        $tablas = ['usuarios', 'medicos', 'pacientes', 'citas', 'historial_medico'];
        $sql    = "-- Backup ERP Clínica Salud\n";
        $sql   .= "-- Generado: " . date('Y-m-d H:i:s') . "\n\n";
        $sql   .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tablas as $tabla) {
            // Estructura
            $stmt = $conn->query("SHOW CREATE TABLE `$tabla`");
            $row  = $stmt->fetch(PDO::FETCH_NUM);
            $sql .= "DROP TABLE IF EXISTS `$tabla`;\n";
            $sql .= $row[1] . ";\n\n";

            // Datos
            $stmt = $conn->query("SELECT * FROM `$tabla`");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $cols = '`' . implode('`, `', array_keys($rows[0])) . '`';
                $sql .= "INSERT INTO `$tabla` ($cols) VALUES\n";
                $values = [];
                foreach ($rows as $r) {
                    $escaped = array_map(function($v) use ($conn) {
                        return $v === null ? 'NULL' : $conn->quote($v);
                    }, array_values($r));
                    $values[] = '(' . implode(', ', $escaped) . ')';
                }
                $sql .= implode(",\n", $values) . ";\n\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $dir  = __DIR__ . '/../backups/';
        if (!file_exists($dir)) mkdir($dir, 0777, true);

        $archivo = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        file_put_contents($dir . $archivo, $sql);

        header('Location: index.php?action=backups&mensaje=creado');
        exit;
    }

    public function descargar($archivo) {
        // Sanitizar nombre para evitar path traversal
        $archivo  = basename($archivo);
        $ruta     = __DIR__ . '/../backups/' . $archivo;

        if (!file_exists($ruta) || pathinfo($ruta, PATHINFO_EXTENSION) !== 'sql') {
            header('Location: index.php?action=backups&error=no_encontrado');
            exit;
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $archivo . '"');
        header('Content-Length: ' . filesize($ruta));
        readfile($ruta);
        exit;
    }

    private function listarBackups() {
        $dir   = __DIR__ . '/../backups/';
        $lista = [];
        if (is_dir($dir)) {
            foreach (glob($dir . '*.sql') as $f) {
                $lista[] = [
                    'nombre' => basename($f),
                    'tamaño' => round(filesize($f) / 1024, 1) . ' KB',
                    'fecha'  => date('d/m/Y H:i', filemtime($f)),
                ];
            }
            usort($lista, fn($a, $b) => strcmp($b['nombre'], $a['nombre']));
        }
        return $lista;
    }
}
?>
