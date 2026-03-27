# Diagramas Visuales para Presentación
## Sistema ERP Clínica - Arquitectura MVC

---

## 📊 Diagrama 1: Arquitectura General del Sistema

```
┌─────────────────────────────────────────────────────────────────┐
│                         NAVEGADOR WEB                           │
│                    (Usuario interactúa aquí)                    │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             │ HTTP Request
                             │ (GET/POST)
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│                         INDEX.PHP                               │
│                    (Front Controller)                           │
│  • Recibe todas las peticiones                                  │
│  • Enruta a los controladores                                   │
│  • Gestiona sesiones                                            │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             │ Delega
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│                      CONTROLADORES                              │
│                   (Lógica de Negocio)                           │
│                                                                 │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐        │
│  │    Auth      │  │    Cita      │  │   Medico     │        │
│  │ Controller   │  │ Controller   │  │ Controller   │  ...   │
│  └──────────────┘  └──────────────┘  └──────────────┘        │
│                                                                 │
│  • Valida permisos                                              │
│  • Aplica reglas de negocio                                     │
│  • Coordina Modelos y Vistas                                    │
└────────────┬───────────────────────────────┬────────────────────┘
             │                               │
             │ Solicita datos                │ Envía datos
             ▼                               ▼
┌──────────────────────────┐    ┌──────────────────────────┐
│        MODELOS           │    │         VISTAS           │
│    (Capa de Datos)       │    │   (Presentación HTML)    │
│                          │    │                          │
│  ┌────────────────┐      │    │  ┌────────────────┐     │
│  │   Usuario.php  │      │    │  │  login.php     │     │
│  │   Cita.php     │      │    │  │  dashboard.php │     │
│  │   Medico.php   │      │    │  │  citas.php     │     │
│  │   Paciente.php │      │    │  │  medicos.php   │     │
│  └────────────────┘      │    │  └────────────────┘     │
│                          │    │                          │
│  • Consultas SQL         │    │  • Genera HTML           │
│  • Validación de datos   │    │  • Muestra información   │
│  • Retorna resultados    │    │  • Formularios           │
└────────────┬─────────────┘    └──────────────────────────┘
             │
             │ PDO
             ▼
┌─────────────────────────────────────────────────────────────────┐
│                    BASE DE DATOS MySQL                          │
│                      (erp_clinica)                              │
│                                                                 │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐         │
│  │ usuarios │ │  citas   │ │ medicos  │ │pacientes │  ...    │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘         │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Diagrama 2: Flujo de una Petición (Ejemplo: Ver Citas)

```
PASO 1: Usuario hace clic en "Ver Citas"
│
├─► NAVEGADOR envía: GET index.php?action=citas
│
▼

PASO 2: INDEX.PHP recibe la petición
│
├─► Lee: $_GET['action'] = 'citas'
├─► Verifica sesión activa
├─► Carga: CitaController
│
▼

PASO 3: CITACONTROLLER.PHP
│
├─► Método: index()
├─► Verifica autenticación
├─► Crea instancia: new Cita()
├─► Llama: $cita->obtenerTodas()
│
▼

PASO 4: CITA.PHP (Modelo)
│
├─► Se conecta a MySQL
├─► Ejecuta: SELECT * FROM citas JOIN pacientes JOIN medicos
├─► Retorna: Array con datos
│
▼

PASO 5: CITACONTROLLER.PHP (recibe datos)
│
├─► Almacena: $citas = [datos]
├─► Carga: require 'views/citas/index.php'
│
▼

PASO 6: VIEWS/CITAS/INDEX.PHP
│
├─► Recibe variable: $citas
├─► Genera HTML con tabla
├─► Aplica estilos CSS
│
▼

