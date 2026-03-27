# ✅ Checklist de Instalación - ERP Clínica

## Antes de Empezar

- [ ] XAMPP está instalado
- [ ] Apache está corriendo en XAMPP
- [ ] MySQL está corriendo en XAMPP
- [ ] La base de datos `erp_clinica` existe en phpMyAdmin

## Instalación Paso a Paso

### 1. Copiar Archivos
- [ ] Proyecto copiado a `C:\xampp\htdocs\erp-clinica\` (o tu carpeta preferida)
- [ ] Todos los archivos están presentes

### 2. Configurar Usuarios
- [ ] Abrir navegador
- [ ] Ir a: `http://localhost/erp-clinica/generar_hashes.php`
- [ ] Verificar que aparezca "✓ Conexión a la base de datos exitosa"
- [ ] Verificar que aparezca "✓ Usuario creado: admin@clinica.com"
- [ ] Verificar que aparezca "✓ Usuario creado: pasante@clinica.com"
- [ ] Ver la tabla con todos los usuarios del sistema

### 3. Probar el Login
- [ ] Ir a: `http://localhost/erp-clinica/`
- [ ] Aparece la pantalla de login con diseño verde oscuro
- [ ] NO aparecen usuarios de prueba debajo del formulario
- [ ] Probar login con: admin@clinica.com / 123456!
- [ ] Login exitoso, redirige al dashboard

### 4. Verificar Dashboard
- [ ] Aparece el header con "ERP Clínica Salud"
- [ ] Aparece el nombre del usuario: "Admin (administrador)"
- [ ] Aparece el botón "Cerrar Sesión"
- [ ] Se muestran 4 tarjetas de estadísticas:
  - [ ] Total Pacientes (debería mostrar 11)
  - [ ] Médicos (debería mostrar 10)
  - [ ] Citas Totales (debería mostrar 10)
  - [ ] Citas Hoy (depende de la fecha)
- [ ] Se muestran 3 tarjetas de navegación:
  - [ ] 👥 Pacientes
  - [ ] 📅 Citas
  - [ ] 👨‍⚕️ Médicos

### 5. Probar Navegación - Citas
- [ ] Hacer clic en "📅 Citas"
- [ ] Aparece la página "Gestión de Citas"
- [ ] Aparece el botón "← Volver al Dashboard"
- [ ] Se muestra una tabla con las citas
- [ ] La tabla tiene columnas: ID, Paciente, Médico, Fecha, Hora, Estado, Acciones
- [ ] Se muestran las 10 citas de la base de datos
- [ ] Los estados tienen colores (amarillo para "programada")
- [ ] Hacer clic en "← Volver al Dashboard"
- [ ] Regresa al dashboard correctamente

### 6. Probar Navegación - Médicos
- [ ] Hacer clic en "👨‍⚕️ Médicos"
- [ ] Aparece la página "Gestión de Médicos"
- [ ] Aparece el botón "← Volver al Dashboard"
- [ ] Se muestra una tabla con los médicos
- [ ] La tabla tiene columnas: ID, Nombre, Especialidad, Teléfono, Email, Horario
- [ ] Se muestran los 10 médicos de la base de datos
- [ ] Hacer clic en "← Volver al Dashboard"
- [ ] Regresa al dashboard correctamente

### 7. Probar Usuario Pasante
- [ ] Hacer clic en "Cerrar Sesión"
- [ ] Vuelve a la pantalla de login
- [ ] Iniciar sesión con: pasante@clinica.com / 02120212
- [ ] Login exitoso
- [ ] Aparece "Pasante (consulta)" en el header
- [ ] El dashboard funciona igual
- [ ] Las páginas de Citas y Médicos funcionan

### 8. Verificar Diseño
- [ ] El fondo es oscuro (gris/negro)
- [ ] Los elementos principales son verdes
- [ ] Las tarjetas tienen efecto hover (se elevan al pasar el mouse)
- [ ] Los botones tienen gradiente verde
- [ ] El texto es legible (blanco/gris claro sobre fondo oscuro)
- [ ] Las tablas se ven bien formateadas

## Problemas Comunes

### No puedo acceder a generar_hashes.php
**Solución:** Verifica que Apache esté corriendo y que la ruta sea correcta.

### Error de conexión a la base de datos
**Solución:** 
- Verifica que MySQL esté corriendo
- Confirma que la base de datos `erp_clinica` existe
- Revisa `config/database.php` (debe ser: host=localhost, user=root, password=vacío)

### No puedo iniciar sesión
**Solución:**
- Asegúrate de haber ejecutado `generar_hashes.php`
- Verifica que los usuarios se crearon en phpMyAdmin
- Usa las contraseñas exactas (con mayúsculas y símbolos)

### Las páginas de Citas/Médicos muestran error
**Solución:**
- Verifica que existan las carpetas `views/citas/` y `views/medicos/`
- Confirma que los archivos `index.php` estén dentro
- Revisa los logs de Apache: `C:\xampp\apache\logs\error.log`

### No se muestran datos en las tablas
**Solución:**
- Verifica que tu base de datos tenga datos
- Ejecuta en phpMyAdmin: `SELECT * FROM citas;` y `SELECT * FROM medicos;`
- Si no hay datos, importa tu SQL original

## ¡Todo Listo!

Si todos los checkboxes están marcados, tu sistema está funcionando perfectamente. 🎉

### Credenciales Finales

**Admin:**
- Email: admin@clinica.com
- Contraseña: 123456!

**Pasante:**
- Email: pasante@clinica.com
- Contraseña: 02120212

---

**Nota:** Guarda este archivo para futuras referencias o reinstalaciones.
