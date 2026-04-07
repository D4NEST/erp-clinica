<?php
// controllers/PacienteController.php

class PacienteController {
    
    public function __construct() {
        require_once 'helpers/permisos.php';
        verificarSesion();
    }

    // Listar todos los pacientes
    public function index() {
        require_once 'models/Paciente.php';
        $paciente = new Paciente();
        $pacientes = $paciente->obtenerTodos();
        
        // Determinar qué vista cargar según el rol (opcional)
        $rol = $_SESSION['user_rol'] ?? '';
        
        // Aquí puedes crear una vista específica para pacientes o usar una vista genérica
        // Por ahora, mostraremos los datos en una tabla simple
        $this->mostrarLista($pacientes);
    }

    // Mostrar formulario para crear paciente
    public function crear() {
        soloEdicion(); // solo admin y recepcionista
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Procesar el formulario
            $this->guardar();
        } else {
            // Mostrar formulario
            $this->mostrarFormulario(null);
        }
    }

    // Guardar nuevo paciente
    private function guardar() {
        require_once 'models/Paciente.php';
        $paciente = new Paciente();
        
        $datos = [
            'nombre_completo' => $_POST['nombre_completo'] ?? '',
            'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
            'genero' => $_POST['genero'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'email' => $_POST['email'] ?? '',
            'alergias' => $_POST['alergias'] ?? '',
        ];
        
        if ($paciente->crear($datos)) {
            header('Location: index.php?action=pacientes&mensaje=creado');
        } else {
            $error = "Error al crear el paciente";
            $this->mostrarFormulario(null, $error);
        }
    }

    // Mostrar formulario para editar paciente
    public function editar($id) {
        soloEdicion(); // solo admin y recepcionista
        require_once 'models/Paciente.php';
        $paciente = new Paciente();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Actualizar
            $datos = [
                'nombre_completo' => $_POST['nombre_completo'] ?? '',
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
                'genero' => $_POST['genero'] ?? '',
                'direccion' => $_POST['direccion'] ?? '',
                'telefono' => $_POST['telefono'] ?? '',
                'email' => $_POST['email'] ?? '',
                'alergias' => $_POST['alergias'] ?? ''
            ];
            
            if ($paciente->actualizar($id, $datos)) {
                header('Location: index.php?action=pacientes&mensaje=actualizado');
            } else {
                $error = "Error al actualizar el paciente";
                $pacienteData = $paciente->obtenerPorId($id);
                $this->mostrarFormulario($pacienteData, $error);
            }
        } else {
            // Mostrar formulario con datos
            $pacienteData = $paciente->obtenerPorId($id);
            if ($pacienteData) {
                $this->mostrarFormulario($pacienteData);
            } else {
                header('Location: index.php?action=pacientes&error=no_encontrado');
            }
        }
    }

    // Eliminar paciente
    public function eliminar($id) {
        soloAdmin(); // solo admin puede eliminar
        require_once 'models/Paciente.php';
        $paciente = new Paciente();
        
        if ($paciente->eliminar($id)) {
            header('Location: index.php?action=pacientes&mensaje=eliminado');
        } else {
            header('Location: index.php?action=pacientes&error=no_eliminado');
        }
    }

    // Ver detalle de paciente
    public function ver($id) {
        require_once 'models/Paciente.php';
        require_once 'models/HistorialMedico.php';
        
        $paciente = new Paciente();
        $historial = new HistorialMedico();
        
        $pacienteData = $paciente->obtenerPorId($id);
        $historialData = $historial->obtenerPorPaciente($id);
        
        $this->mostrarDetalle($pacienteData, $historialData);
    }

    // Función para mostrar la lista de pacientes (vista temporal)
    private function mostrarLista($pacientes) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Pacientes - ERP Clínica</title>
            <link rel="stylesheet" href="assets/css/styles.css">
        </head>
        <body>
            <div id="dashboardScreen" class="screen active">
                <!-- Header -->
                <div class="dashboard-header">
                    <div class="header-logo">
                        <div class="header-titles">
                            <h1>ERP Clínica Salud</h1>
                        </div>
                    </div>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['user_nombre'] ?? 'U', 0, 1)); ?>
                        </div>
                        <span><?php echo $_SESSION['user_nombre'] ?? 'Usuario'; ?></span>
                        <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="dashboard-main">
                    <div class="container">
                        <!-- Page Title -->
                        <div class="page-title">
                            <h1>Gestión de Pacientes</h1>
                            <div class="header-buttons">
                                <?php if (puedeEditar()): ?>
                                <a href="index.php?action=paciente_crear" class="btn btn-sm">+ Nuevo Paciente</a>
                                <?php endif; ?>
                                <a href="index.php?action=dashboard" class="btn btn-sm">← Volver</a>
                            </div>
                        </div>

                        <!-- Mensajes -->
                        <?php if (isset($_GET['mensaje'])): ?>
                            <div class="alert alert-success" style="display: block; margin-bottom: 20px;">
                                <?php 
                                if ($_GET['mensaje'] == 'creado') echo "Paciente creado correctamente";
                                if ($_GET['mensaje'] == 'actualizado') echo "Paciente actualizado correctamente";
                                if ($_GET['mensaje'] == 'eliminado') echo "Paciente eliminado correctamente";
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger" style="display: block; margin-bottom: 20px;">
                                <?php 
                                if ($_GET['error'] == 'no_encontrado') echo "Paciente no encontrado";
                                if ($_GET['error'] == 'no_eliminado') echo "No se pudo eliminar el paciente";
                                ?>
                            </div>
                        <?php endif; ?>

                        <!-- Tabla de pacientes -->
                        <div class="card">
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Teléfono</th>
                                            <th>Email</th>
                                            <th>Género</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pacientes as $p): ?>
                                        <tr>
                                            <td><?php echo $p['id']; ?></td>
                                            <td><?php echo htmlspecialchars($p['nombre_completo']); ?></td>
                                            <td><?php echo htmlspecialchars($p['telefono']); ?></td>
                                            <td><?php echo htmlspecialchars($p['email']); ?></td>
                                            <td><?php echo $p['genero']; ?></td>
                                            <td>
                                                <a href="index.php?action=paciente_ver&id=<?php echo $p['id']; ?>" class="action-btn">👁️</a>
                                                <?php if (puedeEditar()): ?>
                                                <a href="index.php?action=paciente_editar&id=<?php echo $p['id']; ?>" class="action-btn">✏️</a>
                                                <?php endif; ?>
                                                <?php if (esAdmin()): ?>
                                                <a href="index.php?action=paciente_eliminar&id=<?php echo $p['id']; ?>" 
                                                   class="action-btn" 
                                                   onclick="return confirm('¿Está seguro de eliminar este paciente?')">🗑️</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }

    // Mostrar formulario de crear/editar
    private function mostrarFormulario($paciente = null, $error = null) {
        $esEdicion = $paciente !== null;
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo $esEdicion ? 'Editar' : 'Nuevo'; ?> Paciente - ERP Clínica</title>
            <link rel="stylesheet" href="assets/css/styles.css">
        </head>
        <body>
            <div id="dashboardScreen" class="screen active">
                <!-- Header -->
                <div class="dashboard-header">
                    <div class="header-logo">
                        <div class="header-titles">
                            <h1>ERP Clínica Salud</h1>
                        </div>
                    </div>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['user_nombre'] ?? 'U', 0, 1)); ?>
                        </div>
                        <span><?php echo $_SESSION['user_nombre'] ?? 'Usuario'; ?></span>
                        <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="dashboard-main">
                    <div class="container">
                        <div class="page-title">
                            <h1><?php echo $esEdicion ? 'Editar Paciente' : 'Nuevo Paciente'; ?></h1>
                            <a href="index.php?action=pacientes" class="btn btn-sm">← Volver</a>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger" style="display: block; margin-bottom: 20px;">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <div class="card">
                            <form method="POST" action="index.php?action=<?php echo $esEdicion ? 'paciente_editar&id='.$paciente['id'] : 'paciente_crear'; ?>">
                                <div class="form-group">
                                    <label for="nombre_completo">Nombre Completo *</label>
                                    <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                                           value="<?php echo $esEdicion ? htmlspecialchars($paciente['nombre_completo']) : ''; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="fecha_nacimiento">Fecha de Nacimiento *</label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" 
                                           value="<?php echo $esEdicion ? $paciente['fecha_nacimiento'] : ''; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="genero">Género *</label>
                                    <select class="form-control" id="genero" name="genero" required>
                                        <option value="">Seleccione...</option>
                                        <option value="M" <?php echo ($esEdicion && $paciente['genero'] == 'M') ? 'selected' : ''; ?>>Masculino</option>
                                        <option value="F" <?php echo ($esEdicion && $paciente['genero'] == 'F') ? 'selected' : ''; ?>>Femenino</option>
                                        <option value="Otro" <?php echo ($esEdicion && $paciente['genero'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="telefono">Teléfono *</label>
                                    <input type="text" class="form-control" id="telefono" name="telefono" 
                                           value="<?php echo $esEdicion ? htmlspecialchars($paciente['telefono']) : ''; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo $esEdicion ? htmlspecialchars($paciente['email']) : ''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="direccion">Dirección</label>
                                    <textarea class="form-control" id="direccion" name="direccion" rows="3"><?php echo $esEdicion ? htmlspecialchars($paciente['direccion']) : ''; ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="alergias">Alergias</label>
                                    <textarea class="form-control" id="alergias" name="alergias" rows="3"><?php echo $esEdicion ? htmlspecialchars($paciente['alergias']) : ''; ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-block"><?php echo $esEdicion ? 'Actualizar' : 'Guardar'; ?> Paciente</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }

    // Mostrar detalle de paciente
    private function mostrarDetalle($paciente, $historial) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Detalle del Paciente - ERP Clínica</title>
            <link rel="stylesheet" href="assets/css/styles.css">
        </head>
        <body>
            <div id="dashboardScreen" class="screen active">
                <!-- Header -->
                <div class="dashboard-header">
                    <div class="header-logo">
                        <div class="header-titles">
                            <h1>ERP Clínica Salud</h1>
                        </div>
                    </div>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['user_nombre'] ?? 'U', 0, 1)); ?>
                        </div>
                        <span><?php echo $_SESSION['user_nombre'] ?? 'Usuario'; ?></span>
                        <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="dashboard-main">
                    <div class="container">
                        <div class="page-title">
                            <h1>Detalle del Paciente</h1>
                            <div>
                                <a href="index.php?action=paciente_editar&id=<?php echo $paciente['id']; ?>" class="btn btn-sm">✏️ Editar</a>
                                <a href="index.php?action=pacientes" class="btn btn-sm">← Volver</a>
                            </div>
                        </div>

                        <div class="card">
                            <h2>Información Personal</h2>
                            <table style="width: 100%; border: none;">
                                <tr>
                                    <td style="width: 200px;"><strong>Nombre:</strong></td>
                                    <td><?php echo htmlspecialchars($paciente['nombre_completo']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha Nacimiento:</strong></td>
                                    <td><?php echo date('d/m/Y', strtotime($paciente['fecha_nacimiento'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Género:</strong></td>
                                    <td><?php echo $paciente['genero']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Teléfono:</strong></td>
                                    <td><?php echo htmlspecialchars($paciente['telefono']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><?php echo htmlspecialchars($paciente['email']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Dirección:</strong></td>
                                    <td><?php echo nl2br(htmlspecialchars($paciente['direccion'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Alergias:</strong></td>
                                    <td><?php echo nl2br(htmlspecialchars($paciente['alergias'])); ?></td>
                                </tr>
                            </table>
                        </div>

                        <div class="card">
                            <h2>Historial Médico</h2>
                            <?php if (empty($historial)): ?>
                                <p>No hay registros en el historial.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Médico</th>
                                                <th>Diagnóstico</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($historial as $h): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($h['fecha_consulta'])); ?></td>
                                                <td><?php echo htmlspecialchars($h['medico_nombre']); ?></td>
                                                <td><?php echo substr(htmlspecialchars($h['diagnostico']), 0, 50) . '...'; ?></td>
                                                <td>
                                                    <a href="index.php?action=historial&id=<?php echo $h['id']; ?>" class="btn-history-link">Ver más</a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
}
?>