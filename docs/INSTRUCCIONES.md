# ERP Clínica Salud - Instrucciones de Instalación

## Requisitos Previos
- XAMPP instalado (Apache + MySQL + PHP)
- Navegador web moderno

## Pasos de Instalación

### 1. Iniciar XAMPP
- Abre el Panel de Control de XAMPP
- Inicia los servicios de **Apache** y **MySQL**

### 2. Verificar la Base de Datos
Como ya tienes la base de datos `erp_clinica` creada, solo necesitas agregar los usuarios nuevos.

### 3. Agregar Usuarios Admin y Pasante

**OPCIÓN A - Automática (Recomendada):**
1. Abre tu navegador y ve a: `http://localhost/tu-proyecto/generar_hashes.php`
2. El script automáticamente:
   - Generará los hashes de las contraseñas
   - Creará o actualizará los usuarios en la base de datos
   - Mostrará todos los usuarios del sistema
3. ¡Listo! Ya puedes iniciar sesión

**OPCIÓN B - Manual:**
1. Ejecuta desde terminal: `php generar_hashes.php`
2. Copia las queries SQL que aparecen
3. Ve a phpMyAdmin → Base de datos `erp_clinica` → Pestaña "SQL"
4. Pega y ejecuta las queries

### 4. Copiar el Proyecto
- Copia toda la carpeta del proyecto a: `C:\xampp\htdocs\`
- Por ejemplo: `C:\xampp\htdocs\erp-clinica\`

### 5. Acceder al Sistema
1. Abre tu navegador
2. Ve a: `http://localhost/erp-clinica/`
3. Deberías ver la pantalla de login

## Usuarios del Sistema

### Usuario Administrador
- **Email:** admin@clinica.com
- **Contraseña:** 123456!
- **Rol:** administrador (acceso completo)

### Usuario Pasante
- **Email:** pasante@clinica.com
- **Contraseña:** 02120212
- **Rol:** consulta (recepcionista)

## Estructura de la Base de Datos

Tu base de datos incluye las siguientes tablas:
- **usuarios** - Usuarios del sistema (roles: administrador, consulta, medico)
- **pacientes** - Información de pacientes
- **medicos** - Catálogo de médicos
- **citas** - Gestión de citas médicas (estados: programada, completada, cancelada)
- **historial_medico** - Historial clínico de pacientes
- **inventario_medicamentos** - Control de medicamentos
- **recetas** - Recetas médicas
- **detalle_receta** - Detalle de medicamentos por receta
- **facturas** - Facturación de citas

## Funcionalidades Implementadas

✅ Sistema de login con autenticación
✅ Dashboard con estadísticas en tiempo real
✅ Gestión de Citas (visualización completa)
✅ Gestión de Médicos (visualización completa)
✅ Control de acceso por roles
✅ Diseño responsive moderno
✅ Interfaz con tema oscuro y verde

## Diferencias con tu Base de Datos Original

Tu base de datos usa:
- Roles: `administrador`, `consulta`, `medico` (en lugar de admin, recepcionista, medico)
- Estados de citas: `programada`, `completada`, `cancelada` (en lugar de pendiente, confirmada, completada, cancelada)

El sistema ya está ajustado para trabajar con tu estructura actual.

## Solución de Problemas

### Error de Conexión a la Base de Datos
- Verifica que MySQL esté corriendo en XAMPP
- Confirma que la base de datos `erp_clinica` existe
- Revisa las credenciales en `config/database.php` (host: localhost, user: root, password: vacío)

### No Puedo Iniciar Sesión
- Asegúrate de haber ejecutado `generar_hashes.php` desde el navegador
- Verifica que los usuarios se hayan creado/actualizado correctamente
- Usa exactamente las credenciales indicadas (respeta mayúsculas y símbolos)
- La contraseña del Admin incluye el signo de exclamación: 123456!

### Las Páginas de Citas/Médicos No Cargan
- Verifica que existan las carpetas: `views/citas/` y `views/medicos/`
- Confirma que los archivos `index.php` estén en esas carpetas
- Revisa los errores en: `C:\xampp\apache\logs\error.log`

### Los Enlaces del Dashboard No Funcionan
- Verifica que los controladores estén en la carpeta `controllers/`
- Confirma que los modelos estén en la carpeta `models/`
- Revisa la consola del navegador (F12) para errores JavaScript

## Próximos Pasos

Para completar el sistema, considera implementar:
- Formularios de creación/edición de citas
- Formularios de creación/edición de médicos
- Gestión completa de pacientes (ya tienes el controlador)
- Historial médico por paciente
- Sistema de backups
- Gestión de inventario de medicamentos
- Sistema de recetas
- Facturación
- Reportes y estadísticas avanzadas

## Contacto y Soporte

Si encuentras algún problema, revisa:
1. Los logs de Apache en XAMPP: `C:\xampp\apache\logs\error.log`
2. Los errores de PHP en el navegador (activa `display_errors` en `php.ini`)
3. La consola del navegador (F12) para errores de JavaScript o CSS

---

**¡Listo!** Tu sistema ERP Clínica debería estar funcionando correctamente con los usuarios Admin y Pasante.
