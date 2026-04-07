=====================================
ERP CLÍNICA SALUD
Sistema de Gestión Clínica
Proyecto Académico
=====================================

INSTALACIÓN RÁPIDA
-------------------

1. Copiar toda la carpeta a: C:\xampp\htdocs\

2. Iniciar XAMPP:
   - Apache
   - MySQL

3. Crear base de datos:
   - Abrir: http://localhost/phpmyadmin
   - Crear base de datos: erp_clinica
   - Importar archivo: docs/database.sql

4. Acceder al sistema:
   - Abrir: http://localhost/erp-clinica/
   - (Ajusta "erp-clinica" según el nombre de tu carpeta)

USUARIOS DEL SISTEMA
--------------------

IMPORTANTE: Las contraseñas son texto plano (sin encriptación).
Actualiza el SQL antes de importar si deseas cambiarlas.

1. Administrador
   Email:      admin@clinica.com
   Contraseña: 123456
   Rol:        admin
   Permisos:   Acceso total. Puede ver, crear, editar y eliminar
               pacientes, citas y médicos. Accede a backups y
               gestión de usuarios.

2. Recepcionista
   Email:      recepcion@clinica.com
   Contraseña: 123456
   Rol:        recepcionista
   Permisos:   Puede crear y editar pacientes y citas.
               No puede eliminar registros ni acceder a
               backups ni gestión de usuarios.

3. Visualizador
   Email:      viewer@clinica.com
   Contraseña: 123456
   Rol:        visualizador
   Permisos:   Solo lectura. Puede consultar pacientes, citas
               y médicos pero no puede crear, editar ni eliminar
               ningún registro.

RESUMEN DE PERMISOS POR ROL
----------------------------

Acción                  | Admin | Recepcionista | Visualizador
------------------------|-------|---------------|-------------
Ver pacientes           |  SI   |      SI       |     SI
Crear/editar pacientes  |  SI   |      SI       |     NO
Eliminar pacientes      |  SI   |      NO       |     NO
Ver citas               |  SI   |      SI       |     SI
Crear/editar citas      |  SI   |      SI       |     NO
Eliminar citas          |  SI   |      NO       |     NO
Ver médicos             |  SI   |      SI       |     SI
Gestionar médicos       |  SI   |      NO       |     NO
Backups                 |  SI   |      NO       |     NO
Gestión de usuarios     |  SI   |      NO       |     NO

ESTRUCTURA DEL PROYECTO
------------------------

erp-clinica/
├── index.php              - Punto de entrada y rutas
├── logout.php             - Cerrar sesión
├── config/                - Configuración de BD
├── helpers/               - Funciones de permisos por rol
├── models/                - Modelos (acceso a datos)
├── controllers/           - Controladores (lógica de negocio)
├── views/                 - Vistas por módulo
│   ├── auth/              - Login
│   ├── dashboard/         - Panel principal
│   ├── pacientes/         - Gestión de pacientes
│   ├── citas/             - Gestión de citas
│   ├── medicos/           - Gestión de médicos
│   └── backups/           - Backups de BD
├── assets/                - CSS y recursos
├── backups/               - Archivos .sql generados
└── docs/                  - Documentación

FUNCIONALIDADES
---------------

✓ Sistema de login con 3 roles (admin, recepcionista, visualizador)
✓ Dashboard con estadísticas en tiempo real
✓ Gestión completa de Pacientes (crear, editar, eliminar)
✓ Gestión completa de Citas (crear, editar, eliminar, estados)
✓ Gestión completa de Médicos (crear, editar, eliminar, activo/ausente)
✓ Control de acceso por rol en cada acción
✓ Backup de base de datos desde la interfaz (descarga .sql)
✓ Diseño responsive

ARQUITECTURA
------------

Patrón MVC (Modelo-Vista-Controlador)
- Modelos: Acceso a base de datos
- Vistas: Interfaz de usuario
- Controladores: Lógica de negocio

DOCUMENTACIÓN
-------------

Ver carpeta docs/ para:
- ARQUITECTURA_MVC.md - Explicación del patrón
- DIAGRAMA_FLUJO.md - Diagramas visuales
- INSTRUCCIONES.md - Guía completa
- database.sql - Backup de la base de datos

SOLUCIÓN DE PROBLEMAS
----------------------

Error de conexión:
- Verificar que MySQL esté corriendo
- Verificar config/database.php

No puedo iniciar sesión:
- Verificar que importaste database.sql
- Usar las credenciales exactas listadas arriba
- Las contraseñas son simples, sin símbolos especiales

Páginas en blanco:
- Revisar logs: C:\xampp\apache\logs\error.log

TECNOLOGÍAS
-----------

- PHP 8.2
- MySQL/MariaDB
- HTML5, CSS3
- PDO para base de datos
- Patrón MVC

CONTACTO
--------

Proyecto académico desarrollado para
demostrar arquitectura MVC en PHP.

=====================================
