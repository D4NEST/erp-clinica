# Arquitectura del Sistema ERP Clínica
## Patrón de Diseño MVC (Modelo-Vista-Controlador)

---

## 📋 Índice
1. [Introducción al Patrón MVC](#introducción)
2. [Estructura del Proyecto](#estructura)
3. [Flujo de Funcionamiento](#flujo)
4. [Componentes Detallados](#componentes)
5. [Ventajas de esta Arquitectura](#ventajas)

---

## 🎯 Introducción al Patrón MVC

El patrón **MVC (Model-View-Controller)** es un patrón de arquitectura de software que separa la aplicación en tres componentes principales:

- **Modelo (Model):** Gestiona los datos y la lógica de negocio
- **Vista (View):** Presenta la información al usuario (interfaz)
- **Controlador (Controller):** Coordina las interacciones entre Modelo y Vista

### ¿Por qué usar MVC?

✅ **Separación de responsabilidades:** Cada componente tiene una función específica
✅ **Mantenibilidad:** Es más fácil encontrar y corregir errores
✅ **Escalabilidad:** Se pueden agregar funcionalidades sin afectar otras partes
✅ **Trabajo en equipo:** Diferentes desarrolladores pueden trabajar en paralelo
✅ **Reutilización de código:** Los modelos y vistas pueden reutilizarse

---

## 📁 Estructura del Proyecto

```
erp-clinica/
│
├── index.php                    # Punto de entrada (Front Controller)
├── logout.php                   # Cierre de sesión
├── generar_hashes.php          # Utilidad para crear usuarios
│
├── config/                      # Configuraciones del sistema
│   └── database.php            # Conexión a la base de datos
│
├── models/                      # MODELOS - Lógica de datos
│   ├── Database.php            # Clase de conexión
│   ├── Usuario.php             # Gestión de usuarios
│   ├── Paciente.php            # Gestión de pacientes
│   ├── Medico.php              # Gestión de médicos
│   ├── Cita.php                # Gestión de citas
│   └── Historialmedico.php     # Gestión de historiales
│
├── controllers/                 # CONTROLADORES - Lógica de negocio
│   ├── AuthController.php      # Autenticación
│   ├── DashboardController.php # Panel principal
│   ├── PacienteController.php  # CRUD de pacientes
│   ├── MedicoController.php    # CRUD de médicos
│   ├── CitaController.php      # CRUD de citas
│   ├── HistorialController.php # Historiales médicos
│   └── BackupController.php    # Respaldos
│
├── views/                       # VISTAS - Interfaz de usuario
│   ├── auth/
│   │   └── login.php           # Pantalla de inicio de sesión
│   ├── dashboard/
│   │   └── index.php           # Panel principal
│   ├── citas/
│   │   └── index.php           # Lista de citas
│   └── medicos/
│       └── index.php           # Lista de médicos
│
├── assets/                      # Recursos estáticos
│   └── css/
│       └── styles.css          # Estilos del sistema
│
└── backups/                     # Respaldos de base de datos
```

---

## 🔄 Flujo de Funcionamiento

### Ejemplo: Usuario accede a la lista de citas

```
1. USUARIO
   │
   │ Escribe en navegador: http://localhost/erp-clinica/?action=citas
   │
   ▼
2. INDEX.PHP (Front Controller)
   │
   │ • Recibe la petición
   │ • Lee el parámetro: action=citas
   │ • Inicia la sesión
   │ • Carga el autoloader de clases
   │
   ▼
3. CONTROLADOR (CitaController.php)
   │
   │ • Verifica que el usuario esté autenticado
   │ • Llama al método index()
   │ • Solicita datos al Modelo
   │
   ▼
4. MODELO (Cita.php)
   │
   │ • Se conecta a la base de datos
   │ • Ejecuta query: SELECT * FROM citas...
   │ • Retorna array con los datos
   │
   ▼
5. CONTROLADOR (CitaController.php)
   │
   │ • Recibe los datos del Modelo
   │ • Prepara las variables para la Vista
   │ • Carga la Vista correspondiente
   │
   ▼
6. VISTA (views/citas/index.php)
   │
   │ • Recibe los datos
   │ • Genera el HTML con los datos
   │ • Aplica estilos CSS
   │
   ▼
7. NAVEGADOR
   │
   └─ Muestra la página al usuario
```

---

## 🔧 Componentes Detallados

### 1️⃣ INDEX.PHP - Front Controller (Controlador Frontal)

**Función:** Punto de entrada único de la aplicación

```php
// Todas las peticiones pasan por aquí
$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'citas':
        $controller = new CitaController();
        $controller->index();
        break;
    // ... más casos
}
```

**Responsabilidades:**
- Recibir todas las peticiones HTTP
- Enrutar a los controladores correctos
- Gestionar la sesión del usuario
- Cargar clases automáticamente (autoloader)

**Ventajas:**
- Un solo punto de entrada facilita la seguridad
- Centraliza el manejo de errores
- Simplifica el mantenimiento

---

### 2️⃣ CONFIG/ - Configuraciones

**Función:** Almacenar configuraciones del sistema

```php
// config/database.php
class Database {
    private $host = 'localhost';
    private $db_name = 'erp_clinica';
    private $username = 'root';
    private $password = '';
}
```

**¿Por qué separar las configuraciones?**
- ✅ Cambiar configuraciones sin tocar el código
- ✅ Diferentes configuraciones para desarrollo/producción
- ✅ Seguridad: se puede excluir del control de versiones
- ✅ Facilita el despliegue en diferentes servidores

---

### 3️⃣ MODELS/ - Modelos (Capa de Datos)

**Función:** Interactuar con la base de datos y gestionar la lógica de datos

```php
// models/Cita.php
class Cita {
    private $conn;
    private $table = 'citas';
    
    public function obtenerTodas() {
        $query = "SELECT * FROM " . $this->table;
        // ... ejecutar query
        return $datos;
    }
}
```

**Responsabilidades:**
- Conectarse a la base de datos
- Ejecutar consultas SQL (SELECT, INSERT, UPDATE, DELETE)
- Validar datos antes de guardarlos
- Retornar datos en formato utilizable

**Principio de Responsabilidad Única:**
- Cada modelo gestiona UNA tabla o entidad
- `Usuario.php` → tabla usuarios
- `Cita.php` → tabla citas
- `Medico.php` → tabla medicos

**Ventajas:**
- Si cambia la base de datos, solo se modifican los modelos
- Reutilización: el mismo modelo sirve para diferentes vistas
- Testeable: se pueden probar las consultas independientemente

---

### 4️⃣ CONTROLLERS/ - Controladores (Lógica de Negocio)

**Función:** Coordinar entre Modelos y Vistas, aplicar reglas de negocio

```php
// controllers/CitaController.php
class CitaController {
    public function index() {
        // 1. Verificar autenticación
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        
        // 2. Obtener datos del Modelo
        $citaModel = new Cita();
        $citas = $citaModel->obtenerTodas();
        
        // 3. Cargar la Vista
        require_once 'views/citas/index.php';
    }
}
```

**Responsabilidades:**
- Recibir peticiones del usuario
- Validar permisos y autenticación
- Llamar a los modelos necesarios
- Procesar la lógica de negocio
- Decidir qué vista mostrar

**Ejemplo de Lógica de Negocio:**
```php
// Solo administradores pueden eliminar citas
if ($_SESSION['user_rol'] !== 'administrador') {
    die('No tienes permisos');
}
```

**Ventajas:**
- Centraliza la lógica de la aplicación
- Facilita cambios en las reglas de negocio
- Separa la lógica de la presentación

---

### 5️⃣ VIEWS/ - Vistas (Interfaz de Usuario)

**Función:** Presentar información al usuario en formato HTML

```php
// views/citas/index.php
<table>
    <?php foreach ($citas as $cita): ?>
        <tr>
            <td><?php echo $cita['id']; ?></td>
            <td><?php echo $cita['paciente_nombre']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
```

**Responsabilidades:**
- Generar HTML
- Mostrar datos recibidos del controlador
- Aplicar estilos CSS
- Manejar formularios

**Organización por Módulos:**
```
views/
├── auth/          # Vistas de autenticación
├── dashboard/     # Panel principal
├── citas/         # Gestión de citas
├── medicos/       # Gestión de médicos
└── pacientes/     # Gestión de pacientes
```

**Ventajas:**
- Diseñadores pueden trabajar sin tocar PHP
- Fácil cambiar el diseño sin afectar la lógica
- Reutilización de componentes visuales

---

### 6️⃣ ASSETS/ - Recursos Estáticos

**Función:** Almacenar archivos que no cambian (CSS, JS, imágenes)

```
assets/
├── css/
│   └── styles.css      # Estilos globales
├── js/
│   └── scripts.js      # JavaScript
└── images/
    └── logo.png        # Imágenes
```

**¿Por qué separar los assets?**
- ✅ Organización clara
- ✅ Cacheo del navegador (mejor rendimiento)
- ✅ CDN: se pueden servir desde servidores externos
- ✅ Versionado independiente

---

## 🎯 Flujo Completo con Ejemplo Real

### Caso: Usuario inicia sesión

```
┌─────────────────────────────────────────────────────────────┐
│ 1. USUARIO ingresa email y contraseña en el formulario     │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│ 2. NAVEGADOR envía POST a: index.php?action=login          │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│ 3. INDEX.PHP recibe la petición                            │
│    • Lee action=login                                       │
│    • Carga AuthController                                   │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│ 4. AUTHCONTROLLER.PHP                                       │
│    • Recibe email y password del POST                       │
│    • Crea instancia del modelo Usuario                      │
│    • Llama a: $usuario->login($email, $password)           │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│ 5. USUARIO.PHP (Modelo)                                     │
│    • Se conecta a la base de datos                          │
│    • Ejecuta: SELECT * FROM usuarios WHERE email=...       │
│    • Verifica la contraseña con password_verify()          │
│    • Retorna los datos del usuario o false                 │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│ 6. AUTHCONTROLLER.PHP (recibe respuesta)                   │
│    • Si login exitoso:                                      │
│      - Guarda datos en $_SESSION                           │
│      - Redirige a: index.php?action=dashboard             │
│    • Si login fallido:                                      │
│      - Muestra error en la vista de login                  │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│ 7. VISTA (views/auth/login.php o dashboard)                │
│    • Muestra el resultado al usuario                        │
└─────────────────────────────────────────────────────────────┘
```

---

## ✅ Ventajas de esta Arquitectura

### 1. Mantenibilidad
```
❌ Sin MVC: Todo en un archivo
   login.php (500 líneas: HTML + PHP + SQL mezclados)
   
✅ Con MVC: Separado y organizado
   AuthController.php (50 líneas)
   Usuario.php (80 líneas)
   login.php (40 líneas HTML)
```

### 2. Escalabilidad
```
Agregar nueva funcionalidad "Recetas Médicas":
1. Crear: models/Receta.php
2. Crear: controllers/RecetaController.php
3. Crear: views/recetas/index.php
4. Agregar ruta en index.php

¡Sin tocar código existente!
```

### 3. Trabajo en Equipo
```
Desarrollador Backend → Trabaja en models/ y controllers/
Diseñador Frontend → Trabaja en views/ y assets/
DBA → Trabaja en config/database.php

¡Sin conflictos!
```

### 4. Seguridad
```
✅ Validación centralizada en controladores
✅ Consultas preparadas en modelos (previene SQL Injection)
✅ Autenticación verificada antes de cada acción
✅ Separación de lógica y presentación
```

### 5. Testabilidad
```php
// Se puede probar cada componente independientemente
$usuario = new Usuario();
$resultado = $usuario->login('test@test.com', 'password');
assert($resultado !== false);
```

---

## 🎓 Conceptos Clave para la Presentación

### Separación de Responsabilidades (SoC)
Cada componente tiene UNA responsabilidad clara:
- **Modelos:** Datos
- **Vistas:** Presentación
- **Controladores:** Lógica

### DRY (Don't Repeat Yourself)
No repetir código. Ejemplo:
```php
// ❌ Repetir conexión en cada archivo
$conn = new PDO(...);

// ✅ Una clase Database reutilizable
$database = new Database();
$conn = $database->getConnection();
```

### Single Responsibility Principle
Cada clase tiene una sola razón para cambiar:
- `Cita.php` solo cambia si cambia la lógica de citas
- `CitaController.php` solo cambia si cambia el flujo de citas
- `views/citas/index.php` solo cambia si cambia el diseño

---

## 📊 Comparación: Con MVC vs Sin MVC

| Aspecto | Sin MVC | Con MVC |
|---------|---------|---------|
| **Organización** | Todo mezclado | Separado por responsabilidad |
| **Mantenimiento** | Difícil encontrar código | Fácil localizar archivos |
| **Escalabilidad** | Difícil agregar funciones | Modular y extensible |
| **Trabajo en equipo** | Conflictos constantes | Trabajo paralelo |
| **Reutilización** | Copiar y pegar código | Reutilizar componentes |
| **Testing** | Casi imposible | Fácil de probar |
| **Curva de aprendizaje** | Baja inicial | Media, pero mejor a largo plazo |

---

## 🎤 Puntos Clave para la Presentación

1. **MVC separa la aplicación en 3 capas independientes**
   - Modelos: Datos y base de datos
   - Vistas: Interfaz de usuario
   - Controladores: Lógica de negocio

2. **Cada carpeta tiene un propósito específico**
   - config/ → Configuraciones
   - models/ → Acceso a datos
   - controllers/ → Lógica
   - views/ → Presentación
   - assets/ → Recursos estáticos

3. **El flujo siempre es el mismo**
   - Usuario → Index.php → Controlador → Modelo → Vista → Usuario

4. **Ventajas principales**
   - Código más limpio y organizado
   - Fácil de mantener y escalar
   - Trabajo en equipo eficiente
   - Mejor seguridad

5. **Aplicación real**
   - Sistema ERP Clínica con gestión de citas, médicos y pacientes
   - Autenticación de usuarios con roles
   - Arquitectura profesional y escalable

---

## 📚 Conclusión

El patrón MVC no es solo una forma de organizar archivos, es una **filosofía de desarrollo** que promueve:

✅ Código limpio y mantenible
✅ Separación de responsabilidades
✅ Reutilización de componentes
✅ Trabajo colaborativo eficiente
✅ Aplicaciones escalables y profesionales

**Este proyecto demuestra la aplicación práctica de MVC en un sistema real de gestión clínica, siguiendo las mejores prácticas de la industria del software.**

---

*Documento preparado para presentación académica - ERP Clínica Salud*
