<?php
/**
 * Funciones de autenticación y autorización
 */

/**
 * Verificar si el usuario está autenticado
 */
function verificarAutenticacion() {
    session_start();
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Verificar si el usuario tiene un rol específico
 */
function verificarRol($rolesPermitidos) {
    verificarAutenticacion();
    
    if (!is_array($rolesPermitidos)) {
        $rolesPermitidos = [$rolesPermitidos];
    }
    
    if (!in_array($_SESSION['usuario_rol'], $rolesPermitidos)) {
        header('Location: dashboard.php');
        exit;
    }
}

/**
 * Obtener información del usuario actual
 */
function getUsuarioActual() {
    session_start();
    if (isset($_SESSION['usuario_id'])) {
        return [
            'id' => $_SESSION['usuario_id'],
            'nombre' => $_SESSION['usuario_nombre'] ?? '',
            'email' => $_SESSION['usuario_email'] ?? '',
            'rol' => $_SESSION['usuario_rol'] ?? 'Lector'
        ];
    }
    return null;
}

/**
 * Cerrar sesión
 */
function cerrarSesion() {
    session_start();
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