PASO 7: NAVEGADOR muestra la página al usuario
```

---

## 🏗️ Diagrama 3: Estructura de Carpetas Explicada

```
erp-clinica/
│
├── 📄 index.php ..................... PUNTO DE ENTRADA
│   └─► Todas las URLs pasan por aquí
│
├── 📁 config/ ....................... CONFIGURACIONES
│   └── database.php ................. Conexión a BD
│       └─► Host, usuario, contraseña
│
├── 📁 models/ ....................... CAPA DE DATOS
│   ├── Database.php ................. Clase de conexión
│   ├── Usuario.php .................. Gestión de usuarios
│   ├── Cita.php ..................... Gestión de citas
│   ├── Medico.php ................... Gestión de médicos
│   └── Paciente.php ................. Gestión de pacientes
│       └─► Cada modelo = 1 tabla
│
├── 📁 controllers/ .................. LÓGICA DE NEGOCIO
│   ├── AuthController.php ........... Login/Logout
│   ├── DashboardController.php ...... Panel principal
│   ├── CitaController.php ........... CRUD de citas
│   ├── MedicoController.php ......... CRUD de médicos
│   └── PacienteController.php ....... CRUD de pacientes
│       └─► Coordinan Modelos y Vistas
│
├── 📁 views/ ........................ INTERFAZ DE USUARIO
│   ├── auth/
│   │   └── login.php ................ Pantalla de login
│   ├── dashboard/
│   │   └── index.php ................ Panel principal
│   ├── citas/
│   │   └── index.php ................ Lista de citas
│   └── medicos/
│       └── index.php ................ Lista de médicos
│           └─► Solo HTML y presentación
│
├── 📁 assets/ ....................... RECURSOS ESTÁTICOS
│   ├── css/
│   │   └── styles.css ............... Estilos globales
│   ├── js/
│   │   └── scripts.js ............... JavaScript
│   └── images/
│       └── logo.png ................. Imágenes
│           └─► No cambian dinámicamente
│
└── 📁 backups/ ...................... RESPALDOS
    └── backup_2024_03_10.sql ........ Copias de seguridad
```

---

## 🎯 Diagrama 4: Separación de Responsabilidades

```
┌─────────────────────────────────────────────────────────────┐
│                         MODELO                              │
│                    "¿QUÉ DATOS HAY?"                        │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Responsabilidades:                                         │
│  ✓ Conectar a la base de datos                             │
│  ✓ Ejecutar consultas SQL                                  │
│  ✓ Validar datos antes de guardar                          │
│  ✓ Retornar información                                    │
│                                                             │
│  NO hace:                                                   │
│  ✗ Mostrar HTML                                            │
│  ✗ Decidir qué mostrar                                     │
│  ✗ Validar permisos de usuario                             │
│                                                             │
│  Ejemplo:                                                   │
│  public function obtenerTodas() {                           │
│      $query = "SELECT * FROM citas";                        │
│      return $this->ejecutar($query);                        │
│  }                                                          │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│                      CONTROLADOR                            │
│                  "¿QUÉ HACER CON LOS DATOS?"                │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Responsabilidades:                                         │
│  ✓ Recibir peticiones del usuario                          │
│  ✓ Validar permisos y autenticación                        │
│  ✓ Llamar a los modelos necesarios                         │
│  ✓ Aplicar lógica de negocio                               │
│  ✓ Decidir qué vista mostrar                               │
│                                                             │
│  NO hace:                                                   │
│  ✗ Consultas SQL directas                                  │
│  ✗ Generar HTML                                            │
│                                                             │
│  Ejemplo:                                                   │
│  public function index() {                                  │
│      if (!isset($_SESSION['user_id'])) {                   │
│          redirect('login');                                 │
│      }                                                      │
│      $citas = $this->modelo->obtenerTodas();               │
│      require 'views/citas/index.php';                       │
│  }                                                          │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│                         VISTA                               │
│                  "¿CÓMO MOSTRAR LOS DATOS?"                 │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Responsabilidades:                                         │
│  ✓ Generar HTML                                            │
│  ✓ Mostrar datos recibidos                                 │
│  ✓ Aplicar estilos CSS                                     │
│  ✓ Crear formularios                                       │
│                                                             │
│  NO hace:                                                   │
│  ✗ Consultas a base de datos                               │
│  ✗ Lógica de negocio                                       │
│  ✗ Validaciones complejas                                  │
│                                                             │
│  Ejemplo:                                                   │
│  <table>                                                    │
│    <?php foreach ($citas as $cita): ?>                     │
│      <tr>                                                   │
│        <td><?= $cita['paciente'] ?></td>                   │
│      </tr>                                                  │
│    <?php endforeach; ?>                                    │
│  </table>                                                   │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔐 Diagrama 5: Flujo de Autenticación

```
┌──────────────────────────────────────────────────────────────┐
│  USUARIO ingresa email y contraseña                         │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│  INDEX.PHP → AuthController → login()                       │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│  MODELO Usuario.php                                          │
│  1. SELECT * FROM usuarios WHERE email = ?                   │
│  2. password_verify($password, $hash)                        │
└────────────────────────┬─────────────────────────────────────┘
                         │
                ┌────────┴────────┐
                │                 │
                ▼                 ▼
        ✅ CORRECTO          ❌ INCORRECTO
                │                 │
                ▼                 ▼
┌──────────────────────┐  ┌──────────────────────┐
│ Guardar en sesión:   │  │ Mostrar error:       │
│ • user_id            │  │ "Credenciales        │
│ • user_nombre        │  │  incorrectas"        │
│ • user_rol           │  │                      │
│                      │  │ Volver a login       │
│ Redirigir a:         │  └──────────────────────┘
│ Dashboard            │
└──────────────────────┘
```

