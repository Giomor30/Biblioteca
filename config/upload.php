<?php

function subirImagenLibro($archivo, $libroId = null) {
    if (!isset($archivo) || $archivo['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    
    if (!in_array($extension, $extensionesPermitidas)) {
        return null;
    }

    if ($archivo['size'] > 5 * 1024 * 1024) {
        return null;
    }

    $nombreArchivo = $libroId ? "libro_{$libroId}_" . time() . ".{$extension}" : "libro_" . time() . "_" . uniqid() . ".{$extension}";
    $rutaDestino = __DIR__ . '/../assets/img/libros/' . $nombreArchivo;

    if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
        return 'assets/img/libros/' . $nombreArchivo;
    }

    return null;
}

function eliminarImagenLibro($rutaImagen) {
    if ($rutaImagen && file_exists(__DIR__ . '/../' . $rutaImagen)) {
        unlink(__DIR__ . '/../' . $rutaImagen);
        return true;
    }
    return false;
}

