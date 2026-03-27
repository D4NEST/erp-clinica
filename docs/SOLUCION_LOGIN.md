# 🔧 Solución al Problema de Login

## ❌ Problema
No puedes iniciar sesión con las credenciales:
- admin@clinica.com / 123456!
- pasante@clinica.com / 02120212

## 🔍 Causa
Los hashes de contraseña que insertaste manualmente en SQL no son válidos. Los hashes de `password_hash()` en PHP son únicos cada vez que se generan, por lo que no puedes copiarlos de ejemplos.

## ✅ Solución (3 Opciones)

---

### 🥇 OPCIÓN 1: Usar test_login.php (MÁS FÁCIL)

Este es el método más rápido y seguro:

1. Abre tu navegador
2. Ve a: `http://localhost/erp-clinica/test_login.php`
3. Verás un diagnóstico completo del sistema
4. Haz clic en el botón: **"🔄 Actualizar Usuarios Ahora"**
5. El script actualizará automáticamente los usuarios
6. Prueba el login directamente desde esa página
7. Si funciona, ve a: `http://localhost/erp-clinica/`

**Ventajas:**
- ✅ Automático
- ✅ Genera hashes correctos
- ✅ Prueba el login inmediatamente
- ✅ Muestra diagnósticos si hay errores

---

### 🥈 OPCIÓN 2: Usar generar_hashes.php

Si prefieres el método original:

1. Abre tu navegador
2. Ve a: `http://localhost/erp-clinica/generar_hashes.php`
3. El script generará los hashes y actualizará la base de datos automáticamente
4. Ve a: `http://localhost/erp-clinica/`
5. Inicia sesión

**Ventajas:**
- ✅ Automático
- ✅ Muestra todos los usuarios del sistema
- ✅ Interfaz visual clara

---

### 🥉 OPCIÓN 3: Manual con phpMyAdmin (MÁS COMPLICADO)

Solo si las opciones anteriores no funcionan:

1. Ejecuta este código PHP en un archivo temporal:

```php
<?php
echo password_hash('123456!', PASSWORD_DEFAULT) . "\n";
echo password_hash('02120212', PASSWORD_DEFAULT) . "\n";
?>
```

2. Copia los hashes generados
3. Ve a phpMyAdmin
4. Selecciona la base de datos `erp_clinica`
5. Ve a la tabla `usuarios`
6. Ejecuta estas queries (reemplaza [HASH] con los hashes reales):

```sql
UPDATE usuarios 
SET password = '[HASH_DE_123456!]', 
    nombre = 'Admin', 
    rol = 'administrador' 
WHERE email = 'admin@clinica.com';

UPDATE usuarios 
SET password = '[HASH_DE_02120212]', 
    nombre = 'Pasante', 
    rol = 'consulta' 
WHERE email = 'pasante@clinica.com';
```

---

## 🧪 Verificar que Funciona

Después de usar cualquiera de las opciones:

1. Ve a: `http://localhost/erp-clinica/`
2. Prueba con:
   - **Email:** admin@clinica.com
   - **Contraseña:** 123456! (con el signo de exclamación)
3. Si funciona, verás el dashboard
4. Prueba también con el usuario Pasante

---

## 🚨 Si Aún No Funciona

### Verificar la Base de Datos

1. Ve a phpMyAdmin
2. Selecciona `erp_clinica`
3. Abre la tabla `usuarios`
4. Busca el usuario con email `admin@clinica.com`
5. Verifica que:
   - El campo `password` empiece con `$2y$10$`
   - El campo `rol` sea `administrador` (no `admin`)
   - El campo `email` sea exactamente `admin@clinica.com`

### Verificar el Código

1. Abre: `models/Usuario.php`
2. Verifica que el método `login()` use `password_verify()`
3. Verifica que la tabla se llame `usuarios` (no `usuario`)

### Verificar la Conexión

1. Abre: `config/database.php`
2. Verifica:
   - `$host = 'localhost';`
   - `$db_name = 'erp_clinica';`
   - `$username = 'root';`
   - `$password = '';` (vacío para XAMPP por defecto)

---

## 📝 Notas Importantes

### ¿Por qué no funcionan los hashes de ejemplo?

Los hashes generados por `password_hash()` incluyen un "salt" aleatorio, lo que significa que:
- El mismo password genera diferentes hashes cada vez
- No puedes copiar hashes de ejemplos o de internet
- Debes generar los hashes con PHP en tu servidor

### ¿Qué es password_verify()?

Es la función de PHP que verifica si una contraseña coincide con un hash:

```php
$password = '123456!';
$hash = '$2y$10$abc123...';

if (password_verify($password, $hash)) {
    echo "Contraseña correcta";
}
```

### Estructura de un Hash Válido

Un hash válido de `password_hash()` se ve así:
```
$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy
│  │  │  │
│  │  │  └─ Hash único (43 caracteres)
│  │  └──── Cost (10 = 2^10 iteraciones)
│  └─────── Algoritmo (2y = bcrypt)
└────────── Identificador
```

Total: 60 caracteres

---

## ✅ Checklist de Solución

- [ ] Ejecuté `test_login.php` o `generar_hashes.php`
- [ ] Los usuarios se actualizaron en la base de datos
- [ ] Verifiqué que el hash empiece con `$2y$10$`
- [ ] Probé el login con: admin@clinica.com / 123456!
- [ ] El login funcionó y vi el dashboard
- [ ] Probé cerrar sesión y volver a entrar
- [ ] Probé con el usuario Pasante también

---

## 🎯 Resumen

**Problema:** Hashes inválidos en la base de datos
**Solución:** Usar `test_login.php` o `generar_hashes.php`
**Resultado:** Login funcionando correctamente

**No uses SQL manual para insertar contraseñas. Siempre usa PHP para generar los hashes.**

---

*Si después de seguir todos estos pasos aún tienes problemas, revisa los logs de Apache en: `C:\xampp\apache\logs\error.log`*
