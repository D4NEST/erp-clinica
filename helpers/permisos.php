<?php
// helpers/permisos.php
// Roles: admin, recepcionista, visualizador

function verificarSesion() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?action=login');
        exit;
    }
}

function esAdmin() {
    return ($_SESSION['user_rol'] ?? '') === 'admin';
}

function esRecepcionista() {
    return ($_SESSION['user_rol'] ?? '') === 'recepcionista';
}

function esVisualizador() {
    return ($_SESSION['user_rol'] ?? '') === 'visualizador';
}

// Permite admin y recepcionista (pueden crear/editar)
function puedeEditar() {
    return in_array($_SESSION['user_rol'] ?? '', ['admin', 'recepcionista']);
}

// Solo admin puede eliminar y gestionar médicos/usuarios
function soloAdmin() {
    if (!esAdmin()) {
        header('Location: index.php?action=dashboard&error=sin_permiso');
        exit;
    }
}

// Solo admin y recepcionista pueden crear/editar
function soloEdicion() {
    if (!puedeEditar()) {
        header('Location: index.php?action=dashboard&error=sin_permiso');
        exit;
    }
}
?>