---

## 📈 Diagrama 6: Ventajas del Patrón MVC

```
SIN MVC (Código Espagueti)
┌─────────────────────────────────────┐
│     citas.php (1 archivo)           │
│                                     │
│  <?php                              │
│  $conn = mysqli_connect(...);       │
│  $query = "SELECT * FROM citas";    │
│  $result = mysqli_query($conn);     │
│  ?>                                 │
│  <html>                             │
│    <table>                          │
│      <?php while($row = ...): ?>   │
│        <tr>...</tr>                 │
│      <?php endwhile; ?>             │
│    </table>                         │
│  </html>                            │
│                                     │
│  ❌ Todo mezclado                   │
│  ❌ Difícil de mantener             │
│  ❌ No reutilizable                 │
└─────────────────────────────────────┘

CON MVC (Organizado)
┌─────────────────────────────────────┐
│  models/Cita.php                    │
│  • obtenerTodas()                   │
│  • crear()                          │
│  • actualizar()                     │
└─────────────────────────────────────┘
              │
              ▼
┌─────────────────────────────────────┐
│  controllers/CitaController.php     │
│  • index()                          │
│  • crear()                          │
│  • editar()                         │
└─────────────────────────────────────┘
              │
              ▼
┌─────────────────────────────────────┐
│  views/citas/index.php              │
│  • Solo HTML                        │
│  • Muestra datos                    │
└─────────────────────────────────────┘

✅ Separado y organizado
✅ Fácil de mantener
✅ Reutilizable
✅ Trabajo en equipo
```

---

## 🎓 Diagrama 7: Ciclo de Vida de una Petición Completa

```
1. INICIO
   Usuario escribe: http://localhost/erp-clinica/?action=citas
   
2. SERVIDOR WEB (Apache)
   Recibe la petición HTTP
   Ejecuta: index.php
   
3. INDEX.PHP (Front Controller)
   • session_start()
   • Autoload de clases
   • Lee: $_GET['action'] = 'citas'
   • switch($action) { case 'citas': ... }
   
4. CONTROLADOR (CitaController)
   • Verifica: isset($_SESSION['user_id'])
   • Crea: $citaModel = new Cita()
   • Llama: $citas = $citaModel->obtenerTodas()
   
5. MODELO (Cita.php)
   • new Database() → Conexión PDO
   • Prepara: SELECT c.*, p.nombre, m.nombre FROM citas...
   • Ejecuta: $stmt->execute()
   • Retorna: $stmt->fetchAll(PDO::FETCH_ASSOC)
   
6. BASE DE DATOS (MySQL)
   • Procesa la consulta SQL
   • Retorna filas de datos
   
7. MODELO (Cita.php)
   • Recibe datos de MySQL
   • Retorna array al controlador
   
8. CONTROLADOR (CitaController)
   • Recibe: $citas = [array de datos]
   • Carga: require 'views/citas/index.php'
   
9. VISTA (views/citas/index.php)
   • Accede a: $citas
   • Genera HTML con foreach
   • Aplica CSS de assets/css/styles.css
   
10. SERVIDOR WEB (Apache)
    • Envía HTML al navegador
    
11. NAVEGADOR
    • Renderiza HTML
    • Aplica CSS
    • Ejecuta JavaScript
    • MUESTRA LA PÁGINA AL USUARIO
    
12. FIN
```

---

## 💡 Conceptos Clave Visualizados

### Principio de Responsabilidad Única
```
┌──────────────┐
│   Cita.php   │ → Solo gestiona CITAS
└──────────────┘

┌──────────────┐
│  Medico.php  │ → Solo gestiona MÉDICOS
└──────────────┘

┌──────────────┐
│ Usuario.php  │ → Solo gestiona USUARIOS
└──────────────┘

Cada clase tiene UNA razón para cambiar
```

### Reutilización de Código
```
        ┌─────────────────┐
        │   Cita.php      │
        │  (Modelo)       │
        └────────┬────────┘
                 │
        ┌────────┴────────┐
        │                 │
        ▼                 ▼
┌──────────────┐  ┌──────────────┐
│ Vista Lista  │  │ Vista Crear  │
└──────────────┘  └──────────────┘

El mismo modelo sirve para múltiples vistas
```

---

*Estos diagramas están diseñados para ser proyectados en una presentación académica*
*Puedes copiarlos a PowerPoint, Google Slides o Canva*
