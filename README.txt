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

Admin:
  Email: admin@clinica.com
  Contraseña: 123456!

Pasante:
  Email: pasante@clinica.com
  Contraseña: 02120212

ESTRUCTURA DEL PROYECTO
------------------------

erp-clinica/
├── index.php              - Punto de entrada
├── logout.php             - Cerrar sesión
├── config/                - Configuraciones
├── models/                - Modelos (acceso a datos)
├── controllers/           - Controladores (lógica)
├── views/                 - Vistas (interfaz)
├── assets/                - CSS, JS, imágenes
├── backups/               - Respaldos de BD
└── docs/                  - Documentación

FUNCIONALIDADES
---------------

✓ Sistema de login con roles
✓ Dashboard con estadísticas
✓ Gestión de Citas
✓ Gestión de Médicos
✓ Gestión de Pacientes
✓ Control de acceso por roles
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
- Usar las credenciales exactas (con símbolos)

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
