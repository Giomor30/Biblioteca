<?php

function verificarAutenticacion() {
    session_start();
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
}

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

function cerrarSesion() {
    session_start();
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

